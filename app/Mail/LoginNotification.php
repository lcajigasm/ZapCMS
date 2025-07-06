<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Clase Mail LoginNotification - Email de notificación de inicio de sesión
 * 
 * Esta clase genera y envía emails de notificación de seguridad cuando un
 * usuario inicia sesión en el sistema. Incluye información detallada sobre
 * el dispositivo, navegador, ubicación y timestamp del acceso para propósitos
 * de auditoría y detección de accesos no autorizados.
 * 
 * Funcionalidades principales:
 * - Notificación automática por email en cada login
 * - Información detallada del dispositivo y navegador
 * - Datos de ubicación y timestamp del acceso
 * - Soporte multiidioma para asunto y contenido
 * - Integración con sistema de plantillas Blade
 * - Datos estructurados para análisis de seguridad
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Utiliza traits Queueable y SerializesModels
 * - Constructor con promoted properties para PHP 8+
 * - Configuración de envelope y content separados
 * - Vista personalizada para el contenido del email
 * - Asunto traducible mediante sistema de localización
 * 
 * Información incluida en el email:
 * - Datos del usuario (nombre, email)
 * - Dirección IP del acceso
 * - User agent completo del navegador
 * - Timestamp preciso del login
 * - Información del dispositivo (tipo, SO, navegador)
 * - Datos de ubicación (cuando disponibles)
 * 
 * Casos de uso:
 * - Alertas de seguridad por accesos sospechosos
 * - Auditoría de accesos administrativos
 * - Notificaciones de acceso desde nuevos dispositivos
 * - Compliance con políticas de seguridad
 * - Detección temprana de cuentas comprometidas
 * 
 * @package App\Mail
 * @author Luis Cajigas
 * @version 1.0
 */
class LoginNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Crea una nueva instancia del mensaje de notificación de login.
     * 
     * Constructor que inicializa el email con los datos del usuario y
     * la información completa del acceso. Utiliza promoted properties
     * de PHP 8+ para una sintaxis más limpia y eficiente.
     * 
     * @param User $user Usuario que ha iniciado sesión
     * @param array $loginData Datos completos del acceso (IP, dispositivo, etc.)
     */
    public function __construct(
        public User $user,
        public array $loginData
    ) {}

    /**
     * Obtiene la configuración del sobre del mensaje.
     * 
     * Define la configuración básica del email incluyendo el asunto
     * traducible. El asunto se obtiene del sistema de localización
     * para soporte multiidioma completo.
     * 
     * @return Envelope Configuración del sobre del email
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.login_notification.subject'),
        );
    }

    /**
     * Obtiene la definición del contenido del mensaje.
     * 
     * Especifica la vista Blade que se utilizará para renderizar
     * el contenido del email. La vista tiene acceso a las propiedades
     * públicas $user y $loginData para mostrar toda la información.
     * 
     * @return Content Configuración del contenido del email
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.login-notification',
        );
    }
}
