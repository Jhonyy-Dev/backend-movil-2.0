<?php
echo "<h2>🔥 LIMPIEZA FORZADA DE CACHE</h2>";

// 1. Eliminar archivos de cache
$cacheFiles = [
    '../bootstrap/cache/config.php',
    '../bootstrap/cache/services.php',
    '../bootstrap/cache/packages.php',
];

echo "<h3>Eliminando archivos de cache:</h3>";
foreach ($cacheFiles as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        unlink($path);
        echo "✅ Eliminado: $file<br>";
    } else {
        echo "⚠️ No existe: $file<br>";
    }
}

// 2. Verificar .env
echo "<br><h3>Verificando configuración:</h3>";
$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);
    
    if (strpos($envContent, 'FIREBASE_PROJECT_ID') !== false) {
        echo "✅ FIREBASE_PROJECT_ID encontrado en .env<br>";
    } else {
        echo "❌ FIREBASE_PROJECT_ID NO encontrado en .env<br>";
    }
    
    if (strpos($envContent, 'FIREBASE_CREDENTIALS_PATH') !== false) {
        echo "✅ FIREBASE_CREDENTIALS_PATH encontrado en .env<br>";
        
        // Extraer valor
        preg_match('/FIREBASE_CREDENTIALS_PATH=(.*)/', $envContent, $matches);
        if (isset($matches[1])) {
            $credPath = trim($matches[1]);
            echo "📝 Valor: <strong>$credPath</strong><br>";
            
            // Verificar si el archivo existe
            $fullCredPath = __DIR__ . '/../' . $credPath;
            if (file_exists($fullCredPath)) {
                echo "✅ Archivo de credenciales EXISTE en: $credPath<br>";
                echo "📂 Ruta completa verificada: $fullCredPath<br>";
            } else {
                echo "❌ Archivo de credenciales NO EXISTE en: $credPath<br>";
                echo "📂 Ruta completa: $fullCredPath<br>";
            }
        }
    } else {
        echo "❌ FIREBASE_CREDENTIALS_PATH NO encontrado en .env<br>";
    }
} else {
    echo "❌ Archivo .env no encontrado<br>";
}

// 3. Ejecutar comandos de Artisan
echo "<br><h3>Ejecutando comandos Artisan:</h3>";
try {
    require __DIR__.'/../vendor/autoload.php';
    $app = require_once __DIR__.'/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    
    $kernel->call('config:clear');
    echo "✅ config:clear ejecutado<br>";
    
    $kernel->call('cache:clear');
    echo "✅ cache:clear ejecutado<br>";
    
    $kernel->call('route:clear');
    echo "✅ route:clear ejecutado<br>";
    
    $kernel->call('view:clear');
    echo "✅ view:clear ejecutado<br>";
    
} catch (Exception $e) {
    echo "❌ Error ejecutando Artisan: " . $e->getMessage() . "<br>";
}

echo "<br><h2>✅ LIMPIEZA COMPLETA</h2>";
echo "<p><a href='/admin'>← Volver al dashboard</a></p>";
