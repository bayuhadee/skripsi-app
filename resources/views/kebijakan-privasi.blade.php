@extends('layouts.legal')

@section('judul', 'Kebijakan Privasi')

@section('isi')
        <h1>Kebijakan Privasi (Privacy Policy)</h1>
        <p class="sub">Pendaftaran UPP dan Skripsi FEB Warmadewa</p>
        <p class="tgl">Terakhir diperbarui: 3 Desember 2026</p>

        <p>Halaman Kebijakan Privasi ini menjelaskan bagaimana layanan Pendaftaran UPP dan Skripsi FEB Warmadewa mengumpulkan, menggunakan, menyimpan, dan melindungi data pengguna sehubungan dengan penggunaan fitur login dengan akun Google, pemilihan atau unggah (upload) dokumen melalui Google Drive, serta tautan berbagi (link) file Google Drive.</p>

        <h2>1. Data yang Kami Kumpulkan dan Akses</h2>
        <dl class="huruf">
            <div><dt>a.</dt><dd><strong>Informasi Akun Google:</strong> Saat pengguna masuk (login) menggunakan akun Google, kami hanya menerima informasi profil dasar, yaitu nama, alamat email, foto profil, dan ID akun Google. Informasi ini disimpan untuk mengenali akun pengguna. Login tidak memberikan akses ke Google Drive pengguna.</dd></div>
            <div><dt>b.</dt><dd><strong>Akses Google Drive:</strong> Akses Google Drive hanya diminta saat pengguna memilih atau mengunggah berkas, dan hanya setelah pengguna menyetujuinya. Aplikasi memakai izin terbatas (<em>drive.file</em>), sehingga hanya dapat mengakses file yang dipilih atau diunggah pengguna melalui aplikasi ini. Aplikasi tidak dapat melihat file lain di Google Drive pengguna. Token akses hanya digunakan di peramban (browser) pengguna dan tidak disimpan di server kami.</dd></div>
            <div><dt>c.</dt><dd><strong>Data Pendaftaran:</strong> NPM (dicocokkan dengan data mahasiswa FEB), nama, jurusan, nomor telepon/HP, dosen pembimbing akademik, judul proposal, serta status verifikasi pendaftaran.</dd></div>
            <div><dt>d.</dt><dd><strong>Tautan Berkas:</strong> Berkas persyaratan (transkrip akademik, sertifikat UPP/BIMTEK, sertifikat Kerbaksos, bukti pembayaran, KRS terakhir, dan pas foto) serta file proposal tetap tersimpan di Google Drive milik pengguna. Aplikasi hanya menyimpan tautan (link) ke file tersebut, tidak menyalin isi file ke server kami.</dd></div>
            <div><dt>e.</dt><dd><strong>Data Teknis Dasar:</strong> Catatan teknis server, seperti waktu akses, alamat IP, jenis peramban (browser), dan catatan kesalahan sistem, untuk menjaga keamanan dan kelancaran layanan.</dd></div>
        </dl>

        <h2>2. Tujuan Penggunaan Data</h2>
        <p>Seluruh data dan akses Google Drive digunakan secara terbatas untuk keperluan akademik dan administrasi, meliputi:</p>
        <ul>
            <li>Memverifikasi identitas mahasiswa dan mencocokkan NPM dengan data mahasiswa FEB Warmadewa.</li>
            <li>Mencatat pendaftaran UPP (Usulan Proposal Penelitian) dan Skripsi beserta tautan berkas persyaratannya.</li>
            <li>Memungkinkan koordinator, staf administrasi, serta dosen pembimbing/penguji memeriksa kelengkapan berkas dan menyetujui judul.</li>
            <li>Menampilkan status pendaftaran dan mencetak formulir pendaftaran.</li>
        </ul>
        <p>Kami tidak pernah menjual, menyewakan, atau memperdagangkan data pribadi maupun dokumen akademik pengguna kepada pihak ketiga mana pun.</p>

        <h2>3. Penggunaan Google API &amp; Perlindungan Data</h2>
        <p>Penggunaan dan transfer informasi yang diterima dari Google API oleh aplikasi/website Pendaftaran UPP dan Skripsi FEB Warmadewa mematuhi <a href="https://developers.google.com/terms/api-services-user-data-policy" target="_blank" rel="noopener">Kebijakan Data Pengguna Layanan Google API (Google API Services User Data Policy)</a>, termasuk persyaratan Penggunaan Terbatas (Limited Use).</p>
        <p>Akses Google Drive hanya digunakan untuk dua hal: menampilkan pemilih file (Google Picker) dan mengubah pengaturan berbagi file yang dipilih pengguna (lihat bagian 4). Aplikasi tidak membaca, mengubah, atau menghapus isi file, dan tidak menggunakan data dari Google untuk iklan.</p>

        <h2>4. Keamanan dan Pembagian Data</h2>
        <ul>
            <li><strong>Penyimpanan:</strong> File berkas tetap berada di Google Drive milik pengguna dan dilindungi oleh infrastruktur keamanan Google. Data pendaftaran dan tautan berkas disimpan di basis data sistem akademik FEB Warmadewa.</li>
            <li><strong>Pengaturan Berbagi File:</strong> Saat pengguna memilih file melalui aplikasi, akses file tersebut diubah menjadi "Siapa saja yang memiliki link dapat melihat". Pengaturan ini diperlukan agar petugas verifikasi dapat membuka file tanpa meminta izin satu per satu. Artinya, siapa pun yang mengetahui tautan tersebut dapat melihat file. Jika perubahan otomatis gagal, pengguna diminta mengubah pengaturan berbagi secara manual.</li>
            <li><strong>Akses Terbatas di Aplikasi:</strong> Tautan berkas hanya ditampilkan di aplikasi kepada mahasiswa yang bersangkutan dan kepada koordinator, staf administrasi, serta dosen yang berkepentingan. Pengguna diimbau untuk tidak menyebarkan tautan berkas ke pihak lain.</li>
            <li><strong>Pemeriksaan Tautan:</strong> Server kami dapat memeriksa apakah tautan berkas dapat dibuka, tanpa mengunduh atau menyimpan isi file.</li>
        </ul>

        <h2>5. Hak dan Kontrol Pengguna</h2>
        <ul>
            <li><strong>Pencabutan Akses:</strong> Pengguna dapat mencabut izin akses aplikasi Pendaftaran UPP dan Skripsi FEB Warmadewa ke akun Google mereka kapan saja melalui halaman pengaturan <a href="https://myaccount.google.com/permissions" target="_blank" rel="noopener">Keamanan Akun Google (Google Account Security Settings)</a>.</li>
            <li><strong>Kendali atas File:</strong> File tetap menjadi milik pengguna. Pengguna dapat mengubah akses berbagi atau menghapus file di Google Drive setelah proses UPP dan Skripsi selesai. Selama proses verifikasi berlangsung, file dan akses berbaginya perlu dipertahankan agar dapat diperiksa.</li>
            <li><strong>Perbaikan dan Penghapusan Data:</strong> Selama berkas belum dikirim untuk verifikasi, pengguna dapat mengganti tautan berkas sendiri melalui aplikasi. Untuk perbaikan data lain atau permintaan penghapusan data setelah proses akademik selesai, mahasiswa dapat menghubungi admin/pengelola pendaftaran FEB Warmadewa.</li>
        </ul>

        <h2>6. Kebijakan Pihak Ketiga</h2>
        <p>Layanan ini terintegrasi dengan layanan Google (Login dengan Google, Google Drive, dan Google Picker). Oleh karena itu, penggunaan fitur penyimpanan dan autentikasi juga tunduk pada <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Kebijakan Privasi Google</a> dan <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Persyaratan Layanan Google</a>.</p>

        <h2>7. Perubahan Kebijakan Privasi</h2>
        <p>Pengelola Pendaftaran UPP dan Skripsi FEB Warmadewa dapat memperbarui Kebijakan Privasi ini sewaktu-waktu menyesuaikan kebutuhan sistem akademik atau peraturan universitas. Perubahan akan diinformasikan melalui halaman ini.</p>

        <h2>8. Kontak Pengelola</h2>
        <p>Apabila Anda memiliki pertanyaan, kendala teknis, atau permintaan terkait privasi data dalam proses pendaftaran UPP dan Skripsi, silakan hubungi:</p>
        @include('partials.kontak-pengelola')
@endsection
