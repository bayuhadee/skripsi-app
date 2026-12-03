<?php

namespace App\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Halaman login hanya berisi tombol "Login dengan Google".
 */
class Login extends BaseLogin
{
    public function getHeading(): string|Htmlable|null
    {
        return 'Pendaftaran UPP';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Usulan Proposal Penelitian - Fakultas Ekonomi dan Bisnis Universitas Warmadewa';
    }

    public function content(Schema $schema): Schema
    {
        $error = session('login_error');

        return $schema->components([
            Text::make($error ?? '')
                ->color('danger')
                ->visible(filled($error)),
            Actions::make([
                Action::make('google')
                    ->label('Login dengan Google')
                    ->icon('heroicon-o-arrow-right-end-on-rectangle')
                    ->size('lg')
                    ->url(route('auth.google')),
            ])->alignment(Alignment::Center)->fullWidth(),
        ]);
    }

    public function authenticate(): null
    {
        return null;
    }
}
