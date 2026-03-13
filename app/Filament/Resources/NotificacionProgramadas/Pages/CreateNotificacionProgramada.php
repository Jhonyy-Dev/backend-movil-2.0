<?php

namespace App\Filament\Resources\NotificacionProgramadas\Pages;

use App\Filament\Resources\NotificacionProgramadas\NotificacionProgramadaResource;
use App\Models\User;
use App\Service\FirebaseService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateNotificacionProgramada extends CreateRecord
{
    protected static string $resource = NotificacionProgramadaResource::class;

    protected function afterCreate(): void
    {
        try {
            // Obtener el registro recién creado
            $notificacion = $this->record;
            
            // Filament ya sincroniza la relación automáticamente
            // Refrescar el modelo para asegurarnos de tener los datos más recientes
            $notificacion->refresh();
            
            // Obtener los IDs de usuarios asociados
            $usuariosIds = $notificacion->usuarios()->pluck('users.id')->toArray();
            
            // Log para debugging
            Log::info('AfterCreate - Notificación creada', [
                'notificacion_id' => $notificacion->id,
                'usuarios_ids' => $usuariosIds,
                'titulo' => $notificacion->titulo
            ]);
            
            // Verificar que tenemos usuarios
            if (!empty($usuariosIds)) {
                
                // Obtener los usuarios con sus tokens FCM
                $usuarios = User::whereIn('id', $usuariosIds)
                    ->whereNotNull('fcm_token')
                    ->get();
                
                if ($usuarios->isEmpty()) {
                    Notification::make()
                        ->warning()
                        ->title('⚠️ Sin tokens FCM')
                        ->body('Ninguno de los usuarios seleccionados tiene token FCM registrado.')
                        ->send();
                    return;
                }
                
                // Extraer tokens FCM
                $tokens = $usuarios->pluck('fcm_token')->filter()->toArray();
                
                if (empty($tokens)) {
                    Notification::make()
                        ->warning()
                        ->title('⚠️ Sin tokens válidos')
                        ->body('No se encontraron tokens FCM válidos para enviar la notificación.')
                        ->send();
                    return;
                }
                
                // Enviar notificación usando FirebaseService
                $firebaseService = new FirebaseService();
                $resultado = $firebaseService->enviarNotificacion(
                    $tokens,
                    $notificacion->titulo,
                    $notificacion->mensaje,
                    [
                        'notificacion_id' => $notificacion->id,
                        'tipo' => 'general'
                    ]
                );
                
                // Mostrar resultado
                if ($resultado['success']) {
                    $successCount = $resultado['data']['success'] ?? 0;
                    $failureCount = $resultado['data']['failure'] ?? 0;
                    
                    Notification::make()
                        ->success()
                        ->title('✅ Notificación enviada')
                        ->body("Enviada exitosamente a {$successCount} usuario(s). Fallos: {$failureCount}")
                        ->send();
                    
                    Log::info('Notificación programada enviada exitosamente', [
                        'notificacion_id' => $notificacion->id,
                        'titulo' => $notificacion->titulo,
                        'usuarios_count' => count($tokens),
                        'success' => $successCount,
                        'failures' => $failureCount
                    ]);
                } else {
                    Notification::make()
                        ->danger()
                        ->title('❌ Error al enviar')
                        ->body($resultado['message'] ?? 'Error desconocido al enviar notificación')
                        ->send();
                    
                    Log::error('Error enviando notificación programada', [
                        'notificacion_id' => $notificacion->id,
                        'error' => $resultado['message'] ?? 'Error desconocido'
                    ]);
                }
            } else {
                Notification::make()
                    ->warning()
                    ->title('⚠️ Sin usuarios seleccionados')
                    ->body('No se seleccionaron usuarios para enviar la notificación.')
                    ->send();
            }
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('❌ Error crítico')
                ->body('Error al procesar la notificación: ' . $e->getMessage())
                ->send();
            
            Log::error('Error crítico en afterCreate notificación', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                        ->label('Enviar'),

            $this->getCancelFormAction(),
        ];
    }

}
