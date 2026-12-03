<?php

namespace App\Http\Controllers;

use App\Models\Pejabat;
use App\Models\Skripsi;
use App\Support\Jurusan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/**
 * Formulir Usulan Ujian Skripsi (pengganti cetakformulirusulanujianskripsi.php).
 */
class CetakFormulirSkripsiController extends Controller
{
    public function __invoke(): Response
    {
        $skripsi = Skripsi::milik((string) auth()->user()->NPM);
        abort_if($skripsi === null, 404);
        abort_unless($skripsi->bolehCetak(), 403, 'Formulir dapat dicetak setelah semua berkas wajib dilampirkan.');

        $pejabatId = Jurusan::pejabatId($skripsi->NPM);
        $kop = public_path('images/header.jpg');

        $pdf = Pdf::loadView('pdf.formulir-skripsi', [
            'skripsi' => $skripsi,
            'nama' => $skripsi->nama() ?: '-',
            'jurusan' => Jurusan::nama($skripsi->NPM),
            'pejabat' => $pejabatId ? Pejabat::find($pejabatId) : null,
            'tanggal' => now()->locale('id')->translatedFormat('l/ d F Y'),
            'kop' => is_file($kop) ? $kop : null,
        ])->setPaper('a4');

        return $pdf->stream('formulir-ujian-skripsi-'.$skripsi->NPM.'.pdf');
    }
}
