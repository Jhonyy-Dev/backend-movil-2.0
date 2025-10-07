<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Migracion extends Model
{
    protected $table = 'migracions';
   

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }


    public function direccion(){
        return $this->belongsTo(Direccion::class, 'direccion_id');
    }

}
