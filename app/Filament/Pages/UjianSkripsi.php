<?php

namespace App\Filament\Pages;

use App\Models\Skripsi;
use App\Rules\LinkGoogleDrive;
use App\Support\Alur;
use App\Support\DriveLink;
use App\Support\GooglePicker;
use App\Support\Jurusan;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Info pendaftaran ujian skripsi + lampiran berkas (pengganti tampil.php lama).
 * Berkas berupa link Google Drive; data lama berupa nama file tetap ditampilkan.
 */
class UjianSkripsi extends Page
{
    protected static ?string $slug = 'skripsi';

    protected static ?string $title = 'Pendaftaran Ujian Skripsi';

    protected static ?string $navigationLabel = 'Ujian Skripsi';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Alur::skripsi();
    }

    public static function shouldRegisterNavigation(): bool
    {
        $npm = auth()->user()?->NPM;

        return filled($npm) && Skripsi::where('NPM', $npm)->exists();
    }

    private function skripsi(): ?Skripsi
    {
        return Skripsi::milik(auth()->user()->NPM);
    }

    public function mount(): void
    {
        $skripsi = $this->skripsi();

        if ($skripsi === null) {
            $this->redirect(PendaftaranSkripsi::getUrl());

            return;
        }

        $this->isiForm($skripsi);
    }

    private function isiForm(Skripsi $skripsi): void
    {
        $nilai = [];
        foreach (array_keys(Skripsi::persyaratan($skripsi->NPM)) as $kolom) {
            $nilai[$kolom] = DriveLink::isLink($skripsi->{$kolom}) ? $skripsi->{$kolom} : null;
        }

        $this->form->fill($nilai);
    }

    /** URL tombol "Tampil file": link di kolom jika valid, selain itu file tersimpan. */
    private static function urlTampil(?string $state, ?string $tersimpan): ?string
    {
        return DriveLink::isLink($state) ? $state : $tersimpan;
    }

    public function form(Schema $schema): Schema
    {
        $skripsi = $this->skripsi();
        $fields = [];
        $no = 1;

        foreach (Skripsi::persyaratan($skripsi?->NPM) as $kolom => $info) {
            $url = $skripsi?->urlBerkas($kolom);
            $lama = filled($skripsi?->{$kolom}) && ! DriveLink::isLink($skripsi->{$kolom});

            $input = TextInput::make($kolom)
                ->label(($no++).'. '.$info['label'])
                ->placeholder('https://drive.google.com/file/d/.../view')
                ->prefixIcon(Heroicon::OutlinedLink)
                ->url()
                ->maxLength(100)
                ->rule(new LinkGoogleDrive)
                ->helperText($lama ? 'File lama sudah ada. Isi link untuk menggantinya.' : null)
                ->live(onBlur: true)
                ->hintAction(
                    Action::make('lihat_'.$kolom)
                        ->label('Tampil file')
                        ->icon(Heroicon::OutlinedEye)
                        ->url(fn (?string $state): ?string => self::urlTampil($state, $url), shouldOpenInNewTab: true)
                        ->visible(fn (?string $state): bool => filled(self::urlTampil($state, $url)))
                );

            $fields[] = GooglePicker::pasang($input, 'data.'.$kolom, true);
        }

        return $schema
            ->components([
                Section::make('Persyaratan (link file PDF di Google Drive)')
                    ->columns(2)
                    ->schema($fields),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        $skripsi = $this->skripsi();

        if ($skripsi === null) {
            return $schema->components([]);
        }

        $lengkap = $skripsi->berkasLengkap();

        return $schema->components([
            Callout::make($lengkap ? 'Anda telah mendaftar Ujian Skripsi' : 'Lampirkan berkas persyaratan')
                ->description($lengkap
                    ? 'Data lengkap. Pengumuman lebih lanjut akan dikirim melalui WhatsApp ke nomor yang terdaftar, atau silakan kunjungi halaman ini secara berkala.'
                    : 'Silakan lampirkan link Google Drive persyaratan pendaftaran ujian skripsi di bawah ini, lalu tekan Simpan Berkas.')
                ->status($lengkap ? 'success' : 'warning')
                ->actions($skripsi->bolehCetak() ? [$this->aksiCetak('cetak_callout')] : []),
            Callout::make('Cara melampirkan berkas')
                ->description(GooglePicker::aktif()
                    ? 'Klik kolom atau ikon folder, lalu pilih file PDF dari Google Drive Anda atau upload dari komputer (tab Upload). Di HP, atau jika muncul pesan "Tidak dapat mengakses Akun Google Anda", gunakan tombol Upload dari HP. Link terisi otomatis dan akses file diubah menjadi "Siapa saja yang memiliki link". Jangan hapus atau ubah akses file sampai proses skripsi selesai.'
                    : 'Upload file PDF ke Google Drive Anda, klik kanan > Bagikan > ubah Akses umum menjadi "Siapa saja yang memiliki link", lalu salin link dan tempel di kolom yang sesuai. Jangan hapus atau ubah akses file sampai proses skripsi selesai.')
                ->info()
                ->visible(! $lengkap),
            Grid::make(['default' => 1, 'lg' => 3])->schema([
                Form::make([EmbeddedSchema::make('form')])
                    ->livewireSubmitHandler('simpan')
                    ->footer([
                        Actions::make([
                            Action::make('simpan')
                                ->label('Simpan Berkas')
                                ->icon(Heroicon::OutlinedArrowDownTray)
                                ->submit('simpan'),
                        ]),
                    ])
                    ->columnSpan(['lg' => 2]),
                Section::make('Info Skripsi')
                    ->icon(Heroicon::OutlinedInformationCircle)
                    ->schema($this->info($skripsi))
                    ->columnSpan(['lg' => 1]),
            ]),
        ]);
    }

    private function aksiCetak(string $nama): Action
    {
        return Action::make($nama)
            ->label('Cetak Formulir Usulan Ujian Skripsi')
            ->icon(Heroicon::OutlinedPrinter)
            ->color('danger')
            ->url(route('cetak.formulir.skripsi'), shouldOpenInNewTab: true);
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->aksiCetak('cetak')->visible(fn () => (bool) $this->skripsi()?->bolehCetak()),
        ];
    }

    /** Data mahasiswa, jadwal ujian, dan tim penguji (jadwal diisi admin). */
    private function info(Skripsi $skripsi): array
    {
        $entri = [
            TextEntry::make('nama')->label('Nama')->state($skripsi->nama() ?: '-'),
            TextEntry::make('npm')->label('NPM')->state($skripsi->NPM),
            TextEntry::make('jurusan')->label('Jurusan')->state(Jurusan::nama((string) $skripsi->NPM)),
            TextEntry::make('judul')->label('Judul Skripsi')->state($skripsi->judulTampil() ?: '-'),
        ];

        if (! $skripsi->sudahDijadwalkan()) {
            $entri[] = TextEntry::make('jadwal')->label('Jadwal Ujian')->state('Belum dijadwalkan');

            return $entri;
        }

        $entri[] = TextEntry::make('tanggal')->label('Tanggal Ujian')->state($skripsi->tanggalUjian() ?? '-');
        $entri[] = TextEntry::make('waktu')->label('Waktu')->state($skripsi->waktu);
        $entri[] = TextEntry::make('tempat')->label('Tempat')->state($skripsi->tempat ?: '-');

        foreach ($skripsi->timPenguji() as $i => $p) {
            $entri[] = TextEntry::make('penguji_'.$i)
                ->label('Penguji '.($i + 1).' ('.$p['jabatan'].')')
                ->state($p['nama'] ?: '-');
        }

        return $entri;
    }

    public function simpan(): void
    {
        $skripsi = $this->skripsi();

        if ($skripsi === null) {
            $this->redirect(PendaftaranSkripsi::getUrl());

            return;
        }

        $data = $this->form->getState();

        foreach (array_keys(Skripsi::persyaratan($skripsi->NPM)) as $kolom) {
            $link = DriveLink::normalisasi($data[$kolom] ?? null);

            // Kolom kosong + data lama berupa nama file: biarkan file lama.
            if ($link === null && filled($skripsi->{$kolom}) && ! DriveLink::isLink($skripsi->{$kolom})) {
                continue;
            }

            $skripsi->{$kolom} = $link;
        }

        // fileTurnitin NOT NULL di tabel lama.
        $skripsi->fileTurnitin ??= '';
        $skripsi->save();

        // Bangun ulang schema supaya status "lengkap" dan tautan file langsung terbarui.
        unset($this->cachedSchemas['content'], $this->cachedSchemas['form']);
        $this->isiForm($skripsi);

        Notification::make()->title('Berkas tersimpan.')->success()->send();
    }
}
