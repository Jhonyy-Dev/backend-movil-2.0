<?php
// Script para actualizar las rutas de imágenes de categorías en la base de datos
// Subir a public/ y ejecutar desde navegador

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;

// Cargar configuración de Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "<h2>🔧 Actualización de Imágenes de Categorías</h2>";
echo "<pre>";

// Obtener todas las imágenes que existen en storage/app/public/categorias
$rutaCategorias = storage_path('app/public/categorias');
$imagenesReales = [];

if (is_dir($rutaCategorias)) {
    $archivos = scandir($rutaCategorias);
    foreach ($archivos as $archivo) {
        if (pathinfo($archivo, PATHINFO_EXTENSION) === 'png') {
            $imagenesReales[] = $archivo;
        }
    }
}

echo "📁 Imágenes encontradas en el servidor:\n";
foreach ($imagenesReales as $imagen) {
    echo "   ✅ $imagen\n";
}
echo "\n";

// Obtener todas las categorías de la base de datos
$categorias = DB::table('categorias')->get();

echo "📊 Categorías en la base de datos:\n\n";

$actualizadas = 0;
$index = 0;

foreach ($categorias as $categoria) {
    echo "Categoría ID {$categoria->id}: {$categoria->nombre}\n";
    echo "   Imagen actual en BD: {$categoria->imagen_url}\n";
    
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

echo "🎉 ¡Actualización completada!\n";
echo "Ahora las URLs de las categorías apuntan a las imágenes correctas.\n\n";

echo "🔗 Prueba las URLs:\n";
foreach ($imagenesReales as $imagen) {
    echo "   https://inmigracion.maval.tech/storage/categorias/$imagen\n";
}

echo "</pre>";
