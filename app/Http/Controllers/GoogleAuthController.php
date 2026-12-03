<?php

namespace App\Http\Controllers;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return $this->gagal('Login dengan Google gagal. Silakan coba lagi.');
        }

        if (blank($google->getEmail())) {
            return $this->gagal('Akun Google tidak memiliki alamat email.');
        }

        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $google->getEmail())->first()
            ?? new User(['password' => Str::random(40)]);

        $user->fill([
            'google_id' => $google->getId(),
            'email' => $google->getEmail(),
            'name' => $google->getName() ?: $google->getEmail(),
            'avatar' => $google->getAvatar(),
        ])->save();

        Auth::login($user, remember: true);
        session()->regenerate();

        return redirect()->intended(Filament::getPanel('mahasiswa')->getUrl());
    }

    private function gagal(string $pesan): RedirectResponse
    {
        return redirect()->route('filament.mahasiswa.auth.login')->with('login_error', $pesan);
    }
}
