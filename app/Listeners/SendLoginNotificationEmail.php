<?php

declare(strict_types=1);

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Mail\LoginNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

/**
 * Listener SendLoginNotificationEmail - Notificaciones de seguridad por login
 * 
 * Este listener se ejecuta automáticamente cuando un usuario inicia sesión
 * en el sistema, enviando una notificación por email con información detallada
 * del acceso para propósitos de seguridad y auditoría. Incluye análisis
 * completo del dispositivo, navegador y ubicación del acceso.
 * 
 * Funcionalidades principales:
 * - Envío automático de notificaciones de login por email
 * - Análisis detallado del user agent para identificar dispositivos
 * - Detección de tipo de dispositivo (móvil, tablet, escritorio)
 * - Identificación de navegador y sistema operativo
 * - Información de geolocalización básica por IP
 * - Timestamp preciso del acceso para auditoría
 * - Soporte para entornos locales de desarrollo
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Envío inmediato de emails sin colas para notificaciones críticas
 * - Parsing robusto de user agents con expresiones regulares
 * - Detección inteligente de dispositivos móviles y tablets
 * - Manejo de IPs locales para entornos de desarrollo
 * - Integración con sistema de localización de Laravel
 * 
 * Información incluida en notificaciones:
 * - Dirección IP del acceso
 * - User agent completo del navegador
 * - Timestamp preciso del login
 * - Tipo de dispositivo utilizado
 * - Sistema operativo y versión
 * - Navegador y versión
 * - Información de ubicación (cuando disponible)
 * 
 * Casos de uso:
 * - Alertas de seguridad por accesos no autorizados
 * - Auditoría de accesos administrativos
 * - Detección de accesos desde dispositivos desconocidos
 * - Monitoreo de patrones de acceso sospechosos
 * - Compliance con políticas de seguridad corporativa
 * 
 * @package App\Listeners
 * @author Luis Cajigas
 * @version 1.0
 */
class SendLoginNotificationEmail
{
    /**
     * Maneja el evento de inicio de sesión enviando notificación por email.
     * 
     * Se ejecuta automáticamente cuando se dispara el evento Login de Laravel.
     * Recopila información completa del acceso incluyendo datos del dispositivo,
     * navegador, IP y timestamp, luego envía un email de notificación inmediato
     * al usuario para alertar sobre el acceso a su cuenta.
     * 
     * Proceso de notificación:
     * 1. Extraer información del usuario y request
     * 2. Recopilar datos técnicos del acceso (IP, user agent, timestamp)
     * 3. Analizar dispositivo y navegador utilizado
     * 4. Obtener información de ubicación por IP
     * 5. Enviar email inmediato con toda la información
     * 
     * @param Login $event Evento de login con información del usuario
     * @return void
     */
    public function handle(Login $event): void
    {
        // No enviar notificaciones durante tests para evitar errores
        if (app()->environment('testing')) {
            return;
        }
        
        $user = $event->user;
        $request = request();
        
        // Recopilar datos completos del login para la notificación
        $loginData = [
            'ip_address' => $request->ip(),                         // IP del cliente
            'user_agent' => $request->userAgent(),                  // User agent completo
            'timestamp' => now()->format('Y-m-d H:i:s'),           // Timestamp formateado
            'device_info' => $this->getDeviceInfo($request->userAgent()), // Análisis de dispositivo
            'location' => $this->getLocationInfo($request->ip()),   // Información de ubicación
        ];
        
        // Enviar email inmediatamente sin usar colas para notificaciones críticas de seguridad
        try {
            Mail::to($user->email)->send(new LoginNotification($user, $loginData));
        } catch (\Exception $e) {
            // Log del error pero continuar con el login normalmente
            Log::warning('No se pudo enviar email de notificación de login', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
                'ip_address' => $loginData['ip_address'] ?? null,
            ]);
        }
    }
    
    /**
     * Obtiene información detallada del dispositivo a partir del user agent.
     * 
     * Analiza el user agent del navegador para extraer información sobre
     * el dispositivo utilizado, incluyendo tipo de dispositivo, sistema
     * operativo, navegador y versiones. Esta información es crucial para
     * identificar accesos desde dispositivos desconocidos.
     *
     * @param string|null $userAgent User agent del navegador del cliente
     * @return array<string, mixed> Información estructurada del dispositivo
     */
    private function getDeviceInfo(?string $userAgent): array
    {
        if (!$userAgent) {
            return ['unknown' => true];
        }
        
        // Análisis completo del user agent para extraer información técnica
        $browserInfo = $this->parseUserAgent($userAgent);
        
        return [
            'device_type' => $this->getDeviceType($userAgent),      // Tipo: móvil, tablet, escritorio
            'os' => $browserInfo['os'] ?? __('mail.login_notification.unknown'),           // Sistema operativo
            'browser' => $browserInfo['browser'] ?? __('mail.login_notification.unknown'), // Navegador
            'browser_version' => $browserInfo['version'] ?? '',     // Versión del navegador
        ];
    }
    
    /**
     * Determina el tipo de dispositivo a partir del user agent.
     * 
     * Analiza el user agent para clasificar el dispositivo en categorías
     * principales: móvil, tablet o escritorio. Esta clasificación ayuda
     * a identificar patrones de acceso y posibles accesos sospechosos.
     *
     * @param string $userAgent User agent del navegador
     * @return string Tipo de dispositivo localizado
     */
    private function getDeviceType(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        
        // Detectar dispositivos móviles
        if (str_contains($userAgent, 'mobile') || str_contains($userAgent, 'android') || str_contains($userAgent, 'iphone')) {
            return __('mail.login_notification.mobile');
        }
        
        // Detectar tablets
        if (str_contains($userAgent, 'tablet') || str_contains($userAgent, 'ipad')) {
            return __('mail.login_notification.tablet');
        }
        
        // Por defecto, asumir dispositivo de escritorio
        return __('mail.login_notification.desktop');
    }
    
    /**
     * Analiza el user agent para obtener información del navegador y sistema operativo.
     * 
     * Utiliza expresiones regulares para extraer información específica sobre
     * el navegador utilizado y el sistema operativo. Esta información es
     * fundamental para la identificación de dispositivos en notificaciones
     * de seguridad.
     *
     * @param string $userAgent User agent completo del navegador
     * @return array<string, string> Información del navegador y SO
     */
    private function parseUserAgent(string $userAgent): array
    {
        $browser = '';
        $version = '';
        $os = '';
        
        // Detectar sistema operativo mediante patrones de user agent
        if (preg_match('/windows|win32/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iphone|ipad/i', $userAgent)) {
            $os = 'iOS';
        }
        
        // Detectar navegador y extraer versión
        if (preg_match('/MSIE|Trident/i', $userAgent)) {
            $browser = 'Internet Explorer';
            $version = $this->getBrowserVersion($userAgent, 'MSIE|rv:');
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
            $version = $this->getBrowserVersion($userAgent, 'Firefox');
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Chrome';
            $version = $this->getBrowserVersion($userAgent, 'Chrome');
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Safari';
            $version = $this->getBrowserVersion($userAgent, 'Version');
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $browser = 'Edge';
            $version = $this->getBrowserVersion($userAgent, 'Edge');
        }
        
        return [
            'browser' => $browser,
            'version' => $version,
            'os' => $os,
        ];
    }
    
    /**
     * Extrae la versión del navegador del user agent.
     * 
     * Utiliza expresiones regulares para extraer el número de versión
     * específico del navegador identificado. Esta información ayuda a
     * identificar navegadores desactualizados o versiones específicas.
     *
     * @param string $userAgent User agent completo
     * @param string $pattern Patrón regex para el navegador específico
     * @return string Versión del navegador o cadena vacía si no se encuentra
     */
    private function getBrowserVersion(string $userAgent, string $pattern): string
    {
        $matches = [];
        
        if (preg_match('/' . $pattern . '[\/\s]([\d.]+)/i', $userAgent, $matches)) {
            return $matches[1];
        }
        
        return '';
    }
    
    /**
     * Obtiene información de localización a partir de la dirección IP.
     * 
     * Proporciona información básica de ubicación basada en la IP del cliente.
     * Maneja especialmente las IPs locales para entornos de desarrollo.
     * En producción, esto se puede extender con servicios de geolocalización.
     * 
     * TODO: Integrar servicio de geolocalización como ipinfo.io o GeoIP
     * para obtener información más detallada de país, ciudad y región.
     *
     * @param string|null $ip Dirección IP del cliente
     * @return array<string, mixed> Información de ubicación disponible
     */
    private function getLocationInfo(?string $ip): array
    {
        // Manejar IPs locales y de desarrollo
        if (!$ip || $ip === '127.0.0.1' || $ip === '::1') {
            return [
                'country' => __('mail.login_notification.local_environment'),
                'city' => __('mail.login_notification.local_environment'),
                'is_local' => true,
            ];
        }
        
        // En una implementación real, aquí se integraría un servicio de geolocalización
        // como ipinfo.io, GeoIP, etc. Por ahora, solo devolvemos la IP.
        return [
            'ip' => $ip,
            'is_local' => false,
        ];
    }
}
