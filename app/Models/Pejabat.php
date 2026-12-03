<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tabel `tbpejabat` (hanya dibaca), dipakai untuk tanda tangan Ka. Prodi.
 */
class Pejabat extends Model
{
    protected $table = 'tbpejabat';

    public $timestamps = false;

    protected $guarded = ['*'];

    public function getNamaLengkapAttribute(): string
    {
        return str_replace('*', "'", (string) $this->nama);
    }
}
