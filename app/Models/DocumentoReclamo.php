<?php

namespace App\Models;

use App\Models\Concerns\BorraSuArchivo;
use Illuminate\Database\Eloquent\Model;

class DocumentoReclamo extends Model
{
    use BorraSuArchivo;

    protected const COLUMNA_ARCHIVO = 'documento';

    protected $table = 'documento_reclamos';

    public function usuario()
    {
        return $this->belongsTo(User::class , 'usuario_id');
    }
}
