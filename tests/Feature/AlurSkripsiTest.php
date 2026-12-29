<?php

namespace Tests\Feature;

use App\Filament\Pages\Berkas;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\InputNpm;
use App\Filament\Pages\Pendaftaran;
use App\Filament\Pages\PendaftaranSkripsi;
use App\Filament\Pages\UjianSkripsi;
use App\Models\Skripsi;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class AlurSkripsiTest extends TestCase
{
    private const NPM = '2232121016';

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatTabelLama();
        Http::fake(fn () => Http::response('ok', 200));
        Filament::setCurrentPanel(Filament::getPanel('mahasiswa'));
    }

    private function user(?string $npm = self::NPM): User
    {
        return User::create(['name' => 'Mhs', 'email' => uniqid().'@gmail.com', 'password' => 'x', 'NPM' => $npm]);
    }

    private function proposal(): void
    {
        DB::table('tbproposal')->insert([
            'idMhs' => '777', 'NPM' => self::NPM, 'namaMhs' => 'I Made A*gus', 'judul' => 'Pengaruh *X* terhadap Y',
            'idPendamping1' => '11', 'namaPendamping1' => 'Dr. Ketua', 'nipPendamping1' => 'NIP-K',
            'idPendamping2' => '12', 'namaPendamping2' => 'Dr. Sekretaris', 'nipPendamping2' => 'NIP-S',
            'idPendamping3' => '13', 'namaPendamping3' => 'Dr. Anggota',
        ]);
    }

    private function skripsi(array $attr = []): Skripsi
    {
        return tap((new Skripsi)->forceFill(array_merge([
            'idMhs' => '777', 'NPM' => self::NPM, 'namaMhs' => 'I Made A*gus', 'judul' => 'Judul',
            'fileTurnitin' => '',
        ], $attr)))->save();
    }

    private function link(string $id = 'AbCdEfGhIjKlMnOpQrStUvWxYz012345'): string
    {
        return 'https://drive.google.com/file/d/'.$id.'/view';
    }

    public function test_npm_belum_ada_di_tbproposal_masuk_alur_upp(): void
    {
        $this->actingAs($this->user());

        Livewire::test(Dashboard::class)->assertRedirect(Pendaftaran::getUrl());
        $this->get(PendaftaranSkripsi::getUrl())->assertForbidden();
        $this->get(UjianSkripsi::getUrl())->assertForbidden();
    }

    public function test_npm_ada_di_tbproposal_masuk_alur_skripsi(): void
    {
        $this->proposal();
        $this->actingAs($this->user());

        Livewire::test(Dashboard::class)->assertRedirect(UjianSkripsi::getUrl());
        Livewire::test(UjianSkripsi::class)->assertRedirect(PendaftaranSkripsi::getUrl());

        // Menu UPP tertutup.
        $this->get(Pendaftaran::getUrl())->assertForbidden();
        $this->get(Berkas::getUrl())->assertForbidden();
    }

    public function test_setelah_input_npm_diarahkan_sesuai_tbproposal(): void
    {
        $this->proposal();
        $this->actingAs($this->user(null));

        Livewire::test(InputNpm::class)
            ->fillForm(['npm' => self::NPM])
            ->call('simpan')
            ->assertRedirect(Dashboard::getUrl());

        // Dashboard meneruskan ke alur Skripsi.
        $this->get(Dashboard::getUrl())->assertRedirect(UjianSkripsi::getUrl());
    }

    public function test_form_pendaftaran_terisi_dari_proposal_dan_tersimpan_ke_tbskripsi(): void
    {
        $this->proposal();
        $this->actingAs($this->user());

        Livewire::test(PendaftaranSkripsi::class)
            ->assertFormSet(['nama' => "I Made A'gus", 'judul' => "Pengaruh 'X' terhadap Y"])
            ->fillForm(['dosenPA' => 'Dr. Dosen Dua', 'telp' => '08123456789', 'judul' => "Analisis 'Z'"])
            ->call('simpan')
            ->assertHasNoFormErrors()
            ->assertRedirect(UjianSkripsi::getUrl());

        $s = Skripsi::first();
        $this->assertSame('777', $s->idMhs);
        // Disimpan apa adanya, seperti daftarproses.php.
        $this->assertSame("I Made A'gus", $s->namaMhs);
        $this->assertSame("Analisis 'Z'", $s->judul);
        $this->assertSame('1', $s->isAktif);
        $this->assertSame(1, (int) $s->ismhs);
        $this->assertSame(now()->toDateString(), substr((string) $s->tanggalProposal, 0, 10));
        $this->assertSame('Dr. Dosen Dua', $s->dosenPA);
        $this->assertSame('08123456789', $s->telp);
        $this->assertSame('Dr. Ketua', $s->namaPendamping1);
        $this->assertSame('NIP-K', $s->nipPendamping1);
        $this->assertSame('NIP-S', $s->nipPendamping2);
        $this->assertSame('Dr. Anggota', $s->namaPendamping3);

        // Sudah terdaftar: formulir tidak bisa diisi ulang.
        Livewire::test(PendaftaranSkripsi::class)->assertRedirect(UjianSkripsi::getUrl());
        $this->assertSame(1, Skripsi::count());
    }

    public function test_simpan_pendaftaran_dan_berkas_skripsi_menandai_is_newapp_dan_kegiatan_skripsi(): void
    {
        $this->proposal();
        $this->actingAs($this->user());
        $baru = fn () => (int) DB::table('tbskripsi')->where('NPM', self::NPM)->value('is_newapp');
        $kegiatan = fn () => DB::table('users')->where('NPM', self::NPM)->value('kegiatan');

        // Formulir pendaftaran ujian skripsi
        Livewire::test(PendaftaranSkripsi::class)
            ->fillForm(['dosenPA' => 'Dr. Dosen Dua', 'telp' => '08123456789'])
            ->call('simpan');
        $this->assertSame(1, $baru());
        $this->assertSame('Skripsi', $kegiatan());

        // Simpan berkas pada data lama dari aplikasi sebelumnya
        DB::table('tbskripsi')->where('NPM', self::NPM)->update(['is_newapp' => 0]);
        DB::table('users')->where('NPM', self::NPM)->update(['kegiatan' => 'UPP']);
        Livewire::test(UjianSkripsi::class)->fillForm(['fileSkripsi' => $this->link()])->call('simpan');
        $this->assertSame(1, $baru());
        $this->assertSame('Skripsi', $kegiatan());
    }

    public function test_sertifikat_kewirausahaan_hanya_manajemen_2023(): void
    {
        $this->assertArrayHasKey('fileKewirausahaan', Skripsi::persyaratan('2332121530'));
        $this->assertArrayHasKey('fileKewirausahaan', Skripsi::persyaratan('202332121530'));
        $this->assertArrayNotHasKey('fileKewirausahaan', Skripsi::persyaratan('2232121530'), 'Angkatan 2022.');
        $this->assertArrayNotHasKey('fileKewirausahaan', Skripsi::persyaratan('2333121530'), 'Prodi Akuntansi.');

        // Mahasiswa lain: kolom tidak tampil.
        $this->proposal();
        $this->skripsi();
        $this->actingAs($this->user());
        Livewire::test(UjianSkripsi::class)->assertDontSee('Sertifikat Kewirausahaan');

        // Manajemen 2023: tampil, wajib, dan tersimpan.
        $npm = '2332121530';
        DB::table('tbproposal')->insert(['idMhs' => '778', 'NPM' => $npm, 'namaMhs' => 'Mhs 2023', 'judul' => 'Judul']);
        $lain = collect(Skripsi::persyaratan($npm))->except('fileKewirausahaan')->map(fn () => $this->link())->all();
        $this->skripsi(['idMhs' => '778', 'NPM' => $npm] + $lain);
        $this->assertFalse(Skripsi::milik($npm)->berkasLengkap());

        $this->actingAs($this->user($npm));
        Livewire::test(UjianSkripsi::class)
            ->assertSee('Sertifikat Kewirausahaan')
            ->fillForm(['fileKewirausahaan' => $this->link()])
            ->call('simpan')
            ->assertHasNoFormErrors();

        $this->assertSame($this->link(), Skripsi::milik($npm)->fileKewirausahaan);
        $this->assertTrue(Skripsi::milik($npm)->berkasLengkap());
    }

    public function test_lampirkan_berkas_skripsi(): void
    {
        $this->proposal();
        $this->skripsi(['fileSpp' => 'spp-lama.pdf']);
        $this->actingAs($this->user());

        $wajib = collect(Skripsi::persyaratan(self::NPM))->filter(fn ($i) => $i['wajib'])->keys();
        $isi = $wajib->mapWithKeys(fn ($k) => [$k => $this->link()])->except('fileSpp')->all();

        Livewire::test(UjianSkripsi::class)
            ->assertSee('Lampirkan berkas persyaratan')
            ->fillForm($isi)
            ->call('simpan')
            ->assertHasNoFormErrors()
            ->assertSee('Anda telah mendaftar Ujian Skripsi');

        $s = Skripsi::first();
        $this->assertSame($this->link(), $s->fileSkripsi);
        $this->assertSame($this->link(), $s->fileTurnitin);
        $this->assertSame('spp-lama.pdf', $s->fileSpp, 'File lama tidak hilang saat kolom dikosongkan.');
        $this->assertNull($s->fileSkk);
    }

    public function test_berkas_skripsi_pakai_google_picker_seperti_upp(): void
    {
        config(['services.google.client_id' => 'cid.apps.googleusercontent.com', 'services.google.picker_api_key' => 'kunci', 'services.google.app_id' => '123']);
        $this->proposal();
        $this->skripsi();
        $this->actingAs($this->user());

        $res = $this->get(UjianSkripsi::getUrl())->assertOk()
            ->assertSee('window.uppDrive', false)
            ->assertSee('drive.file', false);

        foreach (array_keys(Skripsi::persyaratan(self::NPM)) as $kolom) {
            $res->assertSee("x-on:click=\"window.uppDrive.pilih(\$wire, 'data.{$kolom}')\"", false);
        }

        // Link dari Picker disimpan dalam bentuk baku.
        Livewire::test(UjianSkripsi::class)
            ->fillForm(['fileSkripsi' => 'https://drive.google.com/file/d/AbCdEfGhIjKlMnOpQrStUvWxYz012345/view?usp=sharing'])
            ->call('simpan')
            ->assertHasNoFormErrors();
        $this->assertSame($this->link(), Skripsi::first()->fileSkripsi);
    }

    public function test_cetak_formulir_skripsi_setelah_berkas_lengkap(): void
    {
        $this->proposal();
        $s = $this->skripsi(['waktu' => '09.00 WITA', 'tanggalProposal' => '2026-12-09']);
        $this->actingAs($this->user());

        $this->get(route('cetak.formulir.skripsi'))->assertForbidden();
        Livewire::test(UjianSkripsi::class)->assertActionHidden('cetak');

        foreach (collect(Skripsi::persyaratan(self::NPM))->filter(fn ($i) => $i['wajib'])->keys() as $k) {
            $s->{$k} = $this->link();
        }
        $s->save();

        Livewire::test(UjianSkripsi::class)->assertActionVisible('cetak');
        $res = $this->get(route('cetak.formulir.skripsi'))->assertOk();
        $this->assertSame('application/pdf', $res->headers->get('Content-Type'));
    }

    public function test_jadwal_dan_tim_penguji_tampil(): void
    {
        $this->proposal();
        $this->skripsi([
            'tanggalProposal' => '2026-12-09', 'waktu' => '09.00 WITA', 'tempat' => 'Ruang Sidang FEB',
            'namaPendamping1' => 'Dr. Ketua', 'namaPendamping4' => 'Dr. Anggota Empat',
        ]);
        $this->actingAs($this->user());

        Livewire::test(UjianSkripsi::class)
            ->assertSee('Rabu/ 09 Desember 2026')
            ->assertSee('09.00 WITA')
            ->assertSee('Ruang Sidang FEB')
            ->assertSee('Dr. Anggota Empat');
    }

    public function test_file_lama_ditautkan_ke_folder_aplikasi_lama(): void
    {
        config(['upp.skripsi_file_url' => 'https://skripsi.contoh.ac.id/fileupload/']);
        $s = $this->skripsi(['fileKrs' => 'krs 1.pdf', 'fileSkripsi' => $this->link()]);

        $this->assertSame('https://skripsi.contoh.ac.id/fileupload/krs%201.pdf', $s->urlBerkas('fileKrs'));
        $this->assertSame($this->link(), $s->urlBerkas('fileSkripsi'));

        config(['upp.skripsi_file_url' => null]);
        $this->assertNull($s->urlBerkas('fileKrs'));
    }
}
