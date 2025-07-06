<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Modelo Commenter - Representa a los comentaristas del sistema de blog
 * 
 * Este modelo gestiona la información de los usuarios que comentan en el blog
 * pero que no están registrados como usuarios completos del sistema. Proporciona
 * un sistema de verificación de email y gestión de identidad para comentaristas.
 * 
 * Funcionalidades principales:
 * - Gestión de comentaristas no registrados
 * - Sistema de verificación de email con tokens
 * - Integración con Gravatar para avatares
 * - Soft deletes para preservar historial
 * - Tracking de IP y user agent para seguridad
 * - Relación con comentarios del sistema
 * 
 * Características técnicas:
 * - Utiliza SoftDeletes para eliminación suave
 * - Sistema de tokens para verificación de email
 * - Integración automática con Gravatar
 * - Campos ocultos para seguridad (tokens)
 * - Conversión automática de timestamps
 * - Soporte para factory en testing
 * 
 * Campos principales:
 * - name: Nombre del comentarista
 * - email: Email del comentarista (para notificaciones)
 * - website: Sitio web opcional del comentarista
 * - ip_address: IP desde donde comenta (seguridad)
 * - user_agent: Navegador utilizado (análisis)
 * - token: Token de verificación de email
 * - email_verified_at: Fecha de verificación del email
 * 
 * Estados de verificación:
 * - Sin verificar: email_verified_at es null
 * - Verificado: email_verified_at tiene fecha
 * - Token activo: token no es null (pendiente verificación)
 * 
 * Casos de uso:
 * - Comentarios de usuarios no registrados
 * - Verificación de email para comentaristas
 * - Gestión de identidad en comentarios
 * - Prevención de spam y comentarios falsos
 * - Análisis de comportamiento de comentaristas
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Commenter extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Los atributos que son asignables masivamente.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',                 // Nombre del comentarista
        'email',                // Email del comentarista
        'website',              // Sitio web opcional
        'ip_address',           // IP desde donde comenta
        'user_agent',           // Navegador utilizado
        'token',                // Token de verificación
        'email_verified_at',    // Fecha de verificación del email
    ];

    /**
     * Los atributos que deben ocultarse para la serialización.
     * 
     * Estos campos nunca se incluirán cuando el modelo se convierta a array o JSON,
     * proporcionando seguridad al ocultar información sensible como tokens.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'token',            // Token de verificación - información sensible
        'remember_token',   // Token de recordar - no aplicable pero incluido por consistencia
    ];

    /**
     * Los atributos que deben ser convertidos.
     * 
     * Define cómo ciertos atributos deben ser convertidos automáticamente
     * cuando se accede a ellos, asegurando tipos de datos consistentes.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',  // Conversión automática a objeto Carbon
    ];

    /**
     * Obtener los comentarios del comentarista.
     * 
     * Relación que conecta el comentarista con todos sus comentarios.
     * Un comentarista puede tener múltiples comentarios (relación one-to-many).
     * 
     * @return HasMany Relación con el modelo Comment
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Generar un nuevo token de verificación.
     * 
     * Crea un token único para verificación de email y resetea el estado
     * de verificación. El token se utiliza en enlaces de verificación
     * enviados por email al comentarista.
     * 
     * @return string Token de verificación generado
     */
    public function generateVerificationToken(): string
    {
        $this->token = Str::random(64);             // Generar token aleatorio de 64 caracteres
        $this->email_verified_at = null;           // Resetear estado de verificación
        $this->save();                             // Guardar cambios en la base de datos

        return $this->token;
    }

    /**
     * Marcar el email del comentarista como verificado.
     * 
     * Establece la fecha de verificación y elimina el token de verificación.
     * Se ejecuta cuando el comentarista hace clic en el enlace de verificación.
     * 
     * @return bool True si se guardó correctamente, false en caso contrario
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),    // Establecer fecha actual
            'token' => null,                                   // Eliminar token usado
        ])->save();
    }

    /**
     * Verificar si el comentarista ha verificado su email.
     * 
     * Comprueba si el email del comentarista ha sido verificado
     * mediante la presencia de una fecha en email_verified_at.
     * 
     * @return bool True si el email está verificado, false en caso contrario
     */
    public function hasVerifiedEmail(): bool
    {
        return ! is_null($this->email_verified_at);
    }

    /**
     * Obtener la URL del avatar de Gravatar del comentarista.
     * 
     * Accesor que genera automáticamente la URL del avatar de Gravatar
     * basado en el email del comentarista. Incluye configuraciones
     * por defecto para tamaño, imagen por defecto y rating.
     * 
     * @return string URL completa del avatar de Gravatar
     */
    public function getGravatarUrlAttribute(): string
    {
        $hash = md5(strtolower(trim($this->email)));    // Hash MD5 del email en minúsculas
        return 'https://www.gravatar.com/avatar/'.$hash.'?s=64&d=identicon&r=g';
        // s=64: tamaño 64x64 píxeles
        // d=identicon: imagen por defecto tipo identicon
        // r=g: rating general (apto para todos los públicos)
    }
}
