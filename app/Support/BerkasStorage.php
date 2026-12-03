<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Berkas lama hasil upload: {UPP_FILE_PATH}/{folder}/{NPM}.pdf.
 * Berkas baru berupa link Google Drive (lihat DriveLink).
 */
class BerkasStorage
{
    public static function path(string $folder, ?string $namaFile): ?string
    {
        if (blank($namaFile) || DriveLink::isLink($namaFile)) {
            return null;
        }

        $relatif = $folder.'/'.basename($namaFile);

        return Storage::disk('upp')->exists($relatif) ? $relatif : null;
    }
}
