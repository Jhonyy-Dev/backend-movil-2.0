<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PolizaCobertura;

class PolizaCoberturaController extends Controller
{
    
    public function index()
    {
        $user = Auth::user();
        $polizaCoberturas = PolizaCobertura::where('usuario_id', $user->id)->get()->map(function($item) {
            $item->documento = basename($item->documento);
            return $item;
        });
    
        return response()->json($polizaCoberturas);
    }
    

    public function descargarPoliza($id)
    {
        $user = Auth::user();

        $poliza = PolizaCobertura::where('id', $id)
            ->where('usuario_id', $user->id)
            ->first();

        if (!$poliza) {
            return response()->json(['mensaje' => 'No se encontró la póliza o no pertenece al usuario.'], 404);
        }

        $rutaArchivo = storage_path('app/public/' . $poliza->documento);

        if (!file_exists($rutaArchivo)) {
            return response()->json(['mensaje' => 'El archivo no existe en el servidor.'], 404);
        }

        return response()->download($rutaArchivo, basename($poliza->documento));
    }


    
}
