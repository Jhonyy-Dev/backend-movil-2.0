<?php

namespace App\Models;

use App\Models\Concerns\BorraSuArchivo;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use BorraSuArchivo;

    protected const COLUMNA_ARCHIVO = 'nombre_documentos';

    protected $table = 'documentos';

    public function usuario()
    {
        return $this->belongsTo(User::class , 'usuario_id');
    }
    
}

