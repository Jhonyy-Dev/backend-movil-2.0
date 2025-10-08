<?php
// Subir a public/ y ejecutar desde navegador
echo "<h2>🔄 Limpiando caché completo de Laravel...</h2>";
echo "<pre>";

try {
    require_once __DIR__.'/../vendor/autoload.php';
    $app = require_once __DIR__.'/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    
    // Limpiar todos los cachés
    $kernel->call('config:clear');
    echo "✅ Config cache limpiado\n";
    
    $kernel->call('cache:clear');
    echo "✅ Application cache limpiado\n";
    
    $kernel->call('route:clear');
    echo "✅ Route cache limpiado\n";
    
    $kernel->call('view:clear');
    echo "✅ View cache limpiado\n";
    
    // Limpiar OPcache si está habilitado
    if (function_exists('opcache_reset')) {
        opcache_reset();
        echo "✅ OPcache limpiado\n";
    }
    
    echo "\n✅ TODOS LOS CACHÉS LIMPIADOS EXITOSAMENTE\n";
    echo "\n🎯 Ahora prueba tu app Flutter de nuevo\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
}

echo "</pre>";

echo "<hr>";
echo "<h3>⚠️ Si el error persiste:</h3>";
echo "<p>Ejecuta manualmente vía SSH:</p>";
echo "<pre>";
echo "cd /home/u487652187/domains/inmigracion.maval.tech/public_html\n";
echo "composer dump-autoload\n";
echo "php artisan config:clear\n";
echo "php artisan cache:clear\n";
echo "</pre>";
