<?php

namespace App\Models;

use App\Models\Concerns\BorraSuArchivo;
use Illuminate\Database\Eloquent\Model;

class PolizaCobertura extends Model
{
    use BorraSuArchivo;

    protected const COLUMNA_ARCHIVO = 'documento';

    protected $table = 'poliza_coberturas';

    public function usuario()
    {
        return $this->belongsTo(User::class , 'usuario_id');
    }
    
}
