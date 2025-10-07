<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoReclamo extends Model
{
    protected $table = 'documento_reclamos';

    public function usuario()
    {
        return $this->belongsTo(User::class , 'usuario_id');
    }
}
