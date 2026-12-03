{{-- Layout halaman publik (Kebijakan Privasi, Ketentuan Layanan). CSS inline supaya tidak butuh build Vite. --}}
@php
    $logo = \App\Support\Logo::url();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Pendaftaran UPP dan Skripsi FEB Warmadewa</title>
    @if ($logo)
        <link rel="icon" href="{{ $logo }}">
    @endif
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8fafc; color: #1e293b; font: 16px/1.7 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        .wrap { max-width: 820px; margin: 0 auto; padding: 32px 20px 56px; }
        header { display: flex; align-items: center; gap: 16px; margin-bottom: 24px; }
        header img { height: 64px; width: auto; }
        header .app { font-weight: 600; font-size: 1.05rem; }
        header .fak { color: #64748b; font-size: .9rem; }
        main { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 32px 36px; }
        h1 { margin: 0 0 4px; font-size: 1.6rem; line-height: 1.3; }
        .sub { margin: 0; font-weight: 600; color: #334155; }
        .tgl { margin: 4px 0 20px; color: #64748b; font-size: .9rem; }
        h2 { margin: 28px 0 8px; font-size: 1.1rem; color: #1d4ed8; }
        p { margin: 0 0 12px; }
        ul { margin: 0 0 12px; padding-left: 22px; }
        li { margin-bottom: 6px; }
        dl.huruf { margin: 0; }
        dl.huruf div { display: flex; gap: 8px; margin-bottom: 8px; }
        dl.huruf dt { flex: 0 0 18px; }
        dl.huruf dd { margin: 0; }
        table.kontak { border-collapse: collapse; }
        table.kontak td { padding: 3px 12px 3px 0; vertical-align: top; }
        table.kontak td:first-child { font-weight: 600; white-space: nowrap; }
        a { color: #1d4ed8; }
        footer { margin-top: 20px; text-align: center; font-size: .9rem; color: #64748b; }
        @media (max-width: 600px) { main { padding: 22px 18px; } h1 { font-size: 1.35rem; } }
    </style>
</head>
<body>
<div class="wrap">
    <header>
        @if ($logo)
            <img src="{{ $logo }}" alt="Logo FEB Universitas Warmadewa">
        @endif
        <div>
            <div class="app">Aplikasi Pendaftaran UPP &amp; Skripsi</div>
            <div class="fak">Fakultas Ekonomi dan Bisnis Universitas Warmadewa</div>
        </div>
    </header>

    <main>
@yield('isi')
    </main>

    <footer>
        <a href="{{ url('/') }}">Kembali ke aplikasi</a>
        &middot; <a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a>
        &middot; <a href="{{ route('ketentuan-layanan') }}">Ketentuan Layanan</a>
    </footer>
</div>
</body>
</html>
