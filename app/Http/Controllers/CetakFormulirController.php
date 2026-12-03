<?php

namespace App\Http\Controllers;

use App\Models\Pejabat;
use App\Models\Upp;
use App\Support\Jurusan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class CetakFormulirController extends Controller
{
    public function __invoke(): Response
    {
        $upp = Upp::with('mahasiswa')->where('npm', auth()->user()->NPM)->firstOrFail();
        abort_unless($upp->bolehCetak(), 403, 'Formulir hanya dapat dicetak setelah judul disetujui.');

        $pejabatId = Jurusan::pejabatId($upp->npm);

        $pdf = Pdf::loadView('pdf.formulir-upp', [
            'upp' => $upp,
            'nama' => $upp->mahasiswa?->nama_lengkap ?? '-',
            'jurusan' => Jurusan::nama($upp->npm),
            'pejabat' => $pejabatId ? Pejabat::find($pejabatId) : null,
            'tanggal' => now()->locale('id')->translatedFormat('l/ d F Y'),
            'kop' => $this->kop(),
        ])->setPaper('a4')->setOption(['isRemoteEnabled' => true]);

        return $pdf->stream('formulir-upp-'.$upp->npm.'.pdf');
    }

    /** Pakai public/images/header.jpg (kop lama) jika ada. */
    private function kop(): ?string
    {
        $path = public_path('images/header.jpg');

        return is_file($path) ? $path : null;
    }
}
