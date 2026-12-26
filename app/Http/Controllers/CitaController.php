<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\HistorialCita;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with('usuario:id,name,email')->where('usuario_id', Auth::id())->get();

        return response()->json($citas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha_cita' => 'required|date',
            'hora_cita' => 'required',
            'sede' => 'nullable',
            'nota' => 'nullable',
            'asunto' => 'nullable',
            'estado' => 'required',
            'categoria_id' => 'nullable',
        ]);

        $citaExistente = Cita::where('usuario_id', Auth::id())
            ->where('fecha_cita', $request->fecha_cita)
            ->where('hora_cita', $request->hora_cita)
            ->first();

        if ($citaExistente) {
            return response()->json([
                'mensaje' => 'Ya existe una cita registrada para esa fecha y hora.',
            ], 409);
        }

        $cita = Cita::create([
            ...$request->only(['fecha_cita', 'hora_cita', 'sede', 'nota', 'asunto', 'estado', 'categoria_id']),
            'usuario_id' => Auth::id(),
        ]);

        HistorialCita::create([
            'usuario_id' => Auth::id(),
            'cita_id' => $cita->id,
        ]);

        return response()->json($cita, 201);
    }

    public function show($id)
    {
        $cita = Cita::with('usuario:id,name,email')->where('usuario_id', Auth::id())->find($id);

        if (! $cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        return response()->json($cita);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_cita' => 'required',
            'hora_cita' => 'required',
            'sede' => 'required',
            'nota' => 'nullable',
            'asunto' => 'nullable',
            'estado' => 'required',
        ]);

        $cita = Cita::where('usuario_id', Auth::id())->find($id);

        if (! $cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        $cita->update($request->only(['fecha_cita', 'hora_cita', 'sede', 'nota', 'asunto', 'estado', 'categoria_id']));

        return response()->json($cita, 200);
    }

    public function listar_historial_citas($id)
    {

        $cita = Cita::find($id);

        $historial_cita = HistorialCita::with('cita')->where('usuario_id', $cita->usuario_id)->get();

        return response()->json($historial_cita);

    }

    public function destroy($id)
    {
        $cita = Cita::where('usuario_id', Auth::id())->find($id);

        if (! $cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        $cita->delete();

        return response()->json(['message' => 'Cita eliminada'], 200);
    }

    public function citasUsuarios()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $citasUsuarios = Cita::where('usuario_id', $user->id)
            ->with('categoria')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($citasUsuarios);
    }


}
