<?php

namespace App\Support;

class Jurusan
{
    /**
     * Kode jurusan = 2 digit, dihitung dari belakang NPM: karakter ke-8 dan
     * ke-7 dari akhir. Contoh 2332121530 => 32. Dihitung dari belakang agar
     * tetap benar walau awalan NPM lebih panjang atau lebih pendek.
     */
    public static function kode(?string $npm): string
    {
        $npm = trim((string) $npm);

        return strlen($npm) >= 8 ? substr($npm, -8, 2) : '';
    }

    /** Tahun angkatan = 2 digit sebelum kode jurusan. Contoh 2332121530 => 2023. */
    public static function angkatan(?string $npm): string
    {
        $npm = trim((string) $npm);

        return strlen($npm) >= 10 ? '20'.substr($npm, -10, 2) : '';
    }

    public static function nama(?string $npm): string
    {
        return config('upp.jurusan.'.self::kode($npm).'.nama', '-');
    }

    public static function pejabatId(?string $npm): ?int
    {
        return config('upp.jurusan.'.self::kode($npm).'.pejabat');
    }
}
