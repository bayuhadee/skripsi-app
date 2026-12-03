<?php

namespace App\Http\Middleware;

use App\Filament\Pages\InputNpm;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Akun Google yang belum terikat NPM wajib mengisi NPM dulu.
 */
class PastikanNpmTerdaftar
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && blank($user->NPM) && ! $request->routeIs(InputNpm::getRouteName())) {
            return redirect(InputNpm::getUrl());
        }

        return $next($request);
    }
}
