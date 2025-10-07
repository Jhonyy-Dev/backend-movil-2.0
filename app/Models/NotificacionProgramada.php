<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacionProgramada extends Model
{
    protected $table = 'notificaciones_programadas';

    public function usuarios()
    {
        return $this->belongsToMany(
            User::class,
            'notificacion_usuario',   
            'notificacion_id',       
            'usuario_id'            
        );
    }


}
