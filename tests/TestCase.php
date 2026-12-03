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
        });

        DB::table('tbmahasiswa')->insert([
            ['NPM' => '2232121016', 'Nama' => 'I Made A*gus', 'Jurusan' => 'Manajemen'],
            ['NPM' => '2233121099', 'Nama' => 'Ni Luh Sari', 'Jurusan' => 'Akuntansi'],
        ]);
        DB::table('tbdosen')->insert([['Nama' => 'Dr. Dosen Satu'], ['Nama' => 'Dr. Dosen Dua']]);
        DB::table('tbpejabat')->insert(['id' => 6, 'nama' => 'Dr. Kaprodi Manajemen', 'NIP' => '19700101']);
    }
}
