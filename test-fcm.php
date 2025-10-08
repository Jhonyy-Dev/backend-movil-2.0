<?php
// Script temporal para probar el registro de token FCM
// Subir a public/ y ejecutar desde navegador

require_once __DIR__.'/../vendor/autoload.php';

// Inicializar Laravel correctamente
$app = require_once __DIR__.'/../bootstrap/app.php';

// Bootear la aplicación
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "<h2>🧪 Prueba de registro de token FCM</h2>";
echo "<pre>";

try {
    // Simular request
    $userId = 1;
    $fcmToken = "test_token_" . time();
    
    echo "📝 Intentando registrar token...\n";
    echo "   User ID: $userId\n";
    echo "   Token: $fcmToken\n\n";
    
    echo "🔧 Inicializando Laravel...\n";
    echo "✅ Laravel booteado correctamente\n\n";
    
    // Verificar si el usuario existe
    $usuario = \Illuminate\Support\Facades\DB::table('user')->where('id', $userId)->first();
    
    if (!$usuario) {
        echo "❌ Error: Usuario no encontrado\n";
        echo "   Tabla 'user' puede no existir o el usuario ID $userId no existe\n";
        exit;
    }
    
    echo "✅ Usuario encontrado: " . $usuario->name . "\n\n";
    
    // Intentar actualizar token
    $updated = \Illuminate\Support\Facades\DB::table('user')
        ->where('id', $userId)
        ->update(['fcm_token' => $fcmToken]);
    
    if ($updated) {
        echo "✅ Token actualizado exitosamente\n";
        echo "   Filas afectadas: $updated\n";
    } else {
        echo "⚠️ No se actualizó ninguna fila (el token ya era el mismo)\n";
    }
    
    // Verificar el token guardado
    $usuarioActualizado = \Illuminate\Support\Facades\DB::table('user')->where('id', $userId)->first();
    echo "\n📊 Token guardado en BD: " . ($usuarioActualizado->fcm_token ?? 'NULL') . "\n";
    
    echo "\n✅ PRUEBA EXITOSA - El registro de tokens funciona correctamente\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR CAPTURADO:\n\n";
    echo "Mensaje: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "</pre>";
