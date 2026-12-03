<?php

namespace App\Http\Controllers;

use App\Models\Upp;
use App\Support\BerkasStorage;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Menampilkan berkas milik mahasiswa yang sedang login saja.
 */
class BerkasController extends Controller
{
    public function show(string $kolom): StreamedResponse
    {
        $daftar = config('upp.berkas') + ['fileproposal' => config('upp.proposal')];
        abort_unless(isset($daftar[$kolom]), 404);

        $upp = Upp::where('npm', auth()->user()->NPM)->firstOrFail();
        $path = BerkasStorage::path($daftar[$kolom]['folder'], $upp->{$kolom});
        abort_if($path === null, 404, 'Berkas belum diupload.');

        return Storage::disk('upp')->response($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ], 'inline');
    }
}
