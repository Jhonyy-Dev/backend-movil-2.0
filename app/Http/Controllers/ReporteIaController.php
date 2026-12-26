<?php

namespace App\Http\Controllers;

use App\Models\ReporteIa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReporteIaController extends Controller
{
    /** Google Play exige poder reportar las respuestas de la IA sin salir de la app. */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'respuesta' => 'required|string|max:5000',
            'motivo' => ['required', Rule::in(array_keys(ReporteIa::MOTIVOS))],
            'comentario' => 'nullable|string|max:500',
        ]);

        ReporteIa::create($datos + ['usuario_id' => $request->user()->id]);

        return response()->json(['message' => 'Reporte recibido'], 201);
    }
}
