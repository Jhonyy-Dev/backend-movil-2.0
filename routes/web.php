<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\UserController;
use App\Models\TarjetaDigital;


Route::get('/', function () {
    return view('welcome');
});

Route::view('/politica-de-privacidad', 'politica-de-privacidad')->name('politica-de-privacidad');

// Google Play pide una página pública para eliminar la cuenta sin tener la app instalada.
Route::view('/eliminar-cuenta', 'eliminar-cuenta')->name('eliminar-cuenta');
Route::post('/eliminar-cuenta', [UserController::class, 'eliminarCuentaWeb'])->middleware('throttle:eliminar-cuenta');

// Los documentos de los clientes no son públicos: el panel los muestra solo al administrador.
// Las imágenes (categorías y fotos de perfil) las sirve el servidor web desde public/storage.
Route::get('/storage/{archivo}', function (string $archivo) {
    abort_unless(auth()->user()?->rol === 'admin' && Storage::disk('public')->exists($archivo), 404);

    return Storage::disk('public')->response($archivo);
})->where('archivo', '.*');

// La app muestra la tarjeta con un enlace firmado que caduca (ver TarjetaDigitalController).
Route::get('/tarjeta-digital/{tarjeta}', function (TarjetaDigital $tarjeta) {
    abort_unless($tarjeta->imagen && Storage::disk('public')->exists($tarjeta->imagen), 404);

    return Storage::disk('public')->response($tarjeta->imagen, null, ['Cache-Control' => 'private, no-store']);
})->middleware('signed')->name('tarjeta-digital');

// Ruta temporal para corregir imágenes de categorías
Route::get('/fix-categorias-imagenes', function () {
    abort_unless(auth()->user()?->rol === 'admin', 404);

    echo "<h2>🔧 Actualización de Imágenes de Categorías</h2>";
    echo "<pre>";
    
    try {
        // Primero, verificar estructura de la tabla
        echo "🔍 Verificando estructura de la tabla 'categorias'...\n\n";
        
        $columns = DB::select("SHOW COLUMNS FROM categorias");
        echo "Columnas disponibles:\n";
        foreach ($columns as $column) {
            echo "   - {$column->Field} ({$column->Type})\n";
        }
        echo "\n";
        
        // Determinar qué columna usar para la imagen
        $columnaImagen = null;
        foreach ($columns as $column) {
            if (in_array($column->Field, ['imagen', 'imagen_url', 'imagen_ruta', 'image', 'image_url'])) {
                $columnaImagen = $column->Field;
                break;
            }
        }
        
        if (!$columnaImagen) {
            echo "❌ ERROR: No se encontró ninguna columna para almacenar la imagen.\n";
            echo "Columnas buscadas: imagen, imagen_url, imagen_ruta, image, image_url\n";
            return;
        }
        
        echo "✅ Columna de imagen detectada: '{$columnaImagen}'\n\n";
        
        // Obtener todas las imágenes que existen en storage/app/public/categorias
        $archivos = Storage::disk('public')->files('categorias');
        
        $imagenesReales = [];
        foreach ($archivos as $archivo) {
            if (pathinfo($archivo, PATHINFO_EXTENSION) === 'png') {
                $imagenesReales[] = basename($archivo);
            }
        }
        
        echo "📁 Imágenes encontradas en el servidor (" . count($imagenesReales) . "):\n";
        foreach ($imagenesReales as $imagen) {
            echo "   ✅ $imagen\n";
        }
        echo "\n";
        
        // Obtener todas las categorías de la base de datos
        $categorias = DB::table('categorias')->get();
        
        echo "📊 Categorías en la base de datos (" . count($categorias) . "):\n\n";
        
        $actualizadas = 0;
        $index = 0;
        
        foreach ($categorias as $categoria) {
            echo "Categoría ID {$categoria->id}: {$categoria->nombre}\n";
            $imagenActual = $categoria->$columnaImagen ?? 'null';
            echo "   Imagen actual en BD: {$imagenActual}\n";
            
            // Si hay una imagen real disponible, asignarla
            if (isset($imagenesReales[$index])) {
                $nuevaImagen = 'categorias/' . $imagenesReales[$index];
                
                // Actualizar en la base de datos
                DB::table('categorias')
                    ->where('id', $categoria->id)
                    ->update([
                        $columnaImagen => $nuevaImagen,
                        'updated_at' => now(),
                    ]);
                
                echo "   ✅ ACTUALIZADA a: $nuevaImagen\n\n";
                $actualizadas++;
                $index++;
            } else {
                echo "   ⚠️  No hay más imágenes disponibles\n\n";
            }
        }
        
        echo "═══════════════════════════════════════════════════\n";
        echo "📋 RESUMEN\n";
        echo "═══════════════════════════════════════════════════\n\n";
        echo "✅ Categorías actualizadas: $actualizadas\n";
        echo "📁 Imágenes disponibles: " . count($imagenesReales) . "\n";
        echo "📝 Columna actualizada: '{$columnaImagen}'\n\n";
        
        echo "🎉 ¡Actualización completada!\n\n";
        
        echo "🔗 Prueba las URLs:\n";
        foreach ($imagenesReales as $imagen) {
            echo "   https://inmigracion.maval.tech/storage/categorias/$imagen\n";
        }
        
    } catch (\Exception $e) {
        echo "\n❌ ERROR: " . $e->getMessage() . "\n";
        echo "Stack trace:\n" . $e->getTraceAsString();
    }
    
    echo "</pre>";
});





Route::get('/clear-cache', function () {
    abort_unless(auth()->user()?->rol === 'admin', 404);

    \Artisan::call('optimize:clear');
    return 'Cache cleared!';
});



Route::get('/storage-link', function () {
    abort_unless(auth()->user()?->rol === 'admin', 404);

    // ruta completa a la carpeta storage/app/public
    $target = base_path('storage/app/public');

    // ruta completa donde se creará el enlace (public/storage)
    $link = base_path('public/storage');

    if (!file_exists($target)) {
        return "<h3>❌ No existe la carpeta destino: $target</h3>";
    }

    if (file_exists($link)) {
        return '<h3>⚠️ Ya existe el enlace o carpeta en /public/storage.</h3>';
    }

    symlink($target, $link);

    return '<h3>✅ Enlace simbólico creado correctamente en public/storage.</h3>';
});
