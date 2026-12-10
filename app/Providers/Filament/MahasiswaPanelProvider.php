<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Http\Middleware\PastikanNpmTerdaftar;
use App\Support\Browser;
use App\Support\GooglePicker;
use App\Support\Logo;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Enums\ThemeMode;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class MahasiswaPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('mahasiswa')
            ->path('')
            ->login(Login::class)
            ->brandName('UPP FEB Warmadewa')
            ->brandLogo(fn () => Logo::url())
            // Logo lebih besar di halaman login.
            ->brandLogoHeight(fn () => request()->routeIs('filament.mahasiswa.auth.login') ? '7rem' : '2.75rem')
            ->favicon(Logo::url())
            ->defaultThemeMode(ThemeMode::Light)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->font('Inter')
            ->topNavigation()
            ->spa()
            // Route di luar Filament harus dibuka dengan navigasi biasa.
            // wire:navigate memuat lewat XHR, sehingga redirect ke Google diblokir CORS.
            ->spaUrlExceptions([
                '*/auth/google/*',
                '*/cetak-formulir*',
                '*/berkas/*',
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn () => Browser::chrome(request()->userAgent())
                    ? ''
                    : view('filament.peringatan-browser'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => auth()->check() && GooglePicker::aktif()
                    ? view('filament.google-picker')
                    : '',
            )
            ->authMiddleware([
                Authenticate::class,
                PastikanNpmTerdaftar::class,
            ]);
    }
}
