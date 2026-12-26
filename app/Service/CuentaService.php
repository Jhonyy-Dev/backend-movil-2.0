<?php

namespace App\Service;

use App\Models\Cita;
use App\Models\Documento;
use App\Models\DocumentoReclamo;
use App\Models\HistorialCita;
use App\Models\HistorialMedico;
use App\Models\HistorialReferido;
use App\Models\Migracion;
use App\Models\NotificacionProgramada;
use App\Models\NotificacionUsuario;
use App\Models\PasswordReset;
use App\Models\PolizaCobertura;
use App\Models\ReporteIa;
use App\Models\TarjetaDigital;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CuentaService
{
    /** Modelos del usuario que guardan un archivo (ver BorraSuArchivo). */
    private const CON_ARCHIVO = [
        Documento::class,
        DocumentoReclamo::class,
        HistorialMedico::class,
        PolizaCobertura::class,
        TarjetaDigital::class,
    ];

    /**
     * Borra al usuario con todos sus datos y archivos. No se puede deshacer.
     */
    public static function eliminar(User $user): void
    {
        DB::transaction(function () use ($user) {
            // Uno por uno, para que cada modelo borre también su archivo.
            foreach (self::CON_ARCHIVO as $modelo) {
                $modelo::where('usuario_id', $user->id)->get()->each->delete();
            }

            HistorialCita::where('usuario_id', $user->id)
                ->orWhereIn('cita_id', Cita::where('usuario_id', $user->id)->pluck('id'))
                ->delete();
            Cita::where('usuario_id', $user->id)->delete();
            Migracion::where('usuario_id', $user->id)->delete();
            ReporteIa::where('usuario_id', $user->id)->delete();
            // El texto puede llevar datos personales: se borra si no lo recibió nadie más.
            $avisos = NotificacionUsuario::where('usuario_id', $user->id)->pluck('notificacion_id');
            NotificacionUsuario::where('usuario_id', $user->id)->delete();
            NotificacionProgramada::whereIn('id', $avisos)->whereDoesntHave('usuarios')->delete();
            User::whereIn('id', HistorialReferido::where('usuario_id_referido', $user->id)->pluck('usuario_id_verificado'))
                ->where('numero_referido', '>', 0)
                ->decrement('numero_referido');
            HistorialReferido::where('usuario_id_verificado', $user->id)
                ->orWhere('usuario_id_referido', $user->id)
                ->delete();
            PasswordReset::where('email', $user->email)->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            $user->tokens()->delete();
            $user->delete();
        });

        if ($user->imagen_url) {
            Storage::disk('public')->delete($user->imagen_url);
        }
    }
}
