<?php

namespace App\Rules;

use App\Support\DriveLink;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class LinkGoogleDrive implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (blank($value)) {
            return;
        }

        $pesan = match (DriveLink::cekAkses((string) $value)) {
            DriveLink::TIDAK_VALID => 'Bukan link file Google Drive yang valid.',
            DriveLink::PRIVAT => 'File belum dapat dibuka. Ubah akses berbagi menjadi "Siapa saja yang memiliki link".',
            DriveLink::TIDAK_ADA => 'File tidak ditemukan di Google Drive.',
            default => null,
        };

        if ($pesan) {
            $fail($pesan);
        }
    }
}
