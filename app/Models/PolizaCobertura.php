<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PolizaCobertura extends Model
{
    protected $table = 'poliza_coberturas';

    public function usuario()
    {
        return $this->belongsTo(User::class , 'usuario_id');
    }
    
}
