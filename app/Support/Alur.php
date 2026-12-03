<?php

namespace App\Support;

use App\Models\Proposal;

/**
 * Menentukan alur mahasiswa setelah NPM terikat:
 * - NPM belum ada di tbproposal -> alur pendaftaran UPP.
 * - NPM sudah ada di tbproposal -> alur pendaftaran Skripsi.
 */
class Alur
{
    public static function skripsi(?string $npm = null): bool
    {
        $npm ??= auth()->user()?->NPM;

        if (blank($npm)) {
            return false;
        }

        // Dipanggil berkali-kali per request (navigasi, canAccess, mount): simpan per request.
        $kunci = 'alur.skripsi.'.$npm;
        $attr = request()->attributes;

        if (! $attr->has($kunci)) {
            $attr->set($kunci, Proposal::where('NPM', $npm)->exists());
        }

        return $attr->get($kunci);
    }

    public static function upp(?string $npm = null): bool
    {
        $npm ??= auth()->user()?->NPM;

        return filled($npm) && ! self::skripsi($npm);
    }
}
