<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\CodigoRecuperacionPassword;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\PasswordReset;
use App\Models\User;

class RestablecerClaveController extends Controller
{   
    public function restablecerClave(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Con el correo en modo "log" el código nunca le llegaría al usuario: mejor decirlo.
        if (config('mail.default') === 'log') {
            return response()->json(['message' => 'La recuperación por correo todavía no está disponible. Escríbenos por WhatsApp al +1 786 302 2840.'], 503);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'El email no está registrado.'], 404);
        }

        $codigo = random_int(100000, 999999);
        $token = Str::random(60);
        $expira = Carbon::now()->addMinutes(30);

        $reset = PasswordReset::create([
            'email' => $request->email,
            'codigo' => $codigo,
            'token' => $token,
            'expires_at' => $expira,
        ]);

        try {
            Mail::to($user->email)->send(new CodigoRecuperacionPassword($codigo, $token));
        } catch (\Throwable $e) {
            // Si el correo no sale, se borra el código y se responde con un mensaje propio.
            report($e);
            $reset->delete();

            return response()->json(['message' => 'No se pudo enviar el correo. Inténtalo más tarde o escríbenos por WhatsApp al +1 786 302 2840.'], 503);
        }

        return response()->json([
            'message' => 'Código enviado al correo.',
            'token' => $token
        ], 200);

    }


    public function validarCodigo(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'codigo' => 'required',
            'token' => 'required|string',
        ]);

        // Los intentos se cuentan por cuenta, no por el texto escrito.
        $intentos = 'codigo-clave:' . User::where('email', $request->email)->value('id');

        if (RateLimiter::tooManyAttempts($intentos, 5)) {
            return response()->json(['error' => 'Demasiados intentos. Espera unos minutos y vuelve a intentarlo.'], 429);
        }

        $reset = PasswordReset::where('email', $request->email)
            ->where('codigo', $request->codigo)
            ->where('token', $request->token)
            ->first();

        if (!$reset) {
            RateLimiter::hit($intentos, 1800);
            return response()->json(['error' => 'Código inválido.'], 400);
        }

        if (Carbon::now()->gt($reset->expires_at)) {
            return response()->json(['error' => 'El código ha expirado.'], 410);
        }

        RateLimiter::clear($intentos);
        Cache::put($this->claveValidada($request->token), true, $reset->expires_at ? Carbon::parse($reset->expires_at) : 1800);

        return response()->json(['message' => 'Código válido.'], 200);
    }
    
    
    public function cambiarClave(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|min:8|confirmed',
        ]);

        $reset = PasswordReset::where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$reset) {
            return response()->json(['error' => 'No se pudo validar tu solicitud. Por favor, vuelve a intentarlo.'], 400);
        }

        if (Carbon::now()->gt($reset->expires_at)) {
            return response()->json(['error' => 'Esta solicitud para cambiar la contraseña ha expirado.'], 410);
        }

        // El token solo no basta: antes hay que haber escrito el código que llega al correo.
        if (!Cache::get($this->claveValidada($request->token))) {
            return response()->json(['error' => 'Primero valida el código que enviamos a tu correo.'], 400);
        }

        $usuario = User::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'No se encontró una cuenta con este correo.'], 404);
        }

        $usuario->password = bcrypt($request->password);
        $usuario->save();

        PasswordReset::where('email', $request->email)->delete();
        Cache::forget($this->claveValidada($request->token));

        return response()->json(['message' => 'Tu contraseña se ha actualizado correctamente.'], 200);
    }

    private function claveValidada(string $token): string
    {
        return 'clave-validada:' . hash('sha256', $token);
    }

    public function validarCodigoReferido($codigo){
        $usuario = User::where('codigo_referido', $codigo)->first();

        if ($usuario) {
            return response()->json(['message' => 'Código de referido válido'], 200);
        } else {
            return response()->json(['message' => 'Código de referido inválido'], 400);
        }
    }

}
