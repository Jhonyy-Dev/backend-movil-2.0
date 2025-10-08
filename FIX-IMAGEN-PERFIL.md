# FIX: Validación de imagen de perfil en Backend

## Problema
El backend devuelve rutas de imágenes que no existen, causando error 403 en la app.

## Solución
Validar si la imagen existe antes de devolverla en la API.

---

## Archivo a modificar
`app/Http/Controllers/PerfilController.php` (o el controlador que devuelve los datos del usuario)

## Código a agregar:

```php
public function obtenerPerfil(Request $request)
{
    $usuario = auth()->user();
    
    // Validar si la imagen existe físicamente
    $imagenUrl = $usuario->imagen_url;
    $imagenRuta = null;
    
    if ($imagenUrl) {
        $rutaCompleta = storage_path('app/public/' . $imagenUrl);
        
        // Si el archivo NO existe, devolver null
        if (!file_exists($rutaCompleta)) {
            $imagenUrl = null;
            $imagenRuta = null;
        } else {
            $imagenRuta = asset('storage/' . $imagenUrl);
        }
    }
    
    return response()->json([
        'id' => $usuario->id,
        'name' => $usuario->name,
        'email' => $usuario->email,
        'telefono' => $usuario->telefono,
        'imagen_url' => $imagenUrl,  // null si no existe
        'imagen_ruta' => $imagenRuta, // null si no existe
        // ... otros campos
    ]);
}
```

---

## Alternativa: Usar un accesor en el modelo User

`app/Models/User.php`:

```php
public function getImagenUrlAttribute($value)
{
    if (!$value) {
        return null;
    }
    
    $rutaCompleta = storage_path('app/public/' . $value);
    
    // Si no existe, devolver null
    if (!file_exists($rutaCompleta)) {
        return null;
    }
    
    return $value;
}

public function getImagenRutaAttribute()
{
    if (!$this->imagen_url) {
        return null;
    }
    
    return asset('storage/' . $this->imagen_url);
}
```

---

## Beneficios:
✅ No más errores 403/404 en imágenes
✅ La app muestra la imagen por defecto automáticamente
✅ Mejor experiencia de usuario
✅ Logs limpios (sin errores de red)

---

## Prueba:
1. Implementa el fix
2. Elimina la imagen del servidor
3. La app debe mostrar `assets/doctor.webp` sin errores
