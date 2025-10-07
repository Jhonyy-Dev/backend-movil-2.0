<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Migracion;
use Carbon\Carbon;

class MigracionController extends Controller
{
    public function migracionesUsuarios(){
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }
        
        $migracionesUsuarios = Migracion::with('direccion') 
        ->where('usuario_id', $user->id)
        ->orderBy('id', 'desc')
        ->get();

        if($migracionesUsuarios->isEmpty()){
            return response()->json([
                'mensaje' => 'No se encontraron registros'
            ], 404);
        }

        return response()->json($migracionesUsuarios);

    }



    public function diasMigratoriasUsuario()
    {

        $user = Auth::user();
        $inmigracion = Migracion::where('usuario_id', $user->id)->first();

        $fechaCreacion = Carbon::parse($inmigracion->created_at);
        $diasRecordatorios = $inmigracion->dias_recordatorios;

        $diasTranscurridos = floor($fechaCreacion->diffInDays(now()));

        $diasRestantes = max($diasRecordatorios - $diasTranscurridos, 0);

        return response()->json([
            'dias_restantes' =>  $diasRestantes
        ]);

    }

}
