<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Documento;
use App\Service\DocumentoService;
use Illuminate\Support\Str;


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
            'archivo' => 'required|file|mimes:pdf,doc,docx,jpg,png|extensions:pdf,doc,docx,jpg,jpeg,png',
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
        $documento = Documento::where('usuario_id', Auth::id())->find($id);

        if (!$documento) {
            return response()->json(['error' => 'Documento no encontrado'], 404);
        }

        return response()->json($documento);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'nullable',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|extensions:pdf,doc,docx,jpg,jpeg,png'
        ]);

        $documento = Documento::where('usuario_id', Auth::id())->find($id);

        if (!$documento) {
            return response()->json(['error' => 'Documento no encontrado'], 404);
        }

        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo');
            $documentoInfo = $this->guardarDocumento($archivo);

            $documento->nombre_documentos = $documentoInfo['nombre'];
            $documento->tipo = $documentoInfo['tipo'];
            $documento->tamaño = $documentoInfo['tamaño'];
        }

        $documento->descripcion = $request->descripcion;
        $documento->save();

        return response()->json(['message' => 'Documento actualizado correctamente', 'documento' => $documento]);
    }

    public function destroy($id)
    {
        $documento = Documento::where('usuario_id', Auth::id())->find($id);

        if (!$documento) {
            return response()->json(['error' => 'Documento no encontrado'], 404);
        }

        $documento->delete();

        return response()->json(['message' => 'Documento eliminado correctamente']);
    }

    private function guardarDocumento($archivo)
    {
        $extension = $archivo->getClientOriginalExtension();
        // El nombre lo elige el cliente y se muestra en el panel: solo letras, números y signos sencillos.
        $nombre = preg_replace('/[^\pL\pM\pN ._()-]+/u', '_', pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME));
        $nombreArchivo = (Str::limit(trim((string) $nombre, ' .'), 60, '') ?: 'documento') . '.' . strtolower($extension);
        $tamañoArchivo = $archivo->getSize();
        $tamañoFormateado = DocumentoService::formatSizeUnits($tamañoArchivo);

        // Carpeta única: dos usuarios pueden subir archivos con el mismo nombre.
        $carpeta = 'documentos/' . Str::random(20);
        $archivo->storeAs($carpeta, $nombreArchivo, 'public');

        return [
            'nombre' => $carpeta . '/' . $nombreArchivo,
            'tipo' => strtoupper($extension),
            'tamaño' => $tamañoFormateado
        ];
    }


   
    

}
