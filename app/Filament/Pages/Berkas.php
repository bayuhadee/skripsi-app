<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\InteractsWithUpp;
use App\Support\Alur;
use App\Models\Upp;
use App\Rules\LinkGoogleDrive;
use App\Support\DriveLink;
use App\Support\GooglePicker;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class Berkas extends Page
{
    use InteractsWithUpp;

    protected static ?string $slug = 'berkas';

    protected static ?string $title = 'Berkas UPP';

    protected static ?string $navigationLabel = 'Berkas UPP';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    /** Mahasiswa yang sudah ada di tbproposal masuk alur Skripsi. */
    public static function canAccess(): bool
    {
        return Alur::upp();
    }

    public function mount(): void
    {
        $upp = $this->upp();

        if ($upp === null) {
            $this->redirect(Pendaftaran::getUrl());

            return;
        }

        $this->isiForm($upp);
    }

    private function isiForm(Upp $upp): void
    {
        $nilai = [];
        foreach (array_keys(config('upp.berkas')) as $kolom) {
            $nilai[$kolom] = DriveLink::isLink($upp->{$kolom}) ? $upp->{$kolom} : null;
        }

        $this->form->fill($nilai);
    }

    public function form(Schema $schema): Schema
    {
        $upp = $this->upp();
        $bolehUbah = $upp?->bolehUbahBerkas() ?? false;

        $fields = [];
        $no = 1;

        foreach (config('upp.berkas') as $kolom => $info) {
            $url = $upp?->urlBerkas($kolom);
            $lama = $url && ! DriveLink::isLink($upp->{$kolom});

            $input = TextInput::make($kolom)
                ->label(($no++).'. '.$info['label'])
                ->placeholder('https://drive.google.com/file/d/.../view')
                ->prefixIcon(Heroicon::OutlinedLink)
                ->url()
                ->maxLength(100)
                ->rule(new LinkGoogleDrive)
                ->helperText($lama ? 'File lama sudah ada. Isi link untuk menggantinya.' : null)
                ->disabled(! $bolehUbah)
                ->live(onBlur: true)
                ->hintAction(
                    // Pakai isi kolom saat ini (termasuk file yang baru dipilih dari
                    // Google Drive dan belum disimpan); jika kosong, pakai file tersimpan.
                    Action::make('lihat_'.$kolom)
                        ->label('Tampil file')
                        ->icon(Heroicon::OutlinedEye)
                        ->url(fn (?string $state): ?string => self::urlTampil($state, $url), shouldOpenInNewTab: true)
                        ->visible(fn (?string $state): bool => filled(self::urlTampil($state, $url)))
                );

            $fields[] = GooglePicker::pasang($input, 'data.'.$kolom, $bolehUbah);
        }

        return $schema
            ->components([
                Section::make('Persyaratan (link file PDF di Google Drive)')
                    ->columns(2)
                    ->schema($fields),
            ])
            ->statePath('data');
    }

    /** URL untuk tombol "Tampil file": link di kolom jika valid, selain itu file tersimpan. */
    private static function urlTampil(?string $state, ?string $tersimpan): ?string
    {
        return DriveLink::isLink($state) ? $state : $tersimpan;
    }

    public function content(Schema $schema): Schema
    {
        $upp = $this->upp();
        $bolehUbah = $upp?->bolehUbahBerkas() ?? false;

        return $schema->components([
            Callout::make('Berkas belum disetujui')
                ->description('Keterangan koordinator: '.($upp?->ket_kor ?: '-').'. Silakan perbaiki berkas lalu kirim ulang permintaan validasi.')
                ->danger()
                ->visible($upp?->tahap() === Upp::BERKAS_DITOLAK),
            Callout::make('Cara melampirkan berkas')
                ->description(GooglePicker::aktif()
                    ? 'Klik kolom atau ikon folder, lalu pilih file PDF dari Google Drive Anda atau upload dari komputer (tab Upload). Link terisi otomatis dan akses file diubah menjadi "Siapa saja yang memiliki link". Jangan hapus atau ubah akses file sampai proses UPP selesai.'
                    : 'Upload file PDF ke Google Drive Anda, klik kanan > Bagikan > ubah Akses umum menjadi "Siapa saja yang memiliki link", lalu salin link dan tempel di kolom yang sesuai. Jangan hapus atau ubah akses file sampai proses UPP selesai.')
                ->info()
                ->visible($bolehUbah),
            Callout::make('Berkas tidak dapat diubah')
                ->description('Berkas sudah dikirim dan sedang/selesai diverifikasi.')
                ->info()
                ->visible(! $bolehUbah),
            Form::make([EmbeddedSchema::make('form')])
                ->livewireSubmitHandler('simpan')
                ->footer([
                    Actions::make([
                        Action::make('simpan')
                            ->label('Simpan Berkas')
                            ->icon(Heroicon::OutlinedArrowDownTray)
                            ->color('gray')
                            ->submit('simpan'),
                        Action::make('kirim')
                            ->label('Kirim Permintaan Validasi Berkas')
                            ->icon(Heroicon::OutlinedCheckCircle)
                            ->color('danger')
                            ->requiresConfirmation()
                            ->modalDescription('Periksa kembali semua link berkas. Setelah dikirim, berkas tidak dapat diubah sampai selesai diverifikasi.')
                            ->action(fn () => $this->kirim()),
                    ])->visible($bolehUbah),
                ]),
        ]);
    }

    public function simpan(): void
    {
        if ($this->simpanBerkas() !== null) {
            Notification::make()->title('Berkas tersimpan.')->success()->send();
        }
    }

    public function kirim(): void
    {
        $upp = $this->simpanBerkas();

        if ($upp === null) {
            return;
        }

        if (! $upp->berkasLengkap()) {
            $kurang = collect(config('upp.berkas'))
                ->filter(fn ($info, $kolom) => blank($upp->{$kolom}))
                ->pluck('label')->implode(', ');

            Notification::make()->title('Berkas belum lengkap')->body('Belum diisi: '.$kurang)->danger()->send();

            return;
        }

        $upp->update(['status_verifikasi' => '0']);

        Notification::make()->title('Permintaan validasi berkas terkirim.')->success()->send();
        $this->redirect(Dashboard::getUrl());
    }

    /** Menyimpan link yang diisi. Null jika tidak boleh diubah. */
    private function simpanBerkas(): ?Upp
    {
        $upp = $this->upp();

        if (! $upp?->bolehUbahBerkas()) {
            Notification::make()->title('Berkas tidak dapat diubah.')->danger()->send();

            return null;
        }

        $data = $this->form->getState();

        foreach (array_keys(config('upp.berkas')) as $kolom) {
            $link = DriveLink::normalisasi($data[$kolom] ?? null);

            // Kolom kosong + data lama berupa file lokal: biarkan file lama.
            if ($link === null && ! DriveLink::isLink($upp->{$kolom})) {
                continue;
            }

            $upp->{$kolom} = $link;
        }

        $upp->save();
        $this->isiForm($upp);

        return $upp;
    }
}
