<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    /**
     * Tiruan struktur tabel lama, hanya untuk tes (SQLite in-memory).
     * Aplikasi sendiri tidak punya migrasi.
     */
    protected function buatTabelLama(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('google_id')->nullable();
            $t->string('avatar')->nullable();
            $t->string('name');
            $t->string('email');
            $t->string('NPM', 12)->nullable();
            $t->string('kegiatan', 20)->nullable();
            $t->timestamp('email_verified_at')->nullable();
            $t->string('password');
            $t->string('remember_token', 100)->nullable();
            $t->timestamps();
        });

        Schema::create('tbmahasiswa', function (Blueprint $t) {
            $t->increments('id');
            $t->string('NPM', 12);
            $t->string('Nama', 100);
            $t->string('Jurusan', 20)->nullable();
            $t->string('Email', 50)->nullable();
        });

        Schema::create('tbdosen', function (Blueprint $t) {
            $t->increments('Id');
            $t->string('Nama', 100);
            $t->string('NIP', 100)->nullable();
            $t->string('telp', 50)->nullable();
        });

        Schema::create('tbpejabat', function (Blueprint $t) {
            $t->increments('id');
            $t->integer('idDosen')->nullable();
            $t->string('nama', 100)->nullable();
            $t->string('NIP', 100)->nullable();
        });

        Schema::create('tbupp', function (Blueprint $t) {
            $t->increments('id');
            $t->string('npm', 50);
            foreach (['filebimtek', 'filebaksos', 'filepengabdian', 'filetranskrip', 'filekrs', 'filefoto', 'fileproposal'] as $c) {
                $t->string($c, 100)->nullable();
            }
            $t->char('status_verifikasi', 1)->nullable();
            $t->text('judul')->nullable();
            $t->text('ket_kor')->nullable();
            $t->text('ket_kejur')->nullable();
            $t->date('tgl_daftar')->nullable();
            $t->string('telp', 100)->nullable();
            $t->string('dosenPA', 100)->nullable();
            $t->string('id_op_berkas', 10)->nullable();
            $t->date('tgl_berkas')->nullable();
            $t->string('id_op_judul', 10)->nullable();
            $t->date('tgl_judul')->nullable();
            $t->string('tgl_kartu_bimbingan', 10)->nullable();
            $t->tinyInteger('is_newapp')->default(0);
        });

        Schema::create('tbproposal', function (Blueprint $t) {
            $t->increments('id');
            $t->string('idMhs', 10)->nullable();
            $t->string('NPM', 50)->nullable();
            $t->string('namaMhs', 100)->nullable();
            $t->text('judul')->nullable();
            foreach ([1, 2, 3] as $i) {
                $t->string('idPendamping'.$i, 10)->nullable();
                $t->string('namaPendamping'.$i, 100)->nullable();
                $t->string('nipPendamping'.$i, 100)->nullable();
            }
        });

        Schema::create('tbskripsi', function (Blueprint $t) {
            $t->increments('id');
            $t->string('idMhs', 10);
            $t->string('NPM', 50)->nullable();
            $t->string('namaMhs', 100)->nullable();
            $t->text('judul')->nullable();
            foreach ([1, 2, 3, 4, 5] as $i) {
                $t->string('idPendamping'.$i, 10)->nullable();
                $t->string('namaPendamping'.$i, 100)->nullable();
            }
            $t->date('tanggalProposal')->nullable();
            $t->string('waktu', 50)->nullable();
            $t->char('isAktif', 1)->nullable();
            $t->string('tempat', 100)->nullable();
            $t->string('nipPendamping1', 100)->nullable();
            $t->string('nipPendamping2', 100)->nullable();
            foreach (['fileSpp', 'fileKrs', 'fileTranskrip', 'fileKartuBimbingan', 'fileSkk', 'fileBebasPerpus', 'fileSkripsi', 'fileKewirausahaan'] as $c) {
                $t->string($c, 100)->nullable();
            }
            $t->text('fileTurnitin');
            $t->string('dosenPA', 100)->nullable();
            $t->string('telp', 100)->nullable();
            $t->dateTime('tgldaftar')->useCurrent();
            $t->integer('ismhs')->default(0);
            $t->tinyInteger('is_newapp')->default(0);
        });

        DB::table('tbmahasiswa')->insert([
            ['NPM' => '2232121016', 'Nama' => 'I Made A*gus', 'Jurusan' => 'Manajemen'],
            ['NPM' => '2233121099', 'Nama' => 'Ni Luh Sari', 'Jurusan' => 'Akuntansi'],
        ]);
        DB::table('tbdosen')->insert([['Nama' => 'Dr. Dosen Satu'], ['Nama' => 'Dr. Dosen Dua']]);
        DB::table('tbpejabat')->insert(['id' => 6, 'nama' => 'Dr. Kaprodi Manajemen', 'NIP' => '19700101']);
    }
}
