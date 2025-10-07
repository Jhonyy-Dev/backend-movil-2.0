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
        $historialMedico = HistorialMedico::find($id);
        $ruta = storage_path("app/public/{$historialMedico->documento}");

        return response()->download($ruta, $historialMedico->documento);
    }


}
