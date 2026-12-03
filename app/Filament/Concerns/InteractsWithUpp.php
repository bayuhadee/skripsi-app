<?php

namespace App\Filament\Concerns;

use App\Models\Mahasiswa;
use App\Models\Upp;
use App\Models\User;

trait InteractsWithUpp
{
    protected function pengguna(): User
    {
        return auth()->user();
    }

    protected function upp(): ?Upp
    {
        return Upp::where('npm', $this->pengguna()->NPM)->first();
    }

    protected function mahasiswa(): ?Mahasiswa
    {
        return Mahasiswa::where('NPM', $this->pengguna()->NPM)->first();
    }
}
