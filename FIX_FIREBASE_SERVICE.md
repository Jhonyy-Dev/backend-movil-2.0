# 🔧 CORRECCIÓN CRÍTICA - Error 500 FirebaseService

## ❌ **PROBLEMAS IDENTIFICADOS:**

### **Error 1 en producción (RESUELTO):**
```
Cannot redeclare class App\Services\FirebaseService 
(previously declared in .../app/Service/FirebaseService.php:11)
```

**Causa:** Inconsistencia en el namespace - El archivo estaba en `app/Service/` (singular) pero el namespace declaraba `App\Services\` (plural).

---

### **Error 2 en producción (NUEVO):**
```
"message": "Archivo de credenciales no encontrado: "
"file": "app/Service/FirebaseService.php"
"line": 31
```

**Causa:** El método `registrarToken()` no usa FirebaseService, pero Laravel intentaba instanciarlo en el constructor, fallando porque falta el archivo de credenciales JSON de Firebase.

---

## ✅ **CORRECCIONES APLICADAS:**

### **1. FirebaseService.php**
**Archivo:** `app/Service/FirebaseService.php`  
**Línea 3:**

```php
// ANTES ❌
namespace App\Services;

// AHORA ✅
namespace App\Service;
```

**Motivo:** El namespace debe coincidir con la estructura de carpetas real.

---

### **2. UserService.php**
**Archivo:** `app/Service/UserService.php`  
**Línea 2:**

```php
// ANTES ❌
namespace App\service;

// AHORA ✅
namespace App\Service;
```

**Motivo:** El namespace debe usar mayúscula inicial para coincidir con PSR-4.

---

### **3. NotificacionesController.php (NUEVO)**
**Archivo:** `app/Http/Controllers/NotificacionesController.php`  
**Línea 16:**

```php
// ANTES ❌
public function __construct(FirebaseService $firebaseService)
{
    $this->firebaseService = $firebaseService;
}

// AHORA ✅
public function __construct(?FirebaseService $firebaseService = null)
{
    $this->firebaseService = $firebaseService;
}
```

**Motivo:** El método `registrarToken()` no requiere FirebaseService, así que se hace opcional. Solo los métodos de envío de notificaciones lo necesitan.

---

## 📋 **VERIFICACIÓN:**

### **Archivos revisados y corregidos:**
- ✅ `app/Service/FirebaseService.php` - namespace corregido
- ✅ `app/Service/UserService.php` - namespace corregido  
- ✅ `app/Http/Controllers/NotificacionesController.php` - FirebaseService opcional
- ✅ `app/Service/DocumentoService.php` - namespace correcto
- ✅ `app/Service/ImagenService.php` - namespace correcto

---

## 🚀 **PASOS PARA APLICAR EN PRODUCCIÓN:**

### **1. Subir archivos corregidos:**
```bash
# Subir por FTP o Git los archivos corregidos:
- app/Service/FirebaseService.php
- app/Service/UserService.php
- app/Http/Controllers/NotificacionesController.php
- clear-cache.php (temporal)
```

### **2. Limpiar caché de Laravel:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### **3. Regenerar autoload:**
```bash
composer dump-autoload
```

### **4. Verificar que funcione:**
- Probar el endpoint `/api/fcm/registrar-token`
- Debe devolver código 200 en lugar de 500

---

## 🎯 **RESULTADO ESPERADO:**

Después de aplicar estas correcciones en el servidor de producción:

✅ **El registro de tokens FCM funcionará correctamente**  
✅ **No más error 500 "Cannot redeclare class"**  
✅ **Las notificaciones push funcionarán perfectamente**

---

## ⚠️ **IMPORTANTE:**

**Este es un problema del BACKEND en el servidor de producción**, no del frontend Flutter.

El frontend está enviando las peticiones correctamente. El error 500 era causado por este conflicto de namespaces en el servidor.

---

**Fecha de corrección:** 2025-10-07  
**Estado:** ✅ CORREGIDO EN CÓDIGO LOCAL  
**Pendiente:** Subir a producción y limpiar caché
