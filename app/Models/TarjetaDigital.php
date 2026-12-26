<?php

namespace App\Models;

use App\Models\Concerns\BorraSuArchivo;
use Illuminate\Database\Eloquent\Model;

class TarjetaDigital extends Model
{
    use BorraSuArchivo;

    protected const COLUMNA_ARCHIVO = 'imagen';

    protected $table = 'tarjeta_digital';

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
}
