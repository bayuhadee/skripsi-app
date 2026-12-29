<?php

namespace App\Models;

use App\Support\DriveLink;
use App\Support\Jurusan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Tabel `tbskripsi` (pendaftaran ujian skripsi). Struktur tidak boleh diubah oleh aplikasi ini.
 *
 * - namaMhs dan judul disimpan apa adanya (daftarproses.php lama); data proposal lama
 *   bisa berisi "*" sebagai pengganti tanda petik, jadi ditampilkan lewat dariDb().
 * - Kolom file* berisi link Google Drive (baru) atau nama file di folder fileupload/ (lama).
 * - Jadwal ujian (tanggalProposal, waktu, tempat) dan tim penguji diisi oleh admin.
 */
class Skripsi extends Model
{
    protected $table = 'tbskripsi';

    public $timestamps = false;

    protected $fillable = [
        'idMhs', 'NPM', 'namaMhs', 'judul', 'dosenPA', 'telp', 'tgldaftar',
        'isAktif', 'ismhs', 'tanggalProposal',
        'idPendamping1', 'namaPendamping1', 'nipPendamping1',
        'idPendamping2', 'namaPendamping2', 'nipPendamping2',
        'idPendamping3', 'namaPendamping3',
        'fileSkripsi', 'fileSpp', 'fileKrs', 'fileTranskrip', 'fileKartuBimbingan',
        'fileSkk', 'fileBebasPerpus', 'fileTurnitin', 'fileKewirausahaan',
    ];

    /**
     * Setiap data skripsi yang dibuat atau diubah lewat aplikasi ini
     * (formulir pendaftaran, berkas) ditandai is_newapp = 1, supaya admin
     * dapat membedakannya dari data aplikasi lama.
     */
    protected static function booted(): void
    {
        static::saving(function (Skripsi $skripsi): void {
            $skripsi->is_newapp = 1;
        });

        // Tandai akun mahasiswa sedang mengikuti kegiatan Skripsi.
        static::saved(function (Skripsi $skripsi): void {
            DB::table('users')->where('NPM', $skripsi->NPM)->update(['kegiatan' => 'Skripsi']);
        });
    }

    public static function milik(string $npm): ?self
    {
        return static::where('NPM', $npm)->orderByDesc('id')->first();
    }

    /** Data lama bisa menyimpan tanda petik sebagai "*". */
    public static function dariDb(?string $teks): string
    {
        return str_replace('*', "'", (string) $teks);
    }

    public function nama(): string
    {
        return self::dariDb($this->namaMhs);
    }

    public function judulTampil(): string
    {
        return self::dariDb($this->judul);
    }

    /**
     * Berkas persyaratan yang berlaku untuk NPM ini. Berkas dengan batasan
     * angkatan/jurusan di config hanya muncul untuk mahasiswa yang sesuai.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function persyaratan(?string $npm): array
    {
        return array_filter(
            config('upp.skripsi_berkas'),
            fn (array $info): bool => (! isset($info['angkatan']) || $info['angkatan'] === Jurusan::angkatan($npm))
                && (! isset($info['jurusan']) || $info['jurusan'] === Jurusan::kode($npm)),
        );
    }

    /** Berkas wajib sudah terisi semua. */
    public function berkasLengkap(): bool
    {
        foreach (self::persyaratan($this->NPM) as $kolom => $info) {
            if (($info['wajib'] ?? true) && blank($this->{$kolom})) {
                return false;
            }
        }

        return true;
    }

    /** Formulir usulan ujian dapat dicetak setelah berkas wajib lengkap. */
    public function bolehCetak(): bool
    {
        return $this->berkasLengkap();
    }

    public function sudahDijadwalkan(): bool
    {
        return filled($this->waktu);
    }

    /** Contoh: "Rabu/ 03 Desember 2026". */
    public function tanggalUjian(): ?string
    {
        if (blank($this->tanggalProposal)) {
            return null;
        }

        return Carbon::parse($this->tanggalProposal)->locale('id')->translatedFormat('l/ d F Y');
    }

    /** @return array<int, array{nama: string, jabatan: string}> */
    public function timPenguji(): array
    {
        $jabatan = [1 => 'Ketua', 2 => 'Sekretaris', 3 => 'Anggota', 4 => 'Anggota', 5 => 'Anggota'];
        $tim = [];

        foreach ($jabatan as $i => $nama) {
            $tim[] = ['nama' => (string) $this->{'namaPendamping'.$i}, 'jabatan' => $nama];
        }

        return $tim;
    }

    /**
     * URL untuk membuka berkas: link Google Drive, atau file lama di folder
     * fileupload/ aplikasi lama (jika UPP_SKRIPSI_FILE_URL diisi). Null jika tidak bisa dibuka.
     */
    public function urlBerkas(string $kolom): ?string
    {
        $nilai = $this->{$kolom};

        if (DriveLink::isLink($nilai)) {
            return $nilai;
        }

        $dasar = config('upp.skripsi_file_url');

        return filled($nilai) && filled($dasar)
            ? rtrim($dasar, '/').'/'.rawurlencode(basename($nilai))
            : null;
    }
}
