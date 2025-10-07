<?php

namespace App\Http\Controllers;

use App\Models\DocumentoReclamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentoReclamoController extends Controller
{
   
    public function recibidos()
    {
        $user = Auth::user();

        $documentos = DocumentoReclamo::where('usuario_id', $user->id)
            ->whereIn('estado', ['confirmado', 'cancelado'])
            ->latest()
            ->get();

        return response()->json($documentos);
    }

    public function subidos()
    {
        $user = Auth::user();

        $documentos = DocumentoReclamo::where('usuario_id', $user->id)
            ->where('estado', 'pendiente')
            ->latest()
            ->get();

        return response()->json($documentos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'documento' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $user = Auth::user();

        $path = $request->file('documento')->store('documentos_reclamos', 'public');

        $doc = DocumentoReclamo::create([
            'usuario_id' => $user->id,
            'documento' => $path,
            'estado' => 'pendiente',
        ]);

        return response()->json([
            'message' => 'Documento subido correctamente',
            'data' => $doc,
        ], 201);
    }

   
    public function destroy($id)
    {
        $documento = DocumentoReclamo::find($id);

        if (Storage::disk('public')->exists($documento->documento)) {
            Storage::disk('public')->delete($documento->documento);
        }

        $documento->delete();
        return response()->json(['message' => 'Documento eliminado']);
    }

    public function descargarDocumentoReclamo($id)
    {
        $user = Auth::user();

        $documento = DocumentoReclamo::where('id', $id)
            ->where('usuario_id', $user->id)
            ->first();

        if (!$documento) {
            return response()->json(['mensaje' => 'No se encontró el documento o no pertenece al usuario.'], 404);
        }

        $rutaArchivo = storage_path('app/public/' . $documento->documento);

        if (!file_exists($rutaArchivo)) {
            return response()->json(['mensaje' => 'El archivo no existe en el servidor.'], 404);
        }

        return response()->download($rutaArchivo, basename($documento->documento));
    }



}
