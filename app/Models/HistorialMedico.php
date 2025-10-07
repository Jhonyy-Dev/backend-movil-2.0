<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialMedico extends Model
{
    protected $table = 'historial_medicos';

    public function usuario()
    {
        return $this->belongsTo(User::class , 'usuario_id');
    }
}
