<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Service\FirebaseService;
use Carbon\Carbon;

class NotificacionesController extends Controller
{
    protected $firebaseService;

    public function __construct(?FirebaseService $firebaseService = null)
    {
        $this->firebaseService = $firebaseService;
    }

    /**
     * Registrar token FCM del usuario
     */
    public function registrarToken(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'fcm_token' => 'required|string|min:10'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            // Siempre el usuario de la sesión: nadie puede registrar su teléfono en la cuenta de otro.
            $usuario = $request->user();

            // Un teléfono pertenece a una sola cuenta: la última que inició sesión en él.
            DB::table('users')
                ->where('fcm_token', $request->fcm_token)
                ->where('id', '!=', $usuario->id)
                ->update(['fcm_token' => null]);

            // Verificar si el token ya es el mismo
            if ($usuario->fcm_token === $request->fcm_token) {
                Log::info('Token FCM ya está actualizado', [
                    'user_id' => $usuario->id,
                    'token_preview' => substr($request->fcm_token, 0, 20) . '...'
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Token FCM ya está actualizado'
                ]);
            }

            // Actualizar token FCM del usuario
            $updated = DB::table('users')
                ->where('id', $usuario->id)
                ->update([
                    'fcm_token' => $request->fcm_token
                ]);

            if ($updated) {
                Log::info('Token FCM registrado', [
                    'user_id' => $usuario->id,
                    'token_preview' => substr($request->fcm_token, 0, 20) . '...'
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Token FCM registrado exitosamente'
                ]);
            } else {
                Log::warning('Token FCM no se pudo actualizar', [
                    'user_id' => $usuario->id,
                    'token_preview' => substr($request->fcm_token, 0, 20) . '...'
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Token FCM procesado (sin cambios necesarios)'
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error registrando token FCM', [
                'error' => $e->getMessage(),
                'user_id' => $request->user()?->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * Verificar y enviar notificaciones de cumpleaños
     */
    public function verificarCumpleanos()
    {
        try {
            $hoy = Carbon::now();
            $diaHoy = $hoy->day;
            $mesHoy = $hoy->month;

            // Buscar usuarios con cumpleaños hoy que tengan token FCM
            $usuariosCumpleanos = DB::table('users')
                ->whereRaw('DAY(fecha_nacimiento) = ?', [$diaHoy])
                ->whereRaw('MONTH(fecha_nacimiento) = ?', [$mesHoy])
                ->whereNotNull('fcm_token')
                ->where('fcm_token', '!=', '')
                ->get();

            $notificacionesEnviadas = 0;
            $errores = [];

            foreach ($usuariosCumpleanos as $usuario) {
                // Verificar si ya se envió notificación este año
                $yaNotificado = DB::table('notificaciones_programadas')
                    ->where('user_id', $usuario->id)
                    ->where('tipo', 'cumpleanos')
                    ->whereYear('created_at', $hoy->year)
                    ->exists();

                if (!$yaNotificado) {
                    $resultado = $this->firebaseService->enviarNotificacionCumpleanos($usuario);
                    
                    if ($resultado['success']) {
                        $notificacionesEnviadas++;
                        
                        // Registrar en log
                        DB::table('notificaciones_programadas')->insert([
                            'user_id' => $usuario->id,
                            'tipo' => 'cumpleanos',
                            'titulo' => "🎉 ¡Feliz Cumpleaños!",
                            'mensaje' => "¡Que pases un día súper hermoso con tu familia! 🎈✨",
                            'created_at' => now()
                        ]);
                    } else {
                        $errores[] = [
                            'user_id' => $usuario->id,
                            'error' => $resultado['message']
                        ];
                    }
                }
            }

            Log::info('Verificación de cumpleaños completada', [
                'usuarios_encontrados' => count($usuariosCumpleanos),
                'notificaciones_enviadas' => $notificacionesEnviadas,
                'errores' => count($errores)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Verificación de cumpleaños completada',
                'data' => [
                    'usuarios_encontrados' => count($usuariosCumpleanos),
                    'notificaciones_enviadas' => $notificacionesEnviadas,
                    'errores' => $errores
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error verificando cumpleaños', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error verificando cumpleaños'
            ], 500);
        }
    }

    /**
     * Enviar notificación manual (para panel admin)
     */
    public function enviarNotificacionManual(Request $request)
    {
        if ($request->user()?->rol !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado'
            ], 403);
        }

        try {
            $validator = Validator::make($request->all(), [
                'user_ids' => 'required|array',
                'user_ids.*' => 'integer|exists:users,id',
                'titulo' => 'required|string|max:255',
                'mensaje' => 'required|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            // Obtener tokens FCM de los usuarios
            $usuarios = DB::table('users')
                ->whereIn('id', $request->user_ids)
                ->whereNotNull('fcm_token')
                ->where('fcm_token', '!=', '')
                ->get();

            if ($usuarios->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron usuarios con tokens FCM válidos'
                ], 400);
            }

            $tokens = $usuarios->pluck('fcm_token')->toArray();
            
            $resultado = $this->firebaseService->enviarNotificacion(
                $tokens,
                $request->titulo,
                $request->mensaje,
                ['tipo' => 'manual']
            );

            // Registrar en log para cada usuario
            foreach ($usuarios as $usuario) {
                DB::table('notificaciones_programadas')->insert([
                    'user_id' => $usuario->id,
                    'tipo' => 'manual',
                    'titulo' => $request->titulo,
                    'mensaje' => $request->mensaje,
                    'created_at' => now()
                ]);
            }

            return response()->json([
                'success' => $resultado['success'],
                'message' => $resultado['message'],
                'data' => [
                    'usuarios_objetivo' => count($usuarios),
                    'tokens_enviados' => count($tokens)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error enviando notificación manual', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error enviando notificación: ' . $e->getMessage()
            ], 500);
        }
    }
}
