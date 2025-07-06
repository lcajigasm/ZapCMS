<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Auth\Notifications\ResetPassword as BaseResetPasswordNotification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Notificación ResetPasswordNotification - Restablecimiento de contraseña
 * 
 * Esta notificación personalizada extiende la funcionalidad base de Laravel
 * para el restablecimiento de contraseñas, añadiendo soporte multiidioma
 * completo y procesamiento en cola para mejorar el rendimiento. Se envía
 * cuando un usuario solicita restablecer su contraseña olvidada.
 * 
 * Funcionalidades principales:
 * - Restablecimiento seguro de contraseñas con token temporal
 * - Soporte multiidioma completo con traducciones personalizadas
 * - Procesamiento en cola para mejorar rendimiento
 * - Enlace seguro con expiración configurable
 * - Mensajes personalizados según configuración de la aplicación
 * - Integración con sistema de autenticación de Laravel
 * - Información clara de expiración del token
 * 
 * Características técnicas:
 * - Extiende Illuminate\Auth\Notifications\ResetPassword
 * - Implementa ShouldQueue para procesamiento en cola
 * - Utiliza trait Queueable para gestión de colas
 * - Configuración de expiración desde config/auth.php
 * - Traducciones desde archivos de idioma personalizados
 * - Sobrescribe buildMailMessage() para personalización
 * 
 * Seguridad implementada:
 * - Token único y temporal para cada solicitud
 * - Expiración configurable del token
 * - Enlace vinculado a usuario específico
 * - Verificación de token en controlador
 * - Invalidación automática tras uso
 * 
 * Casos de uso:
 * - Usuario olvidó su contraseña
 * - Solicitud de restablecimiento desde login
 * - Recuperación de acceso a cuenta
 * - Gestión de seguridad de cuentas
 * - Proceso de recuperación automatizado
 * 
 * @package App\Notifications
 * @author Luis Cajigas
 * @version 1.0
 */
class ResetPasswordNotification extends BaseResetPasswordNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Construye el mensaje de email para la notificación de restablecimiento.
     * 
     * Sobrescribe el método base para proporcionar mensajes personalizados
     * con soporte multiidioma completo. Utiliza las traducciones configuradas
     * en los archivos de idioma y aplica la configuración de expiración
     * del token desde la configuración de autenticación.
     * 
     * Características del email:
     * - Asunto personalizado traducido
     * - Saludo personalizado
     * - Instrucciones claras para el usuario
     * - Enlace de acción para restablecer contraseña
     * - Información de expiración del token
     * - Advertencia de seguridad
     * - Firma personalizada con nombre de la aplicación
     *
     * @param string $url URL segura para restablecer la contraseña
     * @return \Illuminate\Notifications\Messages\MailMessage Email formateado
     */
    protected function buildMailMessage($url)
    {
        $expire = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');
        
        return (new MailMessage)
            ->subject(__('mail.reset_password.subject'))
            ->greeting(__('mail.reset_password.greeting'))
            ->line(__('mail.reset_password.line1'))
            ->action(__('mail.reset_password.action'), $url)
            ->line(__('mail.reset_password.line2', ['count' => $expire]))
            ->line(__('mail.reset_password.line3'))
            ->salutation(__(
                \Illuminate\Support\Str::replace(
                    ':app', 
                    config('app.name'), 
                    __('mail.reset_password.salutation')
                )
            ));
    }
}
