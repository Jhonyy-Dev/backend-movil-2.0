<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Service\DocumentoService;
use App\Models\HistorialReferido;
use App\service\UserService;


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
            'imagen_url' => 'nullable',

        ],  [
            'email.unique' => 'El correo ya está en uso.',
        ]);

        $imagenUrl = $usuario->imagen_url;

        if ($request->hasFile('imagen_url')) {
            if ($imagenUrl) {
                DocumentoService::eliminarDocumento('usuarios',$imagenUrl);
            }

            $imagen = $request->file('imagen_url');
            $imagenUrl = $this->guardarImagenUsuario($imagen);
            $usuario->imagen_url = 'usuarios/' . $imagenUrl;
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

    private function guardarImagenUsuario($imagen)
    {
        $nombreArchivo = time() . '-' . $imagen->getClientOriginalName();
        $imagen->storeAs('usuarios', $nombreArchivo, 'public');
        return $nombreArchivo;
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
        ], [
            'email.unique' => 'El correo ya está en uso.',
        ]);

        $usuarioReferente = null;

        if ($request->codigo_referido) {
            $usuarioReferente = User::where('codigo_referido', $request->codigo_referido)->first();

            if (!$usuarioReferente) {
                return response()->json(['message' => 'Código de referido inválido'], 400);
            }

            $usuarioReferente->increment('numero_referido');
        }

        $codigo_referidoNuevo = UserService::generarCodigoUnico();

        $nuevoUsuario = User::create([
            'name' => $request->nombre,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'codigo_referido' => $codigo_referidoNuevo,
            'numero_referido' => 0,
            'rol' => 'cliente',
        ]);

        if ($usuarioReferente) {
            HistorialReferido::create([
                'usuario_id_verificado' => $usuarioReferente->id,
                'codigo' => $request->codigo_referido,
                'usuario_id_referido' => $nuevoUsuario->id,
            ]);
        }

        return response()->json(['message' => 'Usuario registrado exitosamente', 'usuario' => $nuevoUsuario], 201);
    }


}
