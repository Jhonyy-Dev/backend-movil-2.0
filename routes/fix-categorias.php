<?php

// Agregar esta ruta al archivo routes/web.php o routes/api.php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

Route::get('/fix-categorias-imagenes', function () {
    
    echo "<h2>🔧 Actualización de Imágenes de Categorías</h2>";
    echo "<pre>";
    
    try {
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
            echo "   Imagen actual en BD: " . ($categoria->imagen_url ?? 'null') . "\n";
            
            // Si hay una imagen real disponible, asignarla
            if (isset($imagenesReales[$index])) {
                $nuevaImagen = 'categorias/' . $imagenesReales[$index];
                
                // Actualizar en la base de datos
                DB::table('categorias')
                    ->where('id', $categoria->id)
                    ->update([
                        'imagen_url' => $nuevaImagen,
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
        echo "📁 Imágenes disponibles: " . count($imagenesReales) . "\n\n";
        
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
