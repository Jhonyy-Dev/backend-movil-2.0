<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarjetaDigital extends Model
{
    protected $table = 'tarjeta_digital';

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
}
