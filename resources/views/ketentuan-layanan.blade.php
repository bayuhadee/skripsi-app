@extends('layouts.legal')

@section('judul', 'Ketentuan Layanan')

@section('isi')
        <h1>Ketentuan Layanan (Terms of Service)</h1>
        <p class="sub">Pendaftaran UPP dan Skripsi FEB Warmadewa</p>
        <p class="tgl">Terakhir diperbarui: 3 Desember 2026</p>

        <p>Selamat datang di layanan Pendaftaran UPP dan Skripsi FEB Warmadewa. Dengan mengakses, masuk (login) menggunakan akun Google, memilih atau mengunggah dokumen melalui Google Drive, atau menggunakan fitur apa pun pada aplikasi/website ini, Anda menyatakan telah membaca, memahami, dan menyetujui untuk terikat pada Ketentuan Layanan berikut serta <a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a> kami.</p>

        <h2>1. Ruang Lingkup Layanan</h2>
        <p>Layanan Pendaftaran UPP dan Skripsi FEB Warmadewa adalah sistem informasi akademik berbasis web yang memfasilitasi mahasiswa Fakultas Ekonomi dan Bisnis (FEB) Universitas Warmadewa dalam melakukan pendaftaran Usulan Proposal Penelitian (UPP) dan Skripsi. Layanan ini meliputi:</p>
        <ul>
            <li>login menggunakan akun Google;</li>
            <li>pengisian data pendaftaran dan judul proposal;</li>
            <li>pemilihan atau pengunggahan berkas persyaratan dari Google Drive milik mahasiswa, yang disimpan di aplikasi dalam bentuk tautan (link);</li>
            <li>verifikasi berkas dan persetujuan judul oleh koordinator, staf administrasi, dan dosen yang berwenang;</li>
            <li>informasi status pendaftaran dan pencetakan formulir pendaftaran.</li>
        </ul>

        <h2>2. Persyaratan Pengguna</h2>
        <dl class="huruf">
            <div><dt>a.</dt><dd>Layanan ini ditujukan bagi mahasiswa aktif FEB Universitas Warmadewa. Pendaftaran hanya dapat dilakukan dengan NPM yang terdaftar pada data mahasiswa FEB.</dd></div>
            <div><dt>b.</dt><dd>Pengguna wajib menggunakan akun Google yang sah dan aktif untuk login dan untuk memilih berkas dari Google Drive.</dd></div>
            <div><dt>c.</dt><dd>Pengguna bertanggung jawab penuh atas keamanan akun Google masing-masing dan segala aktivitas yang terjadi melalui akun tersebut pada layanan ini.</dd></div>
            <div><dt>d.</dt><dd>Pengguna wajib mengisi data pendaftaran (NPM, nomor telepon/HP, dosen pembimbing akademik, dan judul proposal) dengan benar.</dd></div>
        </dl>

        <h2>3. Ketentuan Berkas dan Penggunaan Google Drive</h2>
        <dl class="huruf">
            <div><dt>a.</dt><dd><strong>Keaslian dan Keakuratan Berkas:</strong> Mahasiswa menjamin bahwa seluruh berkas yang dilampirkan (transkrip akademik, sertifikat UPP/BIMTEK, sertifikat Kerbaksos, bukti pembayaran, KRS terakhir, pas foto, dan file proposal) adalah asli, valid, bebas dari plagiarisme, dan sesuai dengan pedoman akademik FEB Universitas Warmadewa.</dd></div>
            <div><dt>b.</dt><dd><strong>Format Berkas:</strong> Berkas yang dipilih melalui Google Drive wajib berformat PDF.</dd></div>
            <div><dt>c.</dt><dd><strong>Penyimpanan dan Izin Berbagi:</strong> Berkas tetap tersimpan di Google Drive milik mahasiswa; aplikasi hanya menyimpan tautannya. Dengan memilih berkas melalui aplikasi, pengguna mengizinkan aplikasi mengubah akses berkas tersebut menjadi "Siapa saja yang memiliki link dapat melihat", dan mengizinkan koordinator, staf administrasi, serta dosen pembimbing/penguji yang berkepentingan untuk membuka dan memeriksa berkas tersebut.</dd></div>
            <div><dt>d.</dt><dd><strong>Menjaga Berkas Tetap Dapat Diakses:</strong> Pengguna wajib tidak menghapus, memindahkan, atau mengubah akses berbagi berkas sampai proses UPP dan Skripsi selesai. Berkas yang tidak dapat dibuka oleh petugas dapat menyebabkan pendaftaran ditolak.</dd></div>
            <div><dt>e.</dt><dd><strong>Perubahan Berkas:</strong> Tautan berkas dapat diganti selama berkas belum dikirim untuk verifikasi. Setelah permintaan validasi dikirim, berkas tidak dapat diubah sampai selesai diverifikasi.</dd></div>
            <div><dt>f.</dt><dd><strong>Batasan Konten:</strong> Pengguna dilarang melampirkan file yang mengandung virus, malware, skrip berbahaya, atau konten yang tidak berkaitan dengan proses pendaftaran UPP dan Skripsi.</dd></div>
        </dl>

        <h2>4. Penggunaan Tautan Berkas</h2>
        <dl class="huruf">
            <div><dt>a.</dt><dd>Tautan berkas hanya ditampilkan di aplikasi kepada mahasiswa yang bersangkutan dan kepada petugas yang berwenang. Karena berkas dapat dilihat oleh siapa saja yang memiliki tautannya, pengguna dilarang menyebarluaskan tautan berkas kepada pihak luar yang tidak berkepentingan.</dd></div>
            <div><dt>b.</dt><dd>Pengguna dilarang menyalahgunakan tautan berkas milik mahasiswa lain atau tautan lain dari layanan ini untuk kepentingan di luar urusan akademik FEB Universitas Warmadewa.</dd></div>
        </dl>

        <h2>5. Hak Kekayaan Intelektual</h2>
        <dl class="huruf">
            <div><dt>a.</dt><dd>Seluruh hak cipta atas karya ilmiah (naskah UPP dan Skripsi) yang dilampirkan tetap menjadi milik mahasiswa dan/atau pembimbing sesuai dengan ketentuan hak kekayaan intelektual yang berlaku di Universitas Warmadewa.</dd></div>
            <div><dt>b.</dt><dd>Desain sistem, alur aplikasi, kode sumber, serta materi panduan pada situs Pendaftaran UPP dan Skripsi FEB Warmadewa merupakan hak milik pengelola layanan.</dd></div>
        </dl>

        <h2>6. Pembatasan Tanggung Jawab</h2>
        <dl class="huruf">
            <div><dt>a.</dt><dd>Pengelola berupaya menjaga ketersediaan dan kelancaran sistem setiap saat, namun tidak bertanggung jawab atas gangguan teknis yang disebabkan oleh pemeliharaan server, gangguan jaringan internet pengguna, atau gangguan layanan pihak ketiga (termasuk gangguan pada layanan Google Drive dan login Google).</dd></div>
            <div><dt>b.</dt><dd>Keterlambatan atau penolakan pendaftaran akibat kesalahan pengguna (seperti file rusak, salah format, salah berkas, berkas dihapus atau aksesnya diubah, atau melewati tenggat waktu yang ditetapkan prodi/fakultas) menjadi tanggung jawab pengguna.</dd></div>
        </dl>

        <h2>7. Penolakan, Penangguhan, atau Pembatalan Pendaftaran</h2>
        <p>Pengelola berhak menolak berkas atau judul pendaftaran dengan disertai keterangan, membatalkan pendaftaran, atau menangguhkan akses pengguna apabila ditemukan pelanggaran terhadap ketentuan ini, pemalsuan dokumen akademik, atau penyalahgunaan sistem. Untuk berkas atau judul yang ditolak, mahasiswa dapat memperbaikinya dan mengirim ulang melalui aplikasi.</p>

        <h2>8. Perubahan Ketentuan Layanan</h2>
        <p>Pengelola Pendaftaran UPP dan Skripsi FEB Warmadewa berhak mengubah atau memperbarui Ketentuan Layanan ini sewaktu-waktu. Perubahan akan berlaku segera setelah dipublikasikan pada halaman ini.</p>

        <h2>9. Hukum yang Berlaku</h2>
        <p>Ketentuan Layanan ini diatur dan ditafsirkan berdasarkan hukum yang berlaku di Negara Kesatuan Republik Indonesia serta peraturan akademik yang berlaku di Universitas Warmadewa.</p>

        <h2>10. Kontak Pengelola</h2>
        <p>Jika Anda memiliki pertanyaan mengenai Ketentuan Layanan ini, silakan hubungi:</p>
        @include('partials.kontak-pengelola')
@endsection
