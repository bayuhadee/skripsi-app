# Pendaftaran UPP - FEB Universitas Warmadewa

Aplikasi pendaftaran Usulan Proposal Penelitian (UPP) untuk mahasiswa.
Laravel 12 + Filament v4. Verifikasi berkas/judul dilakukan di aplikasi lain.

## Penting: database bersama

Aplikasi ini memakai tabel yang sudah ada (`users`, `tbmahasiswa`, `tbdosen`,
`tbpejabat`, `tbupp`) dan **tidak punya migrasi**. Jangan jalankan
`php artisan migrate` di database produksi. Session dan cache memakai driver
`file`, jadi tidak ada tabel baru.

Kolom yang ditulis aplikasi ini di `tbupp`: `npm`, `telp`, `dosenPA`,
`tgl_daftar`, `file*`, `judul`, `fileproposal`, `status_verifikasi`.
Kolom `users` yang ditulis: `google_id`, `avatar`, `name`, `email`, `NPM`,
`password` (acak, tidak dipakai).

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Isi `.env`:

| Variabel | Keterangan |
|---|---|
| `APP_URL` | contoh `https://upp.fewarmadewa.ac.id` |
| `DB_*` | database yang sama dengan aplikasi lama |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` | dari Google Cloud Console |
| `GOOGLE_PICKER_API_KEY`, `GOOGLE_APP_ID` | untuk memilih file dari Google Drive (lihat di bawah) |
| `UPP_FILE_PATH` | folder induk berkas lama (berisi `file_bimtek`, `file_baksos`, dst), hanya untuk menampilkan data lama. Kosong = `storage/app/upp` |
| `UPP_CEK_AKSES_DRIVE` | `true` = link Drive dicek sudah dibagikan "Siapa saja yang memiliki link" |

### Google OAuth

Google Cloud Console > APIs & Services > Credentials > OAuth client ID (Web application).
Authorized redirect URI:

- lokal: `http://localhost:8000/auth/google/callback`
- produksi: `https://<domain>/auth/google/callback`

### Google Picker (pilih/upload file dari Google Drive)

Di project Google Cloud yang sama dengan OAuth login:

1. APIs & Services > Library: aktifkan **Google Picker API** dan **Google Drive API**.
2. Credentials > Create credentials > **API key**. Batasi: Application
   restrictions = Websites (`https://<domain>/*`, `http://localhost:8000/*`);
   API restrictions = Google Picker API. Isi ke `GOOGLE_PICKER_API_KEY`.
3. `GOOGLE_APP_ID` = **Project number** (Dashboard / IAM & Admin > Settings).
4. OAuth client ID (yang dipakai login) > **Authorized JavaScript origins**:
   tambahkan `https://<domain>` dan `http://localhost:8000`.
5. OAuth consent screen > Data access/Scopes: tambahkan
   `https://www.googleapis.com/auth/drive.file` (non-sensitif: hanya file yang
   dipilih mahasiswa, bukan seluruh Drive).

Alur di halaman Berkas dan Judul: klik kolom atau ikon folder > izinkan akses
Drive (sekali per sesi) > pilih PDF atau tab Upload > aplikasi mengubah akses
file menjadi "Siapa saja yang memiliki link" > link terisi otomatis.

Jika `GOOGLE_PICKER_API_KEY` kosong, kolom kembali bisa diisi manual (tempel
link). Akun Google Workspace kampus yang melarang berbagi ke publik tidak bisa
diubah aksesnya otomatis; mahasiswa diminta memakai akun Gmail pribadi.

### Logo

Simpan logo FEB di `public/images/logo-feb.png`. Tanpa file ini, nama
aplikasi tampil sebagai teks. (URL logo di situs FEB tidak bisa dipakai
langsung karena server mengembalikan halaman HTML, bukan gambar.)

### Kop formulir (opsional)

Taruh kop lama di `public/images/header.jpg`. Jika tidak ada, formulir
memakai `public/images/logo-feb.png` + teks nama fakultas.

## Menjalankan

```bash
php artisan serve
php artisan test
```

## Alur dan status

| `status_verifikasi` | Arti | Diubah oleh |
|---|---|---|
| NULL | sudah daftar, berkas belum dikirim | aplikasi ini (daftar) |
| `0` | berkas menunggu verifikasi | aplikasi ini (kirim berkas) |
| `9` | berkas ditolak (`ket_kor`) | verifikator |
| `1` + judul kosong | berkas disetujui, isi judul | verifikator |
| `1` + judul ada | judul menunggu verifikasi | aplikasi ini (kirim judul) |
| `8` | judul ditolak (`ket_kejur`) | verifikator |
| `2` / `3` | judul disetujui, boleh cetak formulir | verifikator |

## Berkas = link Google Drive

Mahasiswa melampirkan link file PDF di Google Drive masing-masing. Kolom
`filebimtek`, `filebaksos`, `filepengabdian`, `filetranskrip`, `filekrs`,
`filefoto`, dan `fileproposal` menyimpan URL baku:

    https://drive.google.com/file/d/{ID}/view

- Link `open?id=...`, `.../view?usp=sharing`, dan `docs.google.com/.../d/...`
  diterima dan diubah ke format di atas (maks. 100 karakter).
- Saat disimpan, aplikasi mengecek file bisa dibuka tanpa login. Link privat
  atau tidak ditemukan ditolak. Jika Google tidak bisa dihubungi, link diterima.
- Data lama yang masih berisi `{NPM}.pdf` tetap bisa dibuka dari folder
  `UPP_FILE_PATH`, sampai mahasiswa menggantinya dengan link.

**Aplikasi verifikator harus disesuaikan**: jika nilai kolom diawali `http`,
buka sebagai link; jika tidak, buka file lokal seperti sebelumnya.

Pemetaan kolom, folder, jurusan, dan pejabat ada di `config/upp.php`.
