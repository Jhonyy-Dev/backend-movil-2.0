<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Respuesta del asistente con IA que un usuario reportó desde la app. */
class ReporteIa extends Model
{
    public const MOTIVOS = [
        'ofensiva' => 'Es ofensiva o dañina',
        'incorrecta' => 'Información incorrecta o peligrosa',
        'otro' => 'Otro motivo',
    ];

    protected $table = 'reportes_ia';

    protected $fillable = ['usuario_id', 'respuesta', 'motivo', 'comentario'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
