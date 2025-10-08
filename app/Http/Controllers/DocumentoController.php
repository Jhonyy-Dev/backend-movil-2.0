<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Documento;
use App\Service\DocumentoService;


class DocumentoController extends Controller
{
    
    public function descargar($nombre_documento)
    {
        $ruta = storage_path("app/public/{$nombre_documento}");

        return response()->download($ruta, $nombre_documento);
    }

    public function index()
    {
        $user = Auth::user();
        $user = User::where('id', $user->id)->first();
        $documentos = Documento::where('usuario_id', $user->id)
        ->orderBy('id', 'desc')
        ->get();

        return response()->json($documentos);

    }


    public function store(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:pdf,doc,docx,jpg,png',
            'descripcion' => 'nullable',
        ]);

        $user = Auth::user();

        $user = User::where('id', $user->id)->first();

        $archivo = $request->file('archivo');
        $documentoInfo = $this->guardarDocumento($archivo);

        Documento::create([
            'usuario_id' => $user->id,
            'nombre_documentos' => $documentoInfo['nombre'],
            'tipo' => $documentoInfo['tipo'],
            'tamaño' => $documentoInfo['tamaño']
        ]);

        return response()->json(['message' => 'Documento guardado correctamente'], 201);
    }


    public function show($id)
    {
        $documento = Documento::find($id);
        return response()->json($documento);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'descripcion' => 'nullable',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,jpg,png'
        ]);

        $documento = Documento::find($id);

        if (!$documento) {
            return response()->json(['error' => 'Documento no encontrado'], 404);
        }

        if ($request->hasFile('archivo')) {
            DocumentoService::eliminarDocumento('documentos', $documento->nombre_documentos);

            $archivo = $request->file('archivo');
            $documentoInfo = $this->guardarDocumento($archivo);

            $documento->nombre_documentos = $documentoInfo['nombre'];
            $documento->tipo = $documentoInfo['tipo'];
            $documento->tamaño = $documentoInfo['tamaño'];
        }

        $documento->usuario_id = $request->usuario_id;
        $documento->descripcion = $request->descripcion;
        $documento->save();

        return response()->json(['message' => 'Documento actualizado correctamente', 'documento' => $documento]);
    }

    public function destroy($id)
    {
        $documento = Documento::find($id);

        if (!$documento) {
            return response()->json(['error' => 'Documento no encontrado'], 404);
        }

        DocumentoService::eliminarDocumento('documentos', $documento->nombre_documentos);

        $documento->delete();

        return response()->json(['message' => 'Documento eliminado correctamente']);
    }

    private function guardarDocumento($archivo)
    {
        $nombreArchivo = $archivo->getClientOriginalName();
        $extension = $archivo->getClientOriginalExtension();
        $tamañoArchivo = $archivo->getSize();
        $tamañoFormateado = DocumentoService::formatSizeUnits($tamañoArchivo);

        $archivo->storeAs('documentos', $nombreArchivo, 'public');

        return [
            'nombre' => 'documentos/' . $nombreArchivo,
            'tipo' => strtoupper($extension),
            'tamaño' => $tamañoFormateado
        ];
    }


   
    

}
