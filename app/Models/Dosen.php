<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tabel `tbdosen` (hanya dibaca).
 */
class Dosen extends Model
{
    protected $table = 'tbdosen';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $guarded = ['*'];
}
