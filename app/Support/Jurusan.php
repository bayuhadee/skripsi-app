<?php

namespace App\Support;

class Jurusan
{
    /** Kode jurusan = karakter ke-3 dan ke-4 NPM, contoh 2232... => 32. */
    public static function kode(?string $npm): string
    {
        return substr((string) $npm, 2, 2);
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
