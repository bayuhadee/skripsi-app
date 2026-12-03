{{-- Kontak pengelola untuk halaman legal. Baris email tampil jika UPP_KONTAK_EMAIL diisi. --}}
@php($email = config('upp.kontak_email'))
<table class="kontak">
    <tr><td>Pengelola</td><td>Panitia / Bagian Akademik Pendaftaran UPP dan Skripsi FEB Warmadewa</td></tr>
    <tr><td>Instansi</td><td>Fakultas Ekonomi dan Bisnis, Universitas Warmadewa</td></tr>
    <tr><td>Alamat</td><td>Jl. Terompong No. 24, Tanjung Bungkak, Denpasar, Bali</td></tr>
    @if (filled($email))
        <tr><td>Email</td><td><a href="mailto:{{ $email }}">{{ $email }}</a></td></tr>
    @endif
    <tr><td>Website</td><td><a href="{{ url('/') }}">{{ url('/') }}</a></td></tr>
</table>
