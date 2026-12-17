<?php

namespace App\Support;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

/**
 * Google Picker: mahasiswa memilih atau mengupload file dari Google Drive
 * miliknya, lalu link file otomatis terisi di kolom berkas.
 *
 * Aktif jika GOOGLE_CLIENT_ID dan GOOGLE_PICKER_API_KEY terisi. Jika tidak,
 * kolom tetap bisa diisi dengan menempel link secara manual.
 */
class GooglePicker
{
    public const SCOPE = 'https://www.googleapis.com/auth/drive.file';

    public static function aktif(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.picker_api_key'));
    }

    /** Konfigurasi untuk JavaScript (semua nilai ini memang publik). */
    public static function konfigurasi(): array
    {
        return [
            'clientId' => config('services.google.client_id'),
            'apiKey' => config('services.google.picker_api_key'),
            'appId' => (string) config('services.google.app_id'),
            'scope' => self::SCOPE,
            'email' => auth()->user()?->email,
            'maksUploadMb' => self::MAKS_UPLOAD_MB,
        ];
    }

    /** Batas ukuran file untuk tombol "Upload dari HP" (MB). */
    public const MAKS_UPLOAD_MB = 10;

    /**
     * Pasang tombol "Pilih dari Drive" pada kolom link (klik kolom juga
     * membuka Picker) dan tombol "Upload dari HP". $statePath contoh: 'data.filetranskrip'.
     *
     * "Upload dari HP" memakai pemilih file bawaan perangkat lalu mengupload
     * langsung ke Google Drive mahasiswa lewat Drive API. Tidak memakai iframe
     * Picker, jadi tetap berjalan saat browser HP memblokir cookie pihak ketiga
     * ("Tidak dapat mengakses Akun Google Anda").
     */
    public static function pasang(TextInput $input, string $statePath, bool $bolehUbah): TextInput
    {
        if (! self::aktif() || ! $bolehUbah) {
            return $input;
        }

        // statePath hanya huruf/angka/titik/garis bawah, aman di atribut HTML.
        $path = preg_replace('/[^A-Za-z0-9_.]/', '', $statePath);
        $buka = "window.uppDrive.pilih(\$wire, '{$path}')";
        $upload = "window.uppDrive.upload(\$wire, '{$path}')";

        return $input
            ->readOnly()
            ->placeholder('Klik untuk memilih file dari Google Drive')
            ->extraInputAttributes([
                'x-on:click' => $buka,
                'class' => 'cursor-pointer',
            ])
            ->suffixAction(
                Action::make('drive_'.str_replace('.', '_', $statePath))
                    ->label('Pilih dari Google Drive')
                    ->tooltip('Pilih / upload dari Google Drive')
                    ->icon(Heroicon::OutlinedFolderOpen)
                    ->alpineClickHandler($buka)
            )
            ->hintAction(
                Action::make('upload_'.str_replace('.', '_', $statePath))
                    ->label('Upload dari HP')
                    ->icon(Heroicon::OutlinedArrowUpTray)
                    ->alpineClickHandler($upload)
            );
    }
}
