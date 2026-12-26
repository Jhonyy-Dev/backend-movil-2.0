<?php

namespace App\Models;

use App\Models\Concerns\BorraSuArchivo;
use Illuminate\Database\Eloquent\Model;

class HistorialMedico extends Model
{
    use BorraSuArchivo;

    protected const COLUMNA_ARCHIVO = 'documento';

    protected $table = 'historial_medicos';

    public function usuario()
    {
        return $this->belongsTo(User::class , 'usuario_id');
    }
}
