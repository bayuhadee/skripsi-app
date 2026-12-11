<?php

namespace App\Models;

use App\Support\BerkasStorage;
use App\Support\DriveLink;
use App\Support\Jurusan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * Tabel `tbupp`. Struktur tidak boleh diubah oleh aplikasi ini.
 *
 * status_verifikasi:
 *   NULL/''        belum mengirim berkas
 *   '0'            berkas menunggu verifikasi koordinator
 *   '9'            berkas ditolak (ket_kor)
 *   '1' judul ''   berkas disetujui, mahasiswa mengisi judul
 *   '1' judul ada  judul menunggu verifikasi kajur
 *   '8'            judul ditolak (ket_kejur)
 *   '2' / '3'      judul disetujui, formulir boleh dicetak
 */
class Upp extends Model
{
    public const BELUM_KIRIM = 'belum_kirim';
    public const MENUNGGU_BERKAS = 'menunggu_berkas';
    public const BERKAS_DITOLAK = 'berkas_ditolak';
    public const ISI_JUDUL = 'isi_judul';
    public const MENUNGGU_JUDUL = 'menunggu_judul';
    public const JUDUL_DITOLAK = 'judul_ditolak';
    public const DISETUJUI = 'disetujui';

    protected $table = 'tbupp';

    public $timestamps = false;

    protected $fillable = [
        'npm', 'telp', 'dosenPA', 'tgl_daftar',
        'filebimtek', 'filebaksos', 'filepengabdian', 'filetranskrip', 'filekrs', 'filefoto',
        'judul', 'fileproposal', 'status_verifikasi',
    ];

    /**
     * Setiap data UPP yang dibuat atau diubah lewat aplikasi ini (data
     * pendaftaran, berkas, kirim validasi, judul) ditandai is_newapp = 1,
     * supaya verifikator dapat membedakannya dari data aplikasi lama.
     */
    protected static function booted(): void
    {
        static::saving(function (Upp $upp): void {
            $upp->is_newapp = 1;
        });

        // Tandai akun mahasiswa sedang mengikuti kegiatan UPP.
        static::saved(function (Upp $upp): void {
            DB::table('users')->where('NPM', $upp->npm)->update(['kegiatan' => 'UPP']);
        });
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'npm', 'NPM');
    }

    public function tahap(): string
    {
        $status = trim((string) $this->status_verifikasi);

        return match (true) {
            $status === '' => self::BELUM_KIRIM,
            $status === '0' => self::MENUNGGU_BERKAS,
            $status === '9' => self::BERKAS_DITOLAK,
            $status === '1' && blank($this->judul) => self::ISI_JUDUL,
            $status === '1' => self::MENUNGGU_JUDUL,
            $status === '8' => self::JUDUL_DITOLAK,
            in_array($status, ['2', '3'], true) => self::DISETUJUI,
            default => self::MENUNGGU_BERKAS,
        };
    }

    /**
     * Permintaan validasi berkas hanya dapat dikirim sebelum dikirim atau
     * setelah ditolak. Link berkas sendiri boleh diperbarui kapan saja.
     */
    public function bolehKirimBerkas(): bool
    {
        return in_array($this->tahap(), [self::BELUM_KIRIM, self::BERKAS_DITOLAK], true);
    }

    public function bolehIsiJudul(): bool
    {
        return in_array($this->tahap(), [self::ISI_JUDUL, self::JUDUL_DITOLAK], true);
    }

    public function bolehUbahData(): bool
    {
        return $this->tahap() !== self::DISETUJUI;
    }

    public function bolehCetak(): bool
    {
        return $this->tahap() === self::DISETUJUI;
    }

    public function berkasLengkap(): bool
    {
        foreach (array_keys(config('upp.berkas')) as $kolom) {
            if (blank($this->{$kolom})) {
                return false;
            }
        }

        return true;
    }

    /**
     * URL untuk membuka berkas: link Google Drive, atau file lokal (data lama
     * yang masih berisi nama file {NPM}.pdf). Null jika belum ada.
     */
    public function urlBerkas(string $kolom): ?string
    {
        $nilai = $this->{$kolom};

        if (DriveLink::isLink($nilai)) {
            return $nilai;
        }

        $folder = (config('upp.berkas') + ['fileproposal' => config('upp.proposal')])[$kolom]['folder'] ?? null;

        return $folder && BerkasStorage::path($folder, $nilai) ? route('berkas.show', $kolom) : null;
    }

    public function namaJurusan(): string
    {
        return Jurusan::nama($this->npm);
    }
}
