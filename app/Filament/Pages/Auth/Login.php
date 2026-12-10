<?php

namespace App\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

/**
 * Halaman login hanya berisi tombol "Login dengan Google".
 */
class Login extends BaseLogin
{
    public function getHeading(): string|Htmlable|null
    {
        return 'Aplikasi Pendaftaran UPP & Skripsi';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Fakultas Ekonomi dan Bisnis Universitas Warmadewa';
    }

    public function content(Schema $schema): Schema
    {
        $error = session('login_error');

        return $schema->components([
            Text::make($error ?? '')
                ->color('danger')
                ->visible(filled($error)),
            Callout::make('Perhatian')
                ->description('Pastikan Anda masuk dengan akun Google milik Anda sendiri. Email ini akan terikat dengan NPM Anda dan digunakan untuk seluruh aplikasi FEB Universitas Warmadewa.')
                ->warning(),
            Actions::make([
                Action::make('google')
                    ->label('Login dengan Google')
                    ->icon('heroicon-o-arrow-right-end-on-rectangle')
                    ->size('lg')
                    ->url(route('auth.google')),
            ])->alignment(Alignment::Center)->fullWidth(),
            // Tautan kebijakan privasi & ketentuan layanan wajib terlihat untuk verifikasi OAuth Google.
            Html::make(new HtmlString(
                '<div style="text-align:center;font-size:.875rem;color:#6b7280">'
                .'<a href="'.e(route('kebijakan-privasi')).'" style="text-decoration:underline">Kebijakan Privasi</a>'
                .' &middot; '
                .'<a href="'.e(route('ketentuan-layanan')).'" style="text-decoration:underline">Ketentuan Layanan</a>'
                .'</div>'
            )),
        ]);
    }

    public function authenticate(): null
    {
        return null;
    }
}
