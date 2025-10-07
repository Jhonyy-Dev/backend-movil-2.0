<?php

namespace App\Service;

use Illuminate\Support\Facades\Storage;

class ImagenService
{
    public static function actualizarImagen($imagen, $imagenAnterior, $carpeta): ?string
    {
        if (! $imagen) {
            return $imagenAnterior;
        }

        if ($imagenAnterior && Storage::disk('public')->exists($imagenAnterior)) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        $path = $imagen->store($carpeta, 'public');

        return $path;
    }
}
