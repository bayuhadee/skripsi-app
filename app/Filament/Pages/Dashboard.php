<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\InteractsWithUpp;
use App\Models\Upp;
use App\Support\Alur;
use Filament\Actions\Action;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    use InteractsWithUpp;

    protected static ?string $title = 'Dashboard';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    /** Dashboard UPP; mahasiswa alur Skripsi memakai menu Skripsi. */
    public static function shouldRegisterNavigation(): bool
    {
        return ! Alur::skripsi();
    }

    public function mount(): void
    {
        // NPM sudah ada di tbproposal -> pendaftaran Skripsi.
        if (Alur::skripsi()) {
            $this->redirect(UjianSkripsi::getUrl());

            return;
        }

        if ($this->upp() === null) {
            $this->redirect(Pendaftaran::getUrl());
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Formulir')
                ->icon(Heroicon::OutlinedPrinter)
                ->color('danger')
                ->url(route('cetak.formulir'), shouldOpenInNewTab: true)
                ->visible(fn () => (bool) $this->upp()?->bolehCetak()),
        ];
    }

    public function content(Schema $schema): Schema
    {
        $upp = $this->upp();

        if ($upp === null) {
            return $schema->components([]);
        }

        $mhs = $this->mahasiswa();

        $daftar = config('upp.berkas');
        if (in_array($upp->tahap(), [Upp::ISI_JUDUL, Upp::MENUNGGU_JUDUL, Upp::JUDUL_DITOLAK, Upp::DISETUJUI], true)) {
            $daftar['fileproposal'] = config('upp.proposal');
        }

        $berkas = [];
        foreach ($daftar as $kolom => $info) {
            $url = $upp->urlBerkas($kolom);

            $berkas[] = IconEntry::make($kolom)
                ->label($info['label'])
                ->state(filled($url))
                ->boolean()
                ->url($url, shouldOpenInNewTab: true);
        }

        return $schema->components([
            $this->statusCallout($upp),
            Grid::make(['default' => 1, 'lg' => 2])->schema([
                Section::make('Data Pendaftaran')
                    ->icon(Heroicon::OutlinedIdentification)
                    ->headerActions([
                        Action::make('ubah_data')
                            ->label('Update data')
                            ->link()
                            ->url(Pendaftaran::getUrl())
                            ->visible($upp->bolehUbahData()),
                    ])
                    ->schema([
                        TextEntry::make('npm')->label('NPM')->state($upp->npm),
                        TextEntry::make('nama')->label('Nama')->state($mhs?->nama_lengkap ?? '-'),
                        TextEntry::make('jurusan')->label('Jurusan')->state($upp->namaJurusan()),
                        TextEntry::make('telp')->label('Nomor HP (WA)')->state($upp->telp ?: '-'),
                        TextEntry::make('dosenPA')->label('Pembimbing Akademik')->state($upp->dosenPA ?: '-'),
                        TextEntry::make('tgl_daftar')->label('Tanggal Daftar')
                            ->state($upp->tgl_daftar ? \Illuminate\Support\Carbon::parse($upp->tgl_daftar)->translatedFormat('d F Y') : '-'),
                        TextEntry::make('judul')->label('Judul Proposal')->state($upp->judul ?: '-'),
                    ])
                    ->inlineLabel(),
                Section::make('Berkas')
                    ->icon(Heroicon::OutlinedPaperClip)
                    ->headerActions([
                        Action::make('ubah_berkas')
                            ->label('Update berkas')
                            ->link()
                            ->url(Berkas::getUrl())
                            ->visible($upp->bolehUbahBerkas()),
                    ])
                    ->schema($berkas)
                    ->inlineLabel(),
            ]),
        ]);
    }

    private function statusCallout(Upp $upp): Callout
    {
        $waktu = 'Pengumuman lebih lanjut akan dikirim melalui WhatsApp ke nomor yang terdaftar, atau silakan kunjungi halaman ini secara berkala.';

        [$judul, $deskripsi, $status, $aksi] = match ($upp->tahap()) {
            Upp::BELUM_KIRIM => [
                'Upload berkas persyaratan',
                'Silakan lampirkan link Google Drive persyaratan pendaftaran skripsi, kemudian tekan tombol Kirim Permintaan Validasi Berkas.',
                'warning',
                Action::make('ke_berkas')->label('Lampirkan Berkas')->url(Berkas::getUrl()),
            ],
            Upp::MENUNGGU_BERKAS => [
                'Berkas sedang diverifikasi',
                'Data yang Anda masukkan akan diverifikasi terlebih dahulu oleh Koordinator Skripsi. '.$waktu,
                'info',
                null,
            ],
            Upp::BERKAS_DITOLAK => [
                'Berkas belum disetujui',
                'Keterangan: '.($upp->ket_kor ?: '-').'. Silakan perbaiki berkas.',
                'danger',
                Action::make('ke_berkas')->label('Perbaiki Berkas')->color('danger')->url(Berkas::getUrl()),
            ],
            Upp::ISI_JUDUL => [
                'Berkas telah disetujui',
                'Berkas Anda telah disetujui oleh Koordinator Skripsi. Silakan masukkan judul serta file UPP.',
                'success',
                Action::make('ke_judul')->label('Isi Judul & Proposal')->color('success')->url(Judul::getUrl()),
            ],
            Upp::MENUNGGU_JUDUL => [
                'Usulan proposal sedang diverifikasi',
                'Usulan proposal penelitian telah terkirim untuk diverifikasi. '.$waktu,
                'info',
                null,
            ],
            Upp::JUDUL_DITOLAK => [
                'Judul belum disetujui',
                'Keterangan: '.($upp->ket_kejur ?: '-').'. Silakan perbaiki judul dan lampirkan kembali link file proposal.',
                'danger',
                Action::make('ke_judul')->label('Perbaiki Judul')->color('danger')->url(Judul::getUrl()),
            ],
            Upp::DISETUJUI => [
                'Judul UPP telah disetujui',
                'Silakan cetak formulir UPP dan setor berkasnya ke prodi untuk diproses.',
                'success',
                Action::make('cetak_formulir')->label('Cetak Formulir')->color('danger')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->url(route('cetak.formulir'), shouldOpenInNewTab: true),
            ],
        };

        return Callout::make($judul)
            ->description($deskripsi)
            ->status($status)
            ->actions(array_filter([$aksi]));
    }
}
