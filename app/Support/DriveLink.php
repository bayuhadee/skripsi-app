<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Link file Google Drive milik mahasiswa.
 * Kolom tbupp menyimpan URL baku: https://drive.google.com/file/d/{ID}/view
 */
class DriveLink
{
    public const TIDAK_VALID = 'tidak_valid';
    public const PRIVAT = 'privat';
    public const TIDAK_ADA = 'tidak_ada';
    public const OK = 'ok';

    public static function isLink(?string $nilai): bool
    {
        return is_string($nilai) && str_starts_with(trim($nilai), 'http');
    }

    /** Ambil ID file dari berbagai format link Drive/Docs. */
    public static function id(?string $url): ?string
    {
        $url = trim((string) $url);
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        if (! in_array($host, ['drive.google.com', 'docs.google.com'], true)) {
            return null;
        }

        if (preg_match('~/d/([A-Za-z0-9_-]{20,})~', $url, $m) || preg_match('~[?&]id=([A-Za-z0-9_-]{20,})~', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public static function normalisasi(?string $url): ?string
    {
        $id = self::id($url);

        return $id ? 'https://drive.google.com/file/d/'.$id.'/view' : null;
    }

    /**
     * Cek apakah file bisa dibuka tanpa login (dibagikan "Siapa saja yang memiliki link").
     * File privat diarahkan Google ke halaman login. Jika Google tidak bisa dihubungi,
     * link diterima agar mahasiswa tidak terblokir.
     */
    public static function cekAkses(string $url): string
    {
        $id = self::id($url);

        if ($id === null) {
            return self::TIDAK_VALID;
        }

        if (! config('upp.cek_akses_drive')) {
            return self::OK;
        }

        try {
            $res = Http::withoutRedirecting()
                ->timeout(8)
                ->get('https://drive.google.com/file/d/'.$id.'/view');
        } catch (Throwable $e) {
            report($e);

            return self::OK;
        }

        return match (true) {
            $res->successful() => self::OK,
            $res->status() === 404 => self::TIDAK_ADA,
            $res->redirect() || in_array($res->status(), [401, 403], true) => self::PRIVAT,
            default => self::OK,
        };
    }
}
