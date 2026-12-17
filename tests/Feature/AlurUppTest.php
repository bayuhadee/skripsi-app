<?php

namespace Tests\Feature;

use App\Filament\Pages\Berkas;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\InputNpm;
use App\Filament\Pages\Judul;
use App\Filament\Pages\Pendaftaran;
use App\Models\Upp;
use App\Models\User;
use Filament\Facades\Filament;
use App\Support\DriveLink;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Livewire\Livewire;
use Tests\TestCase;

class AlurUppTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->buatTabelLama();
        Storage::fake('upp');
        // ID berawalan "privat" / "hilang" meniru file yang tidak bisa dibuka.
        Http::fake(function ($request) {
            return match (true) {
                str_contains($request->url(), '/d/privat') => Http::response('', 302, ['Location' => 'https://accounts.google.com/']),
                str_contains($request->url(), '/d/hilang') => Http::response('', 404),
                default => Http::response('ok', 200),
            };
        });
        Filament::setCurrentPanel(Filament::getPanel('mahasiswa'));
    }

    private function user(?string $npm = '2232121016'): User
    {
        return User::create([
            'name' => 'Mhs', 'email' => uniqid().'@gmail.com', 'password' => 'x', 'NPM' => $npm,
        ]);
    }

    private function upp(array $attr = []): Upp
    {
        // forceFill: ket_kor/ket_kejur diisi aplikasi verifikator, tidak fillable di sini.
        return tap((new Upp)->forceFill(array_merge([
            'npm' => '2232121016', 'telp' => '08123456789', 'dosenPA' => 'Dr. Dosen Satu',
            'tgl_daftar' => '2026-11-25', 'status_verifikasi' => null,
        ], $attr)))->save();
    }

    private function link(string $id = 'AbCdEfGhIjKlMnOpQrStUvWxYz012345'): string
    {
        return 'https://drive.google.com/file/d/'.$id.'/view?usp=sharing';
    }

    private function baku(string $id = 'AbCdEfGhIjKlMnOpQrStUvWxYz012345'): string
    {
        return 'https://drive.google.com/file/d/'.$id.'/view';
    }

    public function test_tamu_diarahkan_ke_login_dan_login_tampil(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Login dengan Google')
            ->assertSee('Pastikan Anda masuk dengan akun Google milik Anda sendiri.');
    }

    public function test_callback_google_membuat_user_baru(): void
    {
        $g = (new SocialiteUser)->map(['id' => 'g-1', 'name' => 'Budi', 'email' => 'budi@gmail.com', 'avatar' => 'http://a/b.png']);
        Socialite::shouldReceive('driver->user')->andReturn($g);

        $this->get('/auth/google/callback')->assertRedirect();

        $this->assertDatabaseHas('users', ['google_id' => 'g-1', 'email' => 'budi@gmail.com', 'NPM' => null]);
        $this->assertAuthenticated();
    }

    public function test_user_tanpa_npm_diarahkan_ke_input_npm(): void
    {
        $this->actingAs($this->user(null))->get('/')->assertRedirect('/npm');
    }

    public function test_input_npm_tidak_terdaftar_ditolak(): void
    {
        $user = $this->user(null);
        $this->actingAs($user);

        Livewire::test(InputNpm::class)
            ->fillForm(['npm' => '9999999999'])
            ->call('simpan')
            ->assertHasFormErrors(['npm']);

        $this->assertNull($user->fresh()->NPM);
    }

    public function test_input_npm_milik_akun_lain_ditolak(): void
    {
        $pemilik = $this->user('2232121016');
        $this->actingAs($this->user(null));

        Livewire::test(InputNpm::class)
            ->fillForm(['npm' => '2232121016'])
            ->call('simpan')
            ->assertHasFormErrors(['npm'])
            ->assertSee($pemilik->email)
            ->assertSee('Silahkan login dengan email tersebut.')
            ->assertSee('hubungi TU untuk mereset data.');
    }

    public function test_input_npm_valid_tersimpan(): void
    {
        $user = $this->user(null);
        $this->actingAs($user);

        Livewire::test(InputNpm::class)
            ->fillForm(['npm' => '2233121099'])
            ->call('simpan')
            ->assertHasNoFormErrors()
            ->assertRedirect(Dashboard::getUrl());

        $this->assertSame('2233121099', $user->fresh()->NPM);
    }

    public function test_belum_daftar_diarahkan_ke_pendaftaran_dan_form_terisi(): void
    {
        $this->actingAs($this->user());

        $this->get('/')->assertRedirect('/pendaftaran');
        Livewire::test(Dashboard::class)->assertRedirect(Pendaftaran::getUrl());

        Livewire::test(Pendaftaran::class)
            ->assertSchemaStateSet(['npm' => '2232121016', 'jurusan' => 'Manajemen', 'nama' => "I Made A'gus"], 'form')
            ->fillForm(['telp' => '081234567890', 'dosenPA' => 'Dr. Dosen Dua'])
            ->call('simpan')
            ->assertHasNoFormErrors()
            ->assertRedirect(Berkas::getUrl());

        $upp = Upp::where('npm', '2232121016')->first();
        $this->assertSame('Dr. Dosen Dua', $upp->dosenPA);
        $this->assertNull($upp->status_verifikasi);
        $this->assertSame(now()->toDateString(), (string) $upp->tgl_daftar);
    }

    public function test_simpan_data_dan_berkas_menandai_is_newapp_dan_kegiatan_upp(): void
    {
        $this->actingAs($this->user());
        $baru = fn () => (int) DB::table('tbupp')->where('npm', '2232121016')->value('is_newapp');
        $kegiatan = fn () => DB::table('users')->where('NPM', '2232121016')->value('kegiatan');
        $lama = function (array $attr = []) {
            DB::table('tbupp')->where('npm', '2232121016')->update(['is_newapp' => 0] + $attr);
            DB::table('users')->where('NPM', '2232121016')->update(['kegiatan' => null]);
        };

        // Pendaftaran baru
        Livewire::test(Pendaftaran::class)
            ->fillForm(['telp' => '081234567890', 'dosenPA' => 'Dr. Dosen Dua'])
            ->call('simpan');
        $this->assertSame(1, $baru());
        $this->assertSame('UPP', $kegiatan());

        // Ubah data pendaftaran (data lama dari aplikasi sebelumnya)
        $lama();
        Livewire::test(Pendaftaran::class)
            ->fillForm(['telp' => '081299998888', 'dosenPA' => 'Dr. Dosen Satu'])
            ->call('simpan');
        $this->assertSame(1, $baru());
        $this->assertSame('UPP', $kegiatan());

        // Simpan berkas
        $lama();
        Livewire::test(Berkas::class)->fillForm(['filetranskrip' => $this->link()])->call('simpan');
        $this->assertSame(1, $baru());
        $this->assertSame('UPP', $kegiatan());

        // Kirim permintaan validasi berkas
        $lama();
        $semua = array_fill_keys(array_keys(config('upp.berkas')), $this->link());
        Livewire::test(Berkas::class)->fillForm($semua)->call('kirim');
        $this->assertSame(1, $baru());
        $this->assertSame('UPP', $kegiatan());

        // Judul dan proposal
        $lama(['status_verifikasi' => '1']);
        Livewire::test(Judul::class)
            ->fillForm(['judul' => 'Pengaruh X terhadap Y', 'fileproposal' => $this->link()])
            ->call('simpan');
        $this->assertSame(1, $baru());
        $this->assertSame('UPP', $kegiatan());
    }

    public function test_link_drive_dan_kirim_validasi(): void
    {
        $this->actingAs($this->user());
        $this->upp();

        // kirim saat belum lengkap: link tersimpan, status tetap kosong
        Livewire::test(Berkas::class)
            ->fillForm(['filetranskrip' => $this->link()])
            ->call('kirim')
            ->assertHasNoFormErrors();

        $upp = Upp::first();
        $this->assertSame($this->baku(), $upp->filetranskrip);
        $this->assertNull($upp->status_verifikasi);

        $semua = array_fill_keys(array_keys(config('upp.berkas')), $this->link());

        Livewire::test(Berkas::class)->fillForm($semua)->call('kirim')->assertRedirect(Dashboard::getUrl());

        $upp = Upp::first();
        $this->assertSame('0', $upp->status_verifikasi);
        foreach (array_keys(config('upp.berkas')) as $kolom) {
            $this->assertSame($this->baku(), $upp->{$kolom});
        }
    }

    public function test_format_link_open_id_dinormalisasi(): void
    {
        $this->assertSame($this->baku(), DriveLink::normalisasi('https://drive.google.com/open?id=AbCdEfGhIjKlMnOpQrStUvWxYz012345'));
        $this->assertSame($this->baku(), DriveLink::normalisasi('https://docs.google.com/document/d/AbCdEfGhIjKlMnOpQrStUvWxYz012345/edit'));
        $this->assertNull(DriveLink::normalisasi('https://evil.com/file/d/AbCdEfGhIjKlMnOpQrStUvWxYz012345/view'));
        $this->assertLessThanOrEqual(100, strlen($this->baku()));
    }

    public function test_link_bukan_drive_privat_atau_hilang_ditolak(): void
    {
        $this->actingAs($this->user());
        $this->upp();

        Livewire::test(Berkas::class)
            ->fillForm([
                'filefoto' => 'https://dropbox.com/s/abc/foto.pdf',
                'filekrs' => $this->link('privatAbCdEfGhIjKlMnOpQrStUv'),
                'filebaksos' => $this->link('hilangAbCdEfGhIjKlMnOpQrStUv'),
            ])
            ->call('simpan')
            ->assertHasFormErrors(['filefoto', 'filekrs', 'filebaksos']);

        $this->assertNull(Upp::first()->filekrs);
    }

    public function test_berkas_tetap_bisa_diubah_saat_ditinjau_dan_disetujui(): void
    {
        $this->actingAs($this->user());
        $this->upp(['status_verifikasi' => '0']);

        // Sedang ditinjau: link tersimpan, status tetap.
        Livewire::test(Berkas::class)
            ->assertFormFieldIsEnabled('filetranskrip')
            ->assertSee('Berkas sudah dikirim untuk verifikasi')
            ->assertDontSee('Kirim Permintaan Validasi Berkas')
            ->fillForm(['filetranskrip' => $this->link()])
            ->call('simpan')
            ->assertHasNoFormErrors();

        $this->assertSame('0', Upp::first()->status_verifikasi);
        $this->assertSame($this->baku(), Upp::first()->filetranskrip);

        // Sudah disetujui: tetap bisa diubah, dan kirim tidak mengembalikan status ke 0.
        Upp::first()->forceFill(['status_verifikasi' => '2', 'judul' => 'Judul', 'filetranskrip' => null])->save();
        $semua = array_fill_keys(array_keys(config('upp.berkas')), $this->link());

        Livewire::test(Berkas::class)->fillForm($semua)->call('simpan')->assertHasNoFormErrors();
        Livewire::test(Berkas::class)->call('kirim');

        $this->assertSame('2', Upp::first()->status_verifikasi);
        $this->assertSame($this->baku(), Upp::first()->filetranskrip);
        $this->get('/')->assertSee('Update berkas');
    }

    public function test_data_lama_file_lokal_tetap_dan_bisa_diganti_link(): void
    {
        $this->actingAs($this->user());
        $kolom = array_fill_keys(array_keys(config('upp.berkas')), '2232121016.pdf');
        $this->upp($kolom + ['status_verifikasi' => '9', 'ket_kor' => 'KRS buram']);
        foreach (config('upp.berkas') as $info) {
            Storage::disk('upp')->put($info['folder'].'/2232121016.pdf', 'lama');
        }

        $this->get('/')->assertSee('KRS buram')->assertSee(route('berkas.show', 'filekrs'));

        Livewire::test(Berkas::class)->fillForm(['filekrs' => $this->link()])->call('kirim');

        $upp = Upp::first();
        $this->assertSame('0', $upp->status_verifikasi);
        $this->assertSame($this->baku(), $upp->filekrs);
        $this->assertSame('2232121016.pdf', $upp->filetranskrip);
    }

    public function test_isi_judul_setelah_berkas_disetujui(): void
    {
        $this->actingAs($this->user());
        $this->upp(['status_verifikasi' => '1']);

        Livewire::test(Judul::class)
            ->fillForm(['judul' => 'Pengaruh X terhadap Y', 'fileproposal' => $this->link()])
            ->call('simpan')
            ->assertHasNoFormErrors()
            ->assertRedirect(Dashboard::getUrl());

        $upp = Upp::first();
        $this->assertSame('1', $upp->status_verifikasi);
        $this->assertSame('Pengaruh X terhadap Y', $upp->judul);
        $this->assertSame($this->baku(), $upp->fileproposal);
        $this->assertSame(Upp::MENUNGGU_JUDUL, $upp->tahap());
    }

    public function test_link_proposal_privat_ditolak(): void
    {
        $this->actingAs($this->user());
        $this->upp(['status_verifikasi' => '1']);

        Livewire::test(Judul::class)
            ->fillForm(['judul' => 'X', 'fileproposal' => $this->link('privatAbCdEfGhIjKlMnOpQrStUv')])
            ->call('simpan')
            ->assertHasFormErrors(['fileproposal']);

        $this->assertNull(Upp::first()->judul);
    }

    public function test_judul_ditolak_kirim_ulang_status_1(): void
    {
        $this->actingAs($this->user());
        $this->upp(['status_verifikasi' => '8', 'judul' => 'Lama', 'ket_kejur' => 'Terlalu luas']);

        Livewire::test(Judul::class)
            ->assertSee('Terlalu luas')
            ->fillForm(['judul' => 'Baru', 'fileproposal' => $this->link()])
            ->call('simpan');

        $this->assertSame('1', Upp::first()->status_verifikasi);
        $this->assertSame('Baru', Upp::first()->judul);
    }

    public function test_dashboard_menautkan_link_drive(): void
    {
        $this->actingAs($this->user());
        $this->upp(['filefoto' => $this->baku(), 'status_verifikasi' => '0']);

        $this->get('/')->assertOk()->assertSee($this->baku());
    }

    public function test_halaman_judul_tertutup_saat_belum_disetujui(): void
    {
        $this->actingAs($this->user());
        $this->upp(['status_verifikasi' => '0']);

        Livewire::test(Judul::class)->assertRedirect(Dashboard::getUrl());
    }

    public function test_cetak_formulir_hanya_status_2_atau_3(): void
    {
        $this->actingAs($this->user());
        $upp = $this->upp(['status_verifikasi' => '1', 'judul' => 'Judul']);

        $this->get('/cetak-formulir')->assertForbidden();

        $upp->update(['status_verifikasi' => '2']);
        $res = $this->get('/cetak-formulir')->assertOk();
        $this->assertSame('application/pdf', $res->headers->get('content-type'));

        $upp->update(['status_verifikasi' => '3']);
        $this->get('/cetak-formulir')->assertOk();
    }

    public function test_dashboard_tiap_status(): void
    {
        $this->actingAs($this->user());
        $upp = $this->upp();

        $cases = [
            [null, null, 'Upload berkas persyaratan'],
            ['0', null, 'Berkas sedang diverifikasi'],
            ['1', null, 'Berkas telah disetujui'],
            ['1', 'Judul', 'Usulan proposal sedang diverifikasi'],
            ['8', 'Judul', 'Judul belum disetujui'],
            ['2', 'Judul', 'Judul UPP telah disetujui'],
        ];

        foreach ($cases as [$status, $judul, $teks]) {
            $upp->update(['status_verifikasi' => $status, 'judul' => $judul]);
            $this->get('/')->assertOk()->assertSee($teks);
        }
    }

    public function test_berkas_hanya_bisa_dilihat_pemiliknya(): void
    {
        $this->upp(['filekrs' => '2232121016.pdf']);
        Storage::disk('upp')->put('file_krs/2232121016.pdf', '%PDF');

        $this->actingAs($this->user())->get('/berkas/filekrs')->assertOk();
        $this->get('/berkas/tidakada')->assertNotFound();

        $lain = $this->user('2233121099');
        $this->actingAs($lain)->get('/berkas/filekrs')->assertNotFound();
    }

    public function test_kebijakan_privasi_publik_dan_tertaut_di_login(): void
    {
        config(['upp.kontak_email' => null]);
        $this->get('/kebijakan-privasi')->assertOk()
            ->assertSee('Kebijakan Privasi (Privacy Policy)')
            ->assertDontSee('mailto:', false);

        config(['upp.kontak_email' => 'upp@contoh.ac.id']);
        $this->get('/kebijakan-privasi')->assertSee('mailto:upp@contoh.ac.id', false);

        $this->get('/login')->assertOk()->assertSee(route('kebijakan-privasi'), false);
    }

    public function test_ketentuan_layanan_publik_dan_tertaut_di_login(): void
    {
        $this->get('/ketentuan-layanan')->assertOk()
            ->assertSee('Ketentuan Layanan (Terms of Service)')
            ->assertSee(route('kebijakan-privasi'), false);

        $this->get('/login')->assertOk()->assertSee(route('ketentuan-layanan'), false);
    }

    public function test_tampil_file_untuk_link_yang_baru_dipilih(): void
    {
        $this->actingAs($this->user());
        $this->upp();

        $baru = 'https://drive.google.com/file/d/FileBaruDipilih0123456789/view';

        // Belum ada file: tombol tidak tampil. Setelah link dipilih (belum disimpan): tombol membuka link itu.
        Livewire::test(Berkas::class)
            ->assertDontSee($baru, false)
            ->set('data.filetranskrip', $baru)
            ->assertSee('Tampil file')
            ->assertSee($baru, false);
    }

    public function test_tanpa_kredensial_picker_kolom_diisi_manual(): void
    {
        config(['services.google.client_id' => 'cid', 'services.google.picker_api_key' => null]);
        $this->actingAs($this->user());
        $this->upp();

        $this->get('/berkas')->assertOk()->assertDontSee('window.uppDrive', false);
        Livewire::test(Berkas::class)->assertFormFieldIsEnabled('filetranskrip');
    }

    public function test_google_picker_aktif_di_berkas_dan_judul(): void
    {
        config(['services.google.client_id' => 'cid.apps.googleusercontent.com', 'services.google.picker_api_key' => 'kunci', 'services.google.app_id' => '123']);
        $user = $this->user();
        $this->actingAs($user);
        $this->upp();

        $this->get('/berkas')->assertOk()
            ->assertSee('window.uppDrive', false)
            ->assertSee('drive.file', false)
            ->assertSee("x-on:click=\"window.uppDrive.pilih(\$wire, 'data.filetranskrip')\"", false)
            ->assertSee('Upload dari HP')
            ->assertSee("window.uppDrive.upload(\$wire, 'data.filetranskrip')", false)
            ->assertSee('upload/drive/v3/files', false);

        // kolom read-only tetap tersimpan (link diisi dari Picker)
        $semua = array_fill_keys(array_keys(config('upp.berkas')), $this->link());
        Livewire::test(Berkas::class)->fillForm($semua)->call('kirim')->assertRedirect(Dashboard::getUrl());
        $this->assertSame($this->baku(), Upp::first()->filefoto);

        Upp::first()->forceFill(['status_verifikasi' => '1'])->save();
        $this->get('/judul')->assertOk()->assertSee('data.fileproposal', false);
        Livewire::test(Judul::class)
            ->fillForm(['judul' => 'Judul', 'fileproposal' => $this->link()])
            ->call('simpan')
            ->assertHasNoFormErrors();
        $this->assertSame($this->baku(), Upp::first()->fileproposal);
    }
}
