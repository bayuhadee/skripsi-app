<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tabel `tbproposal` (hanya dibaca). Mahasiswa yang NPM-nya ada di sini
 * sudah menempuh proposal dan masuk alur pendaftaran Skripsi.
 */
class Proposal extends Model
{
    protected $table = 'tbproposal';

    public $timestamps = false;

    protected $guarded = ['*'];

    /** Data proposal terbaru milik NPM. */
    public static function milik(string $npm): ?self
    {
        return static::where('NPM', $npm)->orderByDesc('id')->first();
    }
}
