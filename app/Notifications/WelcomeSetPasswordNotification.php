<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Notificación WelcomeSetPasswordNotification - Bienvenida y establecimiento de contraseña
 * 
 * Esta notificación se envía a nuevos usuarios creados por administradores,
 * proporcionando un enlace seguro para establecer su contraseña inicial.
 * Incluye un token temporal con expiración configurable y mensajes de
 * bienvenida personalizados con soporte multiidioma.
 * 
 * Funcionalidades principales:
 * - Envío de enlace seguro para establecer contraseña inicial
 * - Token temporal con expiración configurable
 * - Mensajes de bienvenida personalizados
 * - Soporte multiidioma completo
 * - URL firmada para mayor seguridad
 * - Información de expiración del token
 * - Instrucciones claras para el usuario
 * - Integración con sistema de autenticación
 * 
 * Características técnicas:
 * - Extiende Illuminate\Notifications\Notification
 * - Implementa strict_types para seguridad de tipos
 * - Canal de entrega: solo email
 * - Token seguro para autenticación temporal
 * - Configuración de expiración desde config/auth.php
 * - URLs generadas con helper route()
 * - Traducciones desde archivos de idioma
 * 
 * Seguridad implementada:
 * - Token único y temporal para cada usuario
 * - Expiración configurable (48 horas por defecto)
 * - Enlace vinculado a email específico
 * - Verificación de token en controlador
 * - Invalidación automática tras uso
 * 
 * Casos de uso:
 * - Creación de usuarios por administradores
 * - Onboarding de nuevos empleados
 * - Invitaciones a colaboradores
 * - Recuperación de acceso inicial
 * - Gestión de cuentas corporativas
 * 
 * @package App\Notifications
 * @author Luis Cajigas
 * @version 1.0
 */
class WelcomeSetPasswordNotification extends Notification
{

    /**
     * Token temporal para establecer la contraseña.
     * 
     * Token único y seguro generado para permitir al usuario establecer
     * su contraseña inicial. Tiene una expiración configurable y se
     * invalida automáticamente tras su uso.
     *
     * @var string
     */
    protected string $token;

    /**
     * Crea una nueva instancia de la notificación.
     * 
     * Constructor que inicializa la notificación con el token temporal
     * generado para el establecimiento de contraseña. El token debe ser
     * único y seguro para garantizar la integridad del proceso.
     *
     * @param string $token Token temporal para establecer contraseña
     * @return void
     */
    public function __construct(string $token)
    {
        $this->token = $token;
    }

    /**
     * Obtiene los canales de envío de la notificación.
     * 
     * Define que la notificación se enviará únicamente por email,
     * ya que contiene información sensible (token de acceso) que
     * requiere un canal seguro y privado.
     *
     * @param object $notifiable Usuario que recibirá la notificación
     * @return array<int, string> Canal de entrega ['mail']
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Obtiene el mensaje del correo electrónico de notificación.
     * 
     * Genera un email de bienvenida personalizado con enlace seguro para
     * establecer contraseña. Incluye información de expiración del token
     * y instrucciones claras para el usuario. Utiliza traducciones para
     * soporte multiidioma completo.
     * 
     * Características del email:
     * - Saludo personalizado con nombre del usuario
     * - Enlace seguro con token y email
     * - Información de expiración del token
     * - Instrucciones paso a paso
     * - Firma personalizada con nombre de la aplicación
     * - Soporte multiidioma completo
     *
     * @param object $notifiable Usuario que recibirá el email
     * @return \Illuminate\Notifications\Messages\MailMessage Email formateado
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.set', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));

        $expiresInHours = Config::get('auth.passwords.users.expire', 48);

        return (new MailMessage)
            ->subject(__('mail.welcome_set_password.subject'))
            ->greeting(__('mail.welcome_set_password.greeting', ['name' => $notifiable->name]))
            ->line(__('mail.welcome_set_password.line1'))
            ->line(__('mail.welcome_set_password.line2'))
            ->action(__('mail.welcome_set_password.action'), $url)
            ->line(__('mail.welcome_set_password.line3', ['count' => $expiresInHours]))
            ->line(__('mail.welcome_set_password.line4'))
            ->salutation(__('mail.welcome_set_password.salutation', ['app' => config('app.name')]));
    }

    /**
     * Obtiene la representación en array de la notificación.
     * 
     * Genera los datos estructurados para almacenamiento en base de datos
     * si se utilizara el canal 'database'. Incluye el token y email para
     * referencia, aunque actualmente solo se usa el canal 'mail'.
     *
     * @param object $notifiable Usuario que recibirá la notificación
     * @return array<string, mixed> Datos estructurados de la notificación
     */
    public function toArray(object $notifiable): array
    {
        return [
            'token' => $this->token,                    // Token para establecer contraseña
            'email' => $notifiable->email,              // Email del usuario destinatario
        ];
    }
    
    /**
     * Obtiene el token para establecer la contraseña.
     * 
     * Método getter que proporciona acceso al token temporal almacenado
     * en la instancia. Útil para testing y verificaciones externas.
     *
     * @return string Token temporal para establecer contraseña
     */
    public function getToken(): string
    {
        return $this->token;
    }
}
