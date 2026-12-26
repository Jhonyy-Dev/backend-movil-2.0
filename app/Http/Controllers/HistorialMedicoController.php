<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistorialMedico;
use Illuminate\Support\Facades\Auth;

class HistorialMedicoController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $historialMedicos = HistorialMedico::where('usuario_id', $user->id)->get()->map(function($item) {
            $item->documento = basename($item->documento);
            return $item;
        });
    
        return response()->json($historialMedicos);
    }
    


    public function descargar($id)
    {
        $historialMedico = HistorialMedico::where('usuario_id', Auth::id())->find($id);

        if (!$historialMedico) {
            return response()->json(['mensaje' => 'No se encontró el documento o no pertenece al usuario.'], 404);
        }

        $ruta = storage_path("app/public/{$historialMedico->documento}");

        if (!file_exists($ruta)) {
            return response()->json(['mensaje' => 'El archivo no existe en el servidor.'], 404);
        }

        return response()->download($ruta, basename($historialMedico->documento));
    }


}
