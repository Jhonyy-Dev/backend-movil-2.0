<?php

namespace App\Service;

use Illuminate\Support\Str;

class DocumentoService
{

    public static function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        } elseif ($bytes > 1) {
            return $bytes.' bytes';
        } elseif ($bytes == 1) {
            return $bytes.' byte';
        } else {
            return '0 bytes';
        }
    }

    public static function eliminarDocumento($carpeta,$nombreDocumento)
    {
        // En la base de datos la ruta ya incluye la carpeta ("documentos/archivo.pdf").
        $nombreDocumento = Str::after($nombreDocumento, $carpeta . '/');
        $rutaDocumento = storage_path("app/public/{$carpeta}/{$nombreDocumento}");
        if (file_exists($rutaDocumento)) {
            unlink($rutaDocumento);
        }
    }



}