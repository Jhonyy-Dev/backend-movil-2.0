<?php
// Script para verificar y corregir permisos de storage
// Subir a public/ y ejecutar desde navegador

echo "<h2>🔧 Verificación de Storage y Permisos</h2>";
echo "<pre>";

$storagePath = __DIR__ . '/../storage';
$publicStoragePath = __DIR__ . '/storage';

echo "📁 Verificando rutas...\n\n";

// 1. Verificar si existe el symlink
if (is_link($publicStoragePath)) {
    echo "✅ Symlink existe: public/storage\n";
    echo "   Apunta a: " . readlink($publicStoragePath) . "\n\n";
} else {
    echo "❌ Symlink NO existe: public/storage\n";
    echo "   Intentando crear symlink...\n";
    
    // Crear el symlink
    $target = $storagePath . '/app/public';
    if (symlink($target, $publicStoragePath)) {
        echo "✅ Symlink creado exitosamente\n\n";
    } else {
        echo "❌ No se pudo crear el symlink\n";
        echo "   Ejecuta manualmente: php artisan storage:link\n\n";
    }
}

// 2. Verificar permisos de storage
echo "📂 Verificando permisos de storage...\n\n";

$directories = [
    $storagePath . '/app',
    $storagePath . '/app/public',
    $storagePath . '/app/public/usuarios',
    $storagePath . '/app/public/categorias',
    $storagePath . '/framework',
    $storagePath . '/logs',
];

foreach ($directories as $dir) {
    if (file_exists($dir)) {
        $perms = substr(sprintf('%o', fileperms($dir)), -4);
        echo "✅ $dir\n";
        echo "   Permisos: $perms\n";
        
        // Intentar cambiar permisos si es necesario
        if ($perms !== '0755' && $perms !== '0775') {
            if (chmod($dir, 0755)) {
                echo "   ✓ Permisos actualizados a 0755\n";
            } else {
                echo "   ⚠ No se pudieron cambiar permisos (requiere acceso SSH)\n";
            }
        }
    } else {
        echo "❌ No existe: $dir\n";
    }
    echo "\n";
}

// 3. Verificar archivos de imagen
echo "\n📸 Verificando archivo de imagen específico...\n\n";
$imagePath = $storagePath . '/app/public/usuarios/1759729308-image_1759729307815.png';

if (file_exists($imagePath)) {
    $perms = substr(sprintf('%o', fileperms($imagePath)), -4);
    $size = filesize($imagePath);
    echo "✅ Archivo existe: usuarios/1759729308-image_1759729307815.png\n";
    echo "   Tamaño: " . number_format($size / 1024, 2) . " KB\n";
    echo "   Permisos: $perms\n";
    
    if ($perms !== '0644') {
        if (chmod($imagePath, 0644)) {
            echo "   ✓ Permisos actualizados a 0644\n";
        } else {
            echo "   ⚠ No se pudieron cambiar permisos\n";
        }
    }
} else {
    echo "❌ Archivo NO existe: usuarios/1759729308-image_1759729307815.png\n";
    echo "   Ruta buscada: $imagePath\n";
}

echo "\n\n";
echo "═══════════════════════════════════════════════════\n";
echo "📋 RESUMEN\n";
echo "═══════════════════════════════════════════════════\n\n";

// Verificar URL pública
$testUrl = "https://inmigracion.maval.tech/storage/usuarios/1759729308-image_1759729307815.png";
echo "🔗 URL a probar:\n";
echo "   $testUrl\n\n";

echo "⚠️ Si el error 403 persiste:\n";
echo "   1. Verifica el archivo .htaccess en public/\n";
echo "   2. Ejecuta via SSH:\n";
echo "      chmod -R 755 storage\n";
echo "      chmod -R 644 storage/app/public/*\n";
echo "      php artisan storage:link\n";

echo "</pre>";
