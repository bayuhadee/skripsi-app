<?php

return [

    /*
    | Folder induk berkas lama (upload file). Berkas baru berupa link Google Drive;
    | folder ini hanya dipakai untuk menampilkan data lama berisi {NPM}.pdf,
    | contoh: file_bimtek/2234121016.pdf
    */
    'file_path' => env('UPP_FILE_PATH') ?: storage_path('app/upp'),

    'max_file_kb' => (int) env('UPP_MAX_FILE_KB', 2048),

    /*
    | Berkas dilampirkan sebagai link Google Drive. Jika true, link dicek
    | apakah sudah dibagikan "Siapa saja yang memiliki link".
    */
    'cek_akses_drive' => (bool) env('UPP_CEK_AKSES_DRIVE', true),

    /*
    | Logo: taruh file di public/images/logo-feb.png. UPP_LOGO_URL hanya dipakai
    | jika file itu tidak ada (URL situs FEB tidak mengizinkan gambar diambil langsung).
    */
    'logo_url' => env('UPP_LOGO_URL'),

    /*
    | Email kontak pengelola di halaman Kebijakan Privasi. Kosong = baris email disembunyikan.
    */
    'kontak_email' => env('UPP_KONTAK_EMAIL'),

    /*
    | Persyaratan berkas: kolom tbupp => [label, subfolder].
    | Urutan sama dengan halaman lama.
    */
    'berkas' => [
        'filetranskrip' => ['label' => 'Transkrip Akademik', 'folder' => 'file_transkrip'],
        'filebimtek' => ['label' => 'Sertifikat UPP/BIMTEK Teknis Penulisan Proposal Penelitian', 'folder' => 'file_bimtek'],
        'filebaksos' => ['label' => 'Sertifikat Kerbaksos', 'folder' => 'file_baksos'],
        'filepengabdian' => ['label' => 'Bukti Pembayaran BNI', 'folder' => 'file_pengabdian'],
        'filekrs' => ['label' => 'Kartu Rencana Studi/KRS Terakhir', 'folder' => 'file_krs'],
        'filefoto' => ['label' => 'Foto Berwarna Ukuran 3x4', 'folder' => 'file_foto'],
    ],

    'proposal' => ['label' => 'File Proposal Penelitian', 'folder' => 'file_proposal'],

    /*
    | Persyaratan pendaftaran ujian skripsi: kolom tbskripsi => [label, wajib].
    | Urutan sama dengan aplikasi lama (tampil.php).
    | Opsional: angkatan dan jurusan (kode) = berkas hanya untuk mahasiswa tersebut.
    */
    'skripsi_berkas' => [
        'fileSkripsi' => ['label' => 'File Skripsi', 'wajib' => true],
        'fileSpp' => ['label' => 'File SPP Terakhir', 'wajib' => true],
        'fileKrs' => ['label' => 'File KRS Terakhir', 'wajib' => true],
        'fileTranskrip' => ['label' => 'File Transkrip Akademik', 'wajib' => true],
        'fileKartuBimbingan' => ['label' => 'File Kartu Bimbingan Skripsi', 'wajib' => true],
        'fileSkk' => ['label' => 'File SKK (tidak wajib untuk Non Reguler)', 'wajib' => false],
        'fileBebasPerpus' => ['label' => 'File Bukti Pembayaran BNI', 'wajib' => true],
        'fileTurnitin' => ['label' => 'File Turnitin', 'wajib' => true],
        'fileKewirausahaan' => [
            'label' => 'Sertifikat Kewirausahaan (khusus angkatan 2023 Prodi Manajemen)',
            'wajib' => true,
            'angkatan' => '2023',
            'jurusan' => '32',
        ],
    ],

    /*
    | URL folder file lama aplikasi skripsi (berisi nama file, bukan link Drive),
    | mis. https://skripsi.fewarmadewa.ac.id/fileupload. Kosong = file lama tidak ditautkan.
    */
    'skripsi_file_url' => env('UPP_SKRIPSI_FILE_URL'),

    /*
    | Kode jurusan = 2 digit mulai digit ke-8 dari belakang NPM (App\Support\Jurusan).
    | pejabat = tbpejabat.id Ka. Prodi untuk tanda tangan formulir.
    */
    'jurusan' => [
        '31' => ['nama' => 'Ekonomi Pembangunan', 'pejabat' => 5],
        '32' => ['nama' => 'Manajemen', 'pejabat' => 6],
        '33' => ['nama' => 'Akuntansi', 'pejabat' => 4],
        '34' => ['nama' => 'Akuntansi Perpajakan', 'pejabat' => 16],
    ],

];
