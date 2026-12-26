<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Al reemplazar el archivo o eliminar el registro, borra también el archivo del disco,
 * se haga desde la app o desde el panel. El modelo define COLUMNA_ARCHIVO.
 *
 * Los eventos no saltan con borrados masivos (Modelo::where(...)->delete()):
 * hay que borrar registro por registro.
 */
trait BorraSuArchivo
{
    protected static function bootBorraSuArchivo(): void
    {
        static::updated(function ($registro) {
            if ($registro->wasChanged(static::COLUMNA_ARCHIVO)) {
                static::borrarArchivoSinUso($registro->getOriginal(static::COLUMNA_ARCHIVO));
            }
        });

        static::deleted(fn ($registro) => static::borrarArchivoSinUso($registro->getOriginal(static::COLUMNA_ARCHIVO)));
    }

    private static function borrarArchivoSinUso(?string $ruta): void
    {
        if (! $ruta) {
            return;
        }

        // Si la base de datos deshace la operación, el archivo no se toca.
        DB::afterCommit(function () use ($ruta) {
            // Un archivo antiguo puede estar compartido con otro usuario: ese se conserva.
            // Se compara en PHP porque para MySQL "Análisis.pdf" y "analisis.pdf" son iguales.
            $enUso = static::where(static::COLUMNA_ARCHIVO, $ruta)
                ->pluck(static::COLUMNA_ARCHIVO)
                ->containsStrict($ruta);

            if (! $enUso) {
                Storage::disk('public')->delete($ruta);
            }
        });
    }
}
