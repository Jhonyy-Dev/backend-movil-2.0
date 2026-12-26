<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Service\DocumentoService;
use App\Models\HistorialReferido;
use App\Service\UserService;
use App\Service\CuentaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{
    public function user()
    {
        $user = Auth::user();

        $user = User::where('id', $user->id)->first();

        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }
        $user['nombre'] = $user->name;
        if ($user->imagen_url) {
            $user['imagen_ruta'] = asset('storage/' . $user->imagen_url);
        } else {
            $user['imagen_ruta'] = null;
        }


        return response()->json([$user]);
    }

    public function actualizarPerfil(Request $request){
        $user = Auth::user();

        $usuario = User::where('id', $user->id)->first();

        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable',
            'imagen_url' => $request->hasFile('imagen_url')
                ? 'mimes:jpg,jpeg,png,webp,gif,heic,heif|max:10240'
                : 'nullable',

        ],  [
            'email.unique' => 'El correo ya está en uso.',
        ]);

        $imagenUrl = $usuario->imagen_url;

        if ($request->hasFile('imagen_url')) {
            if ($imagenUrl) {
                DocumentoService::eliminarDocumento('usuarios',$imagenUrl);
            }

            $imagen = $request->file('imagen_url');
            // Nombre al azar y extensión según el contenido: nunca se usa el nombre que manda el usuario.
            $usuario->imagen_url = $imagen->store('usuarios', 'public');
        }

        $usuario->name = $request->nombre;
        $usuario->email = $request->email;
        $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        $usuario->telefono = $request->telefono;
        $usuario->direccion = $request->direccion;
        $usuario->save();

        if ($usuario->imagen_url) {
            $usuario['imagen_ruta'] = asset('storage/' . $usuario->imagen_url);
        } else {
            $usuario['imagen_ruta'] = null;
        }
        return response()->json(['message' => 'Usuario actualizado exitosamente', 'usuario' => $usuario]);
    }

    public function actualizarContraseña(Request $request)
    {
        $request->validate([
            'password' => 'required',
            'nueva_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        $user = User::where('id', $user->id)->first();

        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        if (!password_verify($request->password, $user->password)) {
            return response()->json(['error' => 'La contraseña actual es incorrecta'], 401);
        }

        $user->password = bcrypt($request->nueva_password);
        $user->save();

        return response()->json(['message' => 'Contraseña actualizada correctamente'], 200);
    }


   
    public function registrarUsuario(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'codigo_referido' => 'nullable|string|max:50',
            'tipo' => 'nullable|in:medical,migracion',
        ], [
            'email.unique' => 'El correo ya está en uso.',
        ]);

        $usuarioReferente = null;

        if ($request->codigo_referido) {
            $usuarioReferente = User::where('codigo_referido', $request->codigo_referido)->first();

            if (!$usuarioReferente) {
                return response()->json(['message' => 'Código de referido inválido'], 400);
            }
        }

        // Todo o nada: si algo falla, no se suma el referido ni queda la cuenta a medias.
        $nuevoUsuario = DB::transaction(function () use ($request, $usuarioReferente) {
            $nuevoUsuario = User::create([
                'name' => $request->nombre,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'codigo_referido' => UserService::generarCodigoUnico(),
                'numero_referido' => 0,
                'rol' => 'cliente',
                // El login exige este permiso según el sistema desde el que se registró.
                'medical' => $request->tipo === 'medical',
                'migracion' => $request->tipo === 'migracion',
            ]);

            if ($usuarioReferente) {
                $usuarioReferente->increment('numero_referido');

                HistorialReferido::create([
                    'usuario_id_verificado' => $usuarioReferente->id,
                    'codigo' => $request->codigo_referido,
                    'usuario_id_referido' => $nuevoUsuario->id,
                ]);
            }

            return $nuevoUsuario;
        });

        return response()->json(['message' => 'Usuario registrado exitosamente', 'usuario' => $nuevoUsuario], 201);
    }

    /**
     * Borra la cuenta del usuario que inició sesión, con todos sus datos y archivos.
     */
    public function eliminarCuenta(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = User::findOrFail(Auth::id());

        if ($user->rol === 'admin') {
            return response()->json(['mensaje' => 'La cuenta de administrador no se puede eliminar desde la app.'], 403);
        }

        if (! Hash::check($request->password, $user->password)) {
            return response()->json(['mensaje' => 'La contraseña es incorrecta.'], 422);
        }

        CuentaService::eliminar($user);

        return response()->json(['mensaje' => 'Tu cuenta y tus datos fueron eliminados.'], 200);
    }

    /** Página web /eliminar-cuenta: como no hay sesión, pide el correo además de la contraseña. */
    public function eliminarCuentaWeb(Request $request)
    {
        $validador = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
            'confirmar' => 'accepted',
        ], [
            'email.*' => 'Escribe el correo de tu cuenta.',
            'password.*' => 'Escribe tu contraseña.',
            'confirmar.*' => 'Marca esta casilla para continuar.',
        ]);

        if ($validador->fails()) {
            return redirect()->route('eliminar-cuenta')->withInput($request->only('email'))->withErrors($validador);
        }

        $user = User::where('email', $request->email)->first();

        $error = match (true) {
            ! $user || ! Hash::check($request->password, $user->password) => 'El correo o la contraseña no son correctos.',
            $user->rol === 'admin' => 'La cuenta de administrador no se puede eliminar desde aquí.',
            default => null,
        };

        if ($error) {
            return redirect()->route('eliminar-cuenta')->withInput($request->only('email'))->withErrors(['password' => $error]);
        }

        CuentaService::eliminar($user);

        return redirect()->route('eliminar-cuenta')->with('cuenta_eliminada', true);
    }


}
