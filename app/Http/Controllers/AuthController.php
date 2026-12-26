<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'tipo' => 'nullable'
        ]);

        $user = user::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'mensaje' => 'Credenciales incorrectas'
            ], 401);
        }

        if ($user->imagen_url) {
            $user['imagen_ruta'] = asset('storage/' . $user->imagen_url);
        } else {
            $user['imagen_ruta'] = null;
        }

        if ($request->tipo === 'medical' && ! $user->medical) {
            return response()->json([
                'mensaje' => 'No estás autorizado para acceder al sistema médico.',
            ], 403);
        }
        if ($request->tipo === 'migracion' && ! $user->migracion) {
            return response()->json([
                'mensaje' => 'No estás autorizado para acceder al sistema de migración.',
            ], 403);
        }


        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'mensaje' => 'Inicio de sesion exitoso',
            'user' => $user,
            'token' => $token
        ], 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            // Este teléfono deja de recibir las notificaciones de la cuenta; los demás siguen igual.
            if ($request->filled('fcm_token') && $request->input('fcm_token') === $user->fcm_token) {
                $user->forceFill(['fcm_token' => null])->save();
            }
            $user->currentAccessToken()->delete();
            return response()->json(['mensaje' => 'Sesion cerrada con exito'], 200);
        }

        return response()->json(['mensaje' => 'No se pudo cerrar la sesion'], 401);
    }

   

}
