{{--
    Google Picker untuk kolom berkas. Dipasang lewat render hook di
    MahasiswaPanelProvider. Alur:
    1. Klik kolom/tombol -> minta izin akses Drive (scope drive.file, hanya file yang dipilih).
    2. Picker tampil: tab "Drive Saya" (PDF) dan tab "Upload".
    3. File dipilih -> akses diubah menjadi "Siapa saja yang memiliki link" -> link diisi ke kolom.

    Tombol "Upload dari HP": pemilih file bawaan perangkat -> upload langsung ke
    Drive mahasiswa (Drive API, tanpa iframe/cookie pihak ketiga) -> bagikan -> link diisi.
--}}
<script data-navigate-once>
    (() => {
        if (window.uppDrive) {
            return;
        }

        const cfg = @js(\App\Support\GooglePicker::konfigurasi());

        const muatScript = (src) => new Promise((resolve, reject) => {
            const el = document.createElement('script');
            el.src = src;
            el.async = true;
            el.onload = resolve;
            el.onerror = () => reject(new Error('Gagal memuat ' + src));
            document.head.appendChild(el);
        });

        const notif = (judul, isi, status = 'danger') => {
            if (window.FilamentNotification) {
                new FilamentNotification().title(judul).body(isi)[status]().send();
            } else {
                alert(judul + '\n' + isi);
            }
        };

        // Dimuat lebih awal supaya popup izin Google dibuka langsung dari klik
        // (popup yang dibuka setelah menunggu bisa diblokir browser).
        const siap = Promise.all([
            muatScript('https://apis.google.com/js/api.js')
                .then(() => new Promise((r) => gapi.load('picker', r))),
            muatScript('https://accounts.google.com/gsi/client'),
        ]);

        // Token akses (scope drive.file, berlaku +/- 1 jam) disimpan di sessionStorage
        // agar izin tidak diminta ulang setiap pindah halaman.
        const KUNCI = 'uppDriveToken';
        let token = null;
        let tokenKedaluwarsa = 0;
        try {
            const tersimpan = JSON.parse(sessionStorage.getItem(KUNCI) ?? 'null');
            if (tersimpan && tersimpan.email === cfg.email && Date.now() < tersimpan.exp) {
                token = tersimpan.token;
                tokenKedaluwarsa = tersimpan.exp;
            }
        } catch (e) {}
        const tokenBerlaku = () => token && Date.now() < tokenKedaluwarsa;
        let tokenClient = null;
        let tungguToken = null;

        const mintaToken = () => new Promise((resolve, reject) => {
            if (tokenBerlaku()) {
                resolve(token);

                return;
            }

            tokenClient ??= google.accounts.oauth2.initTokenClient({
                client_id: cfg.clientId,
                scope: cfg.scope,
                login_hint: cfg.email ?? undefined,
                callback: () => {},
            });

            tungguToken = { resolve, reject };
            tokenClient.callback = (resp) => {
                if (resp.error) {
                    tungguToken.reject(new Error(resp.error));

                    return;
                }
                token = resp.access_token;
                tokenKedaluwarsa = Date.now() + (Number(resp.expires_in) - 60) * 1000;
                try {
                    sessionStorage.setItem(KUNCI, JSON.stringify({ token, exp: tokenKedaluwarsa, email: cfg.email }));
                } catch (e) {}
                tungguToken.resolve(token);
            };
            tokenClient.error_callback = (err) => tungguToken.reject(new Error(err?.type ?? 'popup'));
            tokenClient.requestAccessToken({ prompt: '' });
        });

        // Ubah akses file menjadi "Siapa saja yang memiliki link" (reader).
        const bagikan = async (fileId) => {
            const resp = await fetch(
                'https://www.googleapis.com/drive/v3/files/' + encodeURIComponent(fileId) + '/permissions?supportsAllDrives=true',
                {
                    method: 'POST',
                    headers: {
                        Authorization: 'Bearer ' + token,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ role: 'reader', type: 'anyone', allowFileDiscovery: false }),
                },
            );

            return resp.ok;
        };

        const tampilkanPicker = ($wire, statePath) => {
            const P = google.picker;

            const driveSaya = new P.DocsView(P.ViewId.DOCS)
                .setMimeTypes('application/pdf')
                .setIncludeFolders(true)
                .setOwnedByMe(true)
                .setMode(P.DocsViewMode.LIST);

            const upload = new P.DocsUploadView().setIncludeFolders(true);

            new P.PickerBuilder()
                .setTitle('Pilih file PDF')
                .setLocale('id')
                .setOAuthToken(token)
                .setDeveloperKey(cfg.apiKey)
                .setAppId(cfg.appId)
                .setOrigin(window.location.protocol + '//' + window.location.host)
                .addView(driveSaya)
                .addView(upload)
                .setCallback(async (data) => {
                    if (data[P.Response.ACTION] !== P.Action.PICKED) {
                        return;
                    }

                    const doc = data[P.Response.DOCUMENTS][0];

                    if (doc[P.Document.MIME_TYPE] !== 'application/pdf') {
                        notif('File harus PDF', 'File "' + doc[P.Document.NAME] + '" bukan PDF. Silakan pilih file PDF.');

                        return;
                    }

                    await isiLink($wire, statePath, doc[P.Document.ID]);
                })
                .build()
                .setVisible(true);
        };

        const isiLink = async ($wire, statePath, fileId) => {
            if (! (await bagikan(fileId))) {
                notif(
                    'Akses file belum dapat diubah otomatis',
                    'Buka file di Google Drive, klik Bagikan, lalu ubah Akses umum menjadi "Siapa saja yang memiliki link". '
                    + 'Jika memakai akun kampus dan pilihan itu tidak ada, gunakan akun Gmail pribadi.',
                    'warning',
                );
            }

            $wire.set(statePath, 'https://drive.google.com/file/d/' + fileId + '/view');
        };

        // Upload file ke Drive mahasiswa (multipart, tanpa iframe).
        const uploadKeDrive = async (file) => {
            const batas = 'upp' + Math.random().toString(36).slice(2);
            const metadata = { name: file.name, mimeType: 'application/pdf' };
            const body = new Blob([
                '--' + batas + '\r\nContent-Type: application/json; charset=UTF-8\r\n\r\n',
                JSON.stringify(metadata),
                '\r\n--' + batas + '\r\nContent-Type: application/pdf\r\n\r\n',
                file,
                '\r\n--' + batas + '--',
            ]);

            const resp = await fetch('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&fields=id', {
                method: 'POST',
                headers: {
                    Authorization: 'Bearer ' + token,
                    'Content-Type': 'multipart/related; boundary=' + batas,
                },
                body,
            });

            if (! resp.ok) {
                throw new Error('upload ' + resp.status);
            }

            return (await resp.json()).id;
        };

        const pilihFileHp = ($wire, statePath) => {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'application/pdf,.pdf';
            input.addEventListener('change', async () => {
                const file = input.files?.[0];

                if (! file) {
                    return;
                }

                const pdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);

                if (! pdf) {
                    notif('File harus PDF', 'File "' + file.name + '" bukan PDF. Silakan pilih file PDF.');

                    return;
                }

                if (file.size > cfg.maksUploadMb * 1024 * 1024) {
                    notif('File terlalu besar', 'Ukuran file maksimal ' + cfg.maksUploadMb + ' MB.');

                    return;
                }

                notif('Mengupload file…', file.name, 'info');

                try {
                    await isiLink($wire, statePath, await uploadKeDrive(file));
                    notif('File terupload ke Google Drive', 'Klik Simpan untuk menyimpan berkas.', 'success');
                } catch (e) {
                    if (e.message === 'upload 401') {
                        token = null;
                        sessionStorage.removeItem(KUNCI);
                    }
                    notif('Upload gagal', 'Periksa koneksi internet lalu coba lagi.');
                }
            });
            input.click();
        };

        window.uppDrive = {
            // Pemilih file hanya boleh dibuka langsung dari klik. Jika izin Drive belum
            // ada, minta izin dulu; setelah itu buka pemilih file bila browser masih
            // mengizinkan, atau minta mahasiswa klik sekali lagi.
            async upload($wire, statePath) {
                if (tokenBerlaku()) {
                    pilihFileHp($wire, statePath);

                    return;
                }

                try {
                    await siap;
                    await mintaToken();
                } catch (e) {
                    notif('Izin Google Drive belum diberikan', 'Izinkan akses agar file dapat diupload ke Google Drive Anda.');

                    return;
                }

                if (navigator.userActivation?.isActive) {
                    pilihFileHp($wire, statePath);
                } else {
                    notif('Izin Google Drive diberikan', 'Klik "Upload dari HP" sekali lagi untuk memilih file.', 'success');
                }
            },

            async pilih($wire, statePath) {
                try {
                    await siap;
                    await mintaToken();
                    tampilkanPicker($wire, statePath);
                } catch (e) {
                    const ditolak = ['access_denied', 'popup_closed'].includes(e.message);
                    notif(
                        ditolak ? 'Izin Google Drive belum diberikan' : 'Google Drive tidak dapat dibuka',
                        ditolak
                            ? 'Izinkan akses agar file dapat dipilih.'
                            : 'Periksa koneksi internet atau izinkan popup untuk situs ini, lalu coba lagi.',
                    );
                }
            },
        };
    })();
</script>
