<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\CodigoRecuperacionPassword;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Models\PasswordReset;
use App\Models\User;

class RestablecerClaveController extends Controller
{   
    public function restablecerClave(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'El email no está registrado.'], 404);
        }

        $codigo = rand(100000, 999999);
        $token = Str::random(60);
        $expira = Carbon::now()->addMinutes(30);

        PasswordReset::create([
            'email' => $request->email,
            'codigo' => $codigo,
            'token' => $token,
            'expires_at' => $expira,
        ]);


        Mail::to($user->email)->send(new CodigoRecuperacionPassword($codigo, $token));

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
            'token' => 'required',
        ]);

        $reset = PasswordReset::where('email', $request->email)
            ->where('codigo', $request->codigo)
            ->where('token', $request->token)
            ->first();

        if (!$reset) {
            return response()->json(['error' => 'Código inválido.'], 400);
        }

        if (Carbon::now()->gt($reset->expires_at)) {
            return response()->json(['error' => 'El código ha expirado.'], 410);
        }

        return response()->json(['message' => 'Código válido.'], 200);
    }
    
    
    public function cambiarClave(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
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

        $usuario = User::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'No se encontró una cuenta con este correo.'], 404);
        }

        $usuario->password = bcrypt($request->password);
        $usuario->save();

        PasswordReset::where('email', $request->email)->delete();

        return response()->json(['message' => 'Tu contraseña se ha actualizado correctamente.'], 200);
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
