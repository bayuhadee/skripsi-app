<?php

namespace App\Support;

/**
 * Deteksi browser dari User-Agent. Aplikasi disarankan dibuka dengan Google
 * Chrome karena login Google dan Google Picker bisa gagal di browser lain,
 * terutama browser bawaan aplikasi (WhatsApp, Instagram, dll.).
 */
class Browser
{
    /** Penanda browser lain yang User-Agent-nya juga memuat "Chrome/". */
    private const BUKAN_CHROME = [
        'Edg/', 'EdgA/', 'EdgiOS/', 'OPR/', 'Opera', 'SamsungBrowser', 'YaBrowser',
        'UCBrowser', 'Vivaldi', 'MiuiBrowser', 'HeyTapBrowser', 'Silk/',
        'FBAN', 'FBAV', 'Instagram', 'Line/', 'WhatsApp', 'TikTok', 'musical_ly',
        '; wv)', // Android WebView (browser bawaan aplikasi)
    ];

    public static function chrome(?string $userAgent): bool
    {
        $ua = (string) $userAgent;

        if (! str_contains($ua, 'Chrome/') && ! str_contains($ua, 'CriOS/')) {
            return false;
        }

        foreach (self::BUKAN_CHROME as $penanda) {
            if (str_contains($ua, $penanda)) {
                return false;
            }
        }

        return true;
    }
}
