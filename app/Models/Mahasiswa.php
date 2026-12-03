<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tabel `tbmahasiswa` (data master, hanya dibaca).
 */
class Mahasiswa extends Model
{
    protected $table = 'tbmahasiswa';

    public $timestamps = false;

    protected $guarded = ['*'];

    /** Nama di database menyimpan tanda petik sebagai "*". */
    public function getNamaLengkapAttribute(): string
    {
        return str_replace('*', "'", (string) $this->Nama);
    }
}
