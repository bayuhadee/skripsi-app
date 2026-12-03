<?php

namespace App\Support;

/**
 * Logo FEB: file lokal public/images/logo-feb.png, atau UPP_LOGO_URL jika diisi.
 * Null = tampilkan nama aplikasi sebagai teks.
 */
class Logo
{
    public const FILE = 'images/logo-feb.png';

    public static function url(): ?string
    {
        if (is_file(public_path(self::FILE))) {
            return asset(self::FILE);
        }

        return config('upp.logo_url') ?: null;
    }

    /** Untuk PDF (dompdf): path lokal lebih andal daripada URL. */
    public static function pdfSrc(): ?string
    {
        return is_file(public_path(self::FILE)) ? public_path(self::FILE) : (config('upp.logo_url') ?: null);
    }
}
