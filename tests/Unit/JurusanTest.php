<?php

namespace Tests\Unit;

use App\Support\Jurusan;
use Tests\TestCase;

class JurusanTest extends TestCase
{
    public function test_kode_jurusan_diambil_dari_belakang_npm(): void
    {
        $this->assertSame('32', Jurusan::kode('2332121530'));
        $this->assertSame('33', Jurusan::kode('2233121099'));
        $this->assertSame('32', Jurusan::kode('012332121530'), 'Awalan lebih panjang.');
        $this->assertSame('32', Jurusan::kode(' 2332121530 '));
        $this->assertSame('', Jurusan::kode('1234567'));
        $this->assertSame('', Jurusan::kode(null));
    }

    public function test_angkatan_diambil_dari_npm(): void
    {
        $this->assertSame('2023', Jurusan::angkatan('2332121530'));
        $this->assertSame('2023', Jurusan::angkatan('202332121530'));
        $this->assertSame('2022', Jurusan::angkatan('202231121530'));
        $this->assertSame('', Jurusan::angkatan('32121530'));
        $this->assertSame('', Jurusan::angkatan(null));
    }

    public function test_jurusan_akuntansi_perpajakan(): void
    {
        $this->assertSame('Akuntansi Perpajakan', Jurusan::nama('202234121530'));
        $this->assertSame(16, Jurusan::pejabatId('202234121530'));
    }
}
