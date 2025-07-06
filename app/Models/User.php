<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\WelcomeSetPasswordNotification;

/**
 * Modelo User - Representa a los usuarios del sistema CMS
 * 
 * Este modelo gestiona toda la información relacionada con los usuarios del sistema,
 * incluyendo autenticación, autorización, gestión de avatares y configuraciones personales.
 * Extiende de Authenticatable para proporcionar funcionalidades de autenticación de Laravel.
 * 
 * Características principales:
 * - Autenticación con email y contraseña
 * - Soporte para autenticación de dos factores (2FA) con Google Authenticator
 * - Sistema de roles simplificado (admin/usuario regular)
 * - Gestión de avatares con fallback a avatares generados automáticamente
 * - Soporte para múltiples idiomas (localización)
 * - Tokens para establecimiento de contraseñas en nuevos usuarios
 * - Notificaciones personalizadas para reset de contraseña y bienvenida
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Los atributos que son asignables masivamente.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando una capa de seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',                              // Nombre completo del usuario
        'email',                             // Email único para autenticación
        'password',                          // Contraseña hasheada
        'avatar',                            // Ruta del archivo de avatar personalizado
        'is_admin',                          // Flag booleano para permisos de administrador
        'preferred_locale',                  // Idioma preferido del usuario (es, en, etc.)
        'google2fa_secret',                  // Clave secreta para Google 2FA
        'google2fa_enabled',                 // Flag para activar/desactivar 2FA
        'two_factor_active',                 // Flag general para autenticación de dos factores
        'password_set_token',                // Token temporal para establecer contraseña inicial
        'password_set_token_expires_at',     // Fecha de expiración del token de contraseña
    ];

    /**
     * Envía la notificación de restablecimiento de contraseña.
     * 
     * Personaliza el envío de notificaciones de reset de contraseña
     * estableciendo el idioma preferido del usuario antes del envío.
     * Esto asegura que la notificación se envíe en el idioma correcto.
     *
     * @param  string  $token Token de restablecimiento generado por Laravel
     * @return void
     */
    public function sendPasswordResetNotification($token): void
    {
        // Establecer el idioma para la notificación basado en la preferencia del usuario
        if ($this->preferred_locale) {
            App::setLocale($this->preferred_locale);
        }
        
        // Enviar la notificación personalizada de reset de contraseña
        $this->notify(new ResetPasswordNotification($token));
    }
    
    /**
     * Envía la notificación de bienvenida con un enlace para establecer la contraseña.
     * 
     * Utilizado cuando se crea un nuevo usuario desde el panel de administración.
     * El usuario recibe un email con un enlace para establecer su contraseña inicial.
     * La notificación se envía en el idioma preferido del usuario.
     *
     * @param  string  $token Token temporal para establecer la contraseña
     * @return void
     */
    public function sendWelcomeSetPasswordNotification(string $token): void
    {
        // Establecer el idioma para la notificación basado en la preferencia del usuario
        if ($this->preferred_locale) {
            App::setLocale($this->preferred_locale);
        }
        
        // Enviar la notificación de bienvenida con enlace para establecer contraseña
        $this->notify(new WelcomeSetPasswordNotification($token));
    }

    /**
     * Los atributos que deben ocultarse para la serialización.
     * 
     * Estos campos nunca se incluirán cuando el modelo se convierta a array o JSON,
     * proporcionando seguridad al ocultar información sensible como contraseñas y tokens.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',        // Contraseña hasheada - nunca debe exponerse
        'remember_token',  // Token de "recordarme" - información sensible de sesión
    ];

    /**
     * Los atributos que deben ser convertidos.
     * 
     * Define cómo ciertos atributos deben ser convertidos automáticamente
     * cuando se accede a ellos o se serializan. Esto asegura tipos de datos
     * consistentes y manejo automático de fechas y booleanos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',           // Fecha de verificación de email
        'password' => 'hashed',                      // Auto-hash de contraseñas
        'google2fa_enabled' => 'boolean',            // Conversión a booleano para 2FA
        'two_factor_active' => 'boolean',            // Conversión a booleano para 2FA general
        'is_admin' => 'boolean',                     // Conversión a booleano para rol admin
        'password_set_token_expires_at' => 'datetime', // Fecha de expiración del token
    ];
    
    /**
     * Obtiene la URL del avatar del usuario.
     * 
     * Proporciona una URL completa para mostrar el avatar del usuario.
     * Si el usuario no tiene un avatar personalizado, devuelve un avatar
     * generado automáticamente basado en sus iniciales.
     * 
     * @return string URL completa del avatar (personalizado o generado)
     */
    public function getAvatarUrl(): string
    {
        // Si el usuario tiene un avatar personalizado subido, usar ese
        if ($this->avatar) {
            return Storage::url($this->avatar);
        }
        
        // Si no tiene avatar personalizado, generar uno por defecto con iniciales
        return $this->getDefaultAvatarUrl();
    }
    
    /**
     * Genera una URL para un avatar por defecto basado en las iniciales.
     * 
     * Crea un avatar automático usando un servicio externo (ui-avatars.com)
     * que genera una imagen circular con las iniciales del usuario sobre
     * un fondo de color consistente basado en su ID.
     * 
     * Nota de implementación: Se utiliza un servicio externo en lugar de
     * generación local para evitar dependencias adicionales de librerías
     * de procesamiento de imágenes y mantener la simplicidad del proyecto.
     *
     * @return string URL del avatar generado automáticamente
     */
    public function getDefaultAvatarUrl(): string
    {
        $initials = $this->getInitials();
        $backgroundColor = $this->getAvatarBackgroundColor();
        
        // Generar avatar usando servicio externo con parámetros personalizados
        return "https://ui-avatars.com/api/?name=" . urlencode($initials) . 
               "&background=" . $backgroundColor . 
               "&color=ffffff&size=200&font-size=0.6";
    }
    
    /**
     * Obtiene las iniciales del nombre del usuario.
     * 
     * Extrae las primeras letras del nombre y apellido del usuario
     * para crear iniciales que se usarán en el avatar generado.
     * Maneja casos edge como nombres vacíos o con espacios extra.
     *
     * @return string Iniciales del usuario (máximo 2 caracteres)
     */
    public function getInitials(): string
    {
        $nameParts = explode(' ', trim($this->name));
        $initials = '';
        
        // Tomar máximo las primeras 2 partes del nombre para las iniciales
        foreach (array_slice($nameParts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        
        // Fallback a 'U' si no se pueden extraer iniciales
        return $initials ?: 'U';
    }
    
    /**
     * Genera un color de fondo consistente basado en el ID del usuario.
     * 
     * Utiliza el ID del usuario para seleccionar un color de una paleta predefinida,
     * asegurando que cada usuario tenga siempre el mismo color de fondo en su avatar.
     * Los colores están seleccionados para tener buen contraste con texto blanco.
     *
     * @return string Color hexadecimal sin el prefijo # (ej: '3b82f6')
     */
    private function getAvatarBackgroundColor(): string
    {
        // Paleta de colores cuidadosamente seleccionada para avatares
        $colors = [
            '3b82f6', // Azul
            '10b981', // Verde esmeralda
            'f59e0b', // Ámbar
            'ef4444', // Rojo
            '8b5cf6', // Violeta
            '06b6d4', // Cian
            'f97316', // Naranja
            'ec4899', // Rosa
            '84cc16', // Lima
            '6366f1'  // Índigo
        ];
        
        // Usar módulo para asegurar consistencia del color por usuario
        return $colors[$this->id % count($colors)];
    }
    
    /**
     * Verifica si el usuario es administrador.
     * 
     * Método de conveniencia para verificar si el usuario tiene permisos de administrador.
     * Este método se utiliza principalmente para el control de acceso a funcionalidades
     * administrativas como el visualizador de logs del sistema.
     *
     * @return bool True si el usuario es administrador, false en caso contrario
     */
    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }
    
    /**
     * Verifica si el usuario tiene un rol específico.
     * 
     * Sistema de roles simplificado que actualmente solo maneja
     * la distinción entre administradores y usuarios regulares.
     * 
     * Esta implementación simple es adecuada para las necesidades actuales
     * del CMS, donde solo se requiere distinguir entre usuarios administradores
     * y regulares. Un sistema más complejo de roles añadiría complejidad
     * innecesaria para el alcance actual del proyecto.
     *
     * @param string $role Nombre del rol a verificar ('admin' es el único soportado actualmente)
     * @return bool True si el usuario tiene el rol especificado, false en caso contrario
     */
    public function hasRole(string $role): bool
    {
        // En este sistema simplificado, solo verificamos el rol de administrador
        return $role === 'admin' && $this->is_admin;
    }
}
