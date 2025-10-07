<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class FirebaseService
{
    private $projectId;
    private $credentialsPath;
    private $serviceAccount;

    public function __construct()
    {
        $this->projectId = config('firebase.fcm.project_id');
        $this->credentialsPath = config('firebase.admin_sdk.credentials_path');
        $this->loadServiceAccount();
    }

    /**
     * Cargar credenciales de cuenta de servicio
     */
    private function loadServiceAccount()
    {
        try {
            if (!file_exists($this->credentialsPath)) {
                throw new Exception('Archivo de credenciales no encontrado: ' . $this->credentialsPath);
            }
            
            $this->serviceAccount = json_decode(file_get_contents($this->credentialsPath), true);
            
            if (!$this->serviceAccount) {
                throw new Exception('Error al decodificar credenciales de servicio');
            }
        } catch (Exception $e) {
            Log::error('Error cargando credenciales Firebase', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Generar token de acceso JWT
     */
    private function generateAccessToken()
    {
        try {
            $now = time();
            $payload = [
                'iss' => $this->serviceAccount['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $now,
                'exp' => $now + 3600 // 1 hora
            ];

            $jwt = JWT::encode($payload, $this->serviceAccount['private_key'], 'RS256');

            // Intercambiar JWT por token de acceso
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['access_token'];
            } else {
                throw new Exception('Error obteniendo token de acceso: ' . $response->body());
            }
        } catch (Exception $e) {
            Log::error('Error generando token de acceso', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Enviar notificación a uno o múltiples dispositivos usando FCM v1
     */
    public function enviarNotificacion($tokens, $titulo, $mensaje, $data = [])
    {
        try {
            // Si es un solo token, convertir a array
            if (is_string($tokens)) {
                $tokens = [$tokens];
            }

            // Filtrar tokens válidos
            $tokens = array_filter($tokens, function($token) {
                return !empty($token);
            });

            if (empty($tokens)) {
                throw new Exception('No hay tokens válidos para enviar notificación');
            }

            $accessToken = $this->generateAccessToken();
            $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";
            
            $successCount = 0;
            $failureCount = 0;
            $errors = [];

            // Enviar notificación a cada token individualmente (API v1 requiere esto)
            foreach ($tokens as $token) {
                try {
                    $payload = [
                        'message' => [
                            'token' => $token,
                            'notification' => [
                                'title' => $titulo,
                                'body' => $mensaje
                            ],
                            'data' => array_merge([
                                'tipo' => 'general',
                                'timestamp' => now()->toISOString()
                            ], array_map('strval', $data)),
                            'android' => [
                                'notification' => [
                                    'icon' => 'ic_notification',
                                    'sound' => 'default',
                                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
                                ]
                            ]
                        ]
                    ];

                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . $accessToken,
                        'Content-Type' => 'application/json'
                    ])->post($url, $payload);

                    if ($response->successful()) {
                        $successCount++;
                    } else {
                        $failureCount++;
                        $responseBody = $response->json();
                        $errorMessage = $responseBody['error']['message'] ?? 'Error desconocido';
                        
                        Log::error('Error FCM v1 detallado', [
                            'status_code' => $response->status(),
                            'response_body' => $responseBody,
                            'token_preview' => substr($token, 0, 20) . '...'
                        ]);
                        
                        $errors[] = [
                            'token' => substr($token, 0, 20) . '...',
                            'error' => $errorMessage,
                            'status_code' => $response->status()
                        ];
                    }
                } catch (Exception $e) {
                    $failureCount++;
                    $errors[] = [
                        'token' => substr($token, 0, 20) . '...',
                        'error' => $e->getMessage()
                    ];
                }
            }

            Log::info('Notificación FCM v1 enviada', [
                'success_count' => $successCount,
                'failure_count' => $failureCount,
                'titulo' => $titulo,
                'errors' => $errors
            ]);

            return [
                'success' => $successCount > 0,
                'data' => [
                    'success' => $successCount,
                    'failure' => $failureCount,
                    'errors' => $errors
                ],
                'message' => "Notificación enviada. Éxitos: {$successCount}, Fallos: {$failureCount}"
            ];

        } catch (Exception $e) {
            Log::error('Error enviando notificación FCM v1', [
                'error' => $e->getMessage(),
                'titulo' => $titulo,
                'tokens_count' => count($tokens ?? [])
            ]);

            return [
                'success' => false,
                'message' => 'Error enviando notificación: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Enviar notificación de cumpleaños
     */
    public function enviarNotificacionCumpleanos($usuario)
    {
        if (empty($usuario->fcm_token)) {
            return [
                'success' => false,
                'message' => 'Usuario no tiene token FCM registrado'
            ];
        }

        $nombre = explode(' ', $usuario->nombre)[0]; // Solo primer nombre
        $titulo = "🎉 ¡Feliz Cumpleaños {$nombre}! 🎂";
        $mensaje = "¡Que pases un día súper hermoso con tu familia! 🎈✨";

        return $this->enviarNotificacion(
            $usuario->fcm_token,
            $titulo,
            $mensaje,
            [
                'tipo' => 'cumpleanos',
                'user_id' => $usuario->id
            ]
        );
    }

    /**
     * Validar configuración FCM v1
     */
    public function validarConfiguracion()
    {
        return !empty($this->projectId) && 
               !empty($this->credentialsPath) && 
               file_exists($this->credentialsPath) &&
               !empty($this->serviceAccount);
    }
}
