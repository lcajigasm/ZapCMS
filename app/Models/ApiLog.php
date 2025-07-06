<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Modelo ApiLog - Representa los registros de acceso a la API del sistema
 * 
 * Este modelo gestiona el logging y auditoría de todas las peticiones realizadas
 * a la API REST del sistema. Proporciona trazabilidad completa de accesos,
 * análisis de uso y detección de patrones de comportamiento sospechoso.
 * 
 * Funcionalidades principales:
 * - Registro completo de peticiones a la API
 * - Tracking de usuarios y tokens de acceso
 * - Análisis de códigos de estado HTTP
 * - Auditoría de seguridad y accesos
 * - Métricas de uso de la API
 * - Detección de patrones anómalos
 * 
 * Características técnicas:
 * - Sin timestamps automáticos (usa requested_at personalizado)
 * - Relaciones con User y PersonalAccessToken
 * - Métodos de análisis de códigos de estado
 * - Conversión automática de tipos de datos
 * - Soporte para factory en testing
 * - Optimizado para consultas de análisis
 * 
 * Campos principales:
 * - method: Método HTTP utilizado (GET, POST, PUT, DELETE)
 * - endpoint: Endpoint de la API accedido
 * - ip_address: Dirección IP del cliente
 * - status_code: Código de estado HTTP de la respuesta
 * - token_id: ID del token de acceso utilizado
 * - user_id: ID del usuario que realizó la petición
 * - requested_at: Fecha y hora de la petición
 * 
 * Códigos de estado comunes:
 * - 2xx: Peticiones exitosas
 * - 4xx: Errores del cliente (autenticación, autorización, etc.)
 * - 5xx: Errores del servidor
 * 
 * Casos de uso:
 * - Auditoría de accesos a la API
 * - Análisis de uso y patrones de tráfico
 * - Detección de intentos de acceso no autorizado
 * - Métricas de rendimiento de la API
 * - Debugging de problemas de integración
 * - Compliance y trazabilidad de datos
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class ApiLog extends Model
{
    use HasFactory;

    /**
     * La tabla asociada con el modelo.
     * 
     * Especifica explícitamente el nombre de la tabla en la base de datos
     * para evitar ambigüedades y asegurar la correcta asociación.
     *
     * @var string
     */
    protected $table = 'api_logs';

    /**
     * Indica si el modelo debe tener marcas de tiempo automáticas.
     * 
     * Deshabilitamos los timestamps automáticos de Laravel (created_at, updated_at)
     * porque usamos un campo personalizado 'requested_at' para el registro temporal.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Los atributos que son asignables masivamente.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'method',           // Método HTTP (GET, POST, PUT, DELETE, etc.)
        'endpoint',         // Endpoint de la API accedido
        'ip_address',       // Dirección IP del cliente
        'status_code',      // Código de estado HTTP de la respuesta
        'token_id',         // ID del token de acceso utilizado
        'user_id',          // ID del usuario que realizó la petición
        'requested_at',     // Fecha y hora de la petición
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
        'requested_at' => 'datetime',   // Conversión automática a objeto Carbon
        'status_code' => 'integer',     // Conversión automática a entero
    ];

    /**
     * Obtener el usuario relacionado con este log.
     * 
     * Relación que conecta el log de API con el usuario que realizó la petición.
     * Permite análisis de comportamiento por usuario y auditoría de accesos.
     * 
     * @return BelongsTo Relación con el modelo User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtener el token de acceso relacionado con este log.
     * 
     * Relación que conecta el log con el token específico utilizado
     * para la autenticación. Útil para análisis de uso de tokens
     * y detección de tokens comprometidos.
     * 
     * @return BelongsTo Relación con el modelo PersonalAccessToken
     */
    public function token(): BelongsTo
    {
        return $this->belongsTo(PersonalAccessToken::class, 'token_id');
    }

    /**
     * Determinar si el status del log indica una petición exitosa (2xx).
     * 
     * Analiza el código de estado HTTP para determinar si la petición
     * fue procesada exitosamente por el servidor.
     * 
     * @return bool True si el código de estado está en el rango 200-299
     */
    public function isSuccessful(): bool
    {
        return $this->status_code >= 200 && $this->status_code < 300;
    }

    /**
     * Determinar si el status del log indica un error (4xx, 5xx).
     * 
     * Analiza el código de estado HTTP para determinar si hubo
     * algún tipo de error en el procesamiento de la petición.
     * 
     * @return bool True si el código de estado es 400 o superior
     */
    public function isError(): bool
    {
        return $this->status_code >= 400;
    }

    /**
     * Determinar si el status del log indica un error del cliente (4xx).
     * 
     * Analiza específicamente errores causados por el cliente,
     * como autenticación fallida, recursos no encontrados, etc.
     * 
     * @return bool True si el código de estado está en el rango 400-499
     */
    public function isClientError(): bool
    {
        return $this->status_code >= 400 && $this->status_code < 500;
    }

    /**
     * Determinar si el status del log indica un error del servidor (5xx).
     * 
     * Analiza específicamente errores causados por el servidor,
     * como errores internos, servicios no disponibles, etc.
     * 
     * @return bool True si el código de estado está en el rango 500-599
     */
    public function isServerError(): bool
    {
        return $this->status_code >= 500;
    }

    /**
     * Obtener la clase de estilo CSS basada en el código de estado.
     * 
     * Proporciona clases CSS de Tailwind para colorear visualmente
     * los códigos de estado en interfaces de administración.
     * 
     * @return string Clases CSS de Tailwind para el color apropiado
     */
    public function getStatusColorClass(): string
    {
        if ($this->isSuccessful()) {
            return 'text-green-600 dark:text-green-400';        // Verde para éxito
        } elseif ($this->isClientError()) {
            return 'text-yellow-600 dark:text-yellow-400';      // Amarillo para errores de cliente
        } else {
            return 'text-red-600 dark:text-red-400';            // Rojo para errores de servidor
        }
    }

    /**
     * Obtener una descripción legible del código de estado.
     * 
     * Convierte códigos de estado HTTP numéricos en descripciones
     * legibles para interfaces de usuario y reportes.
     * 
     * @return string Descripción del código de estado
     */
    public function getStatusDescription(): string
    {
        $descriptions = [
            200 => 'OK',
            201 => 'Created',
            204 => 'No Content',
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            422 => 'Unprocessable Entity',
            429 => 'Too Many Requests',
            500 => 'Internal Server Error',
            502 => 'Bad Gateway',
            503 => 'Service Unavailable',
        ];

        return $descriptions[$this->status_code] ?? 'Unknown Status';
    }
}
