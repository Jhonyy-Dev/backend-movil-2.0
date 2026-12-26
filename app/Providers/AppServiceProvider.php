<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */

    public function boot(): void
    {
        Model::unguard();

        RateLimiter::for('login', function (Request $request) {
            $email = $request->input('email');
            $aviso = fn () => response()->json(['mensaje' => 'Demasiados intentos. Espera un minuto y vuelve a intentarlo.'], 429);

            return [
                Limit::perMinute(10)->by('cuenta:' . Str::lower(is_string($email) ? $email : '') . '|' . $request->ip())->response($aviso),
                Limit::perMinute(60)->by('ip:' . $request->ip())->response($aviso),
            ];
        });

        RateLimiter::for('eliminar-cuenta', function (Request $request) {
            $email = $request->input('email');
            $aviso = fn () => redirect()->route('eliminar-cuenta')
                ->withErrors(['password' => 'Demasiados intentos. Espera un minuto y vuelve a intentarlo.']);

            return [
                Limit::perMinute(5)->by('cuenta:' . Str::lower(is_string($email) ? $email : '') . '|' . $request->ip())->response($aviso),
                Limit::perMinute(20)->by('ip:' . $request->ip())->response($aviso),
            ];
        });

        RateLimiter::for('registro', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));
    }
}
