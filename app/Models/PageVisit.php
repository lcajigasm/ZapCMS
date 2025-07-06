<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

/**
 * Modelo PageVisit - Representa el registro de visitas a páginas y entradas del sistema
 * 
 * Este modelo gestiona el tracking completo de visitas a diferentes tipos de contenido
 * del CMS, incluyendo posts, páginas estáticas y otros recursos. Proporciona análisis
 * detallado de tráfico, comportamiento de usuarios y métricas de engagement.
 * 
 * Funcionalidades principales:
 * - Tracking polimórfico de visitas a cualquier tipo de contenido
 * - Análisis detallado de dispositivos y navegadores
 * - Geolocalización de visitantes (país y ciudad)
 * - Métricas de duración de visitas y engagement
 * - Detección de visitas únicas vs repetidas
 * - Análisis de fuentes de tráfico (referrers)
 * - Tracking de usuarios autenticados y anónimos
 * 
 * Características técnicas:
 * - Relación polimórfica con cualquier modelo (Post, Page, etc.)
 * - Almacenamiento de datos de dispositivo en formato JSON
 * - Conversión automática de tipos de datos
 * - Soporte para factory en testing y seeding
 * - Optimizado para consultas de análisis y reportes
 * - Scopes personalizados para filtrado avanzado
 * 
 * Campos de tracking:
 * - url: URL completa visitada
 * - route_name: Nombre de la ruta Laravel visitada
 * - visitable_type/id: Modelo relacionado (polimórfico)
 * - ip_address: Dirección IP del visitante
 * - user_agent: User Agent del navegador
 * - referer_url: URL de referencia (fuente de tráfico)
 * - duration_seconds: Duración de la visita
 * 
 * Datos de dispositivo:
 * - browser: Navegador utilizado
 * - browser_version: Versión del navegador
 * - operating_system: Sistema operativo
 * - device_type: Tipo de dispositivo (móvil, tablet, escritorio)
 * - screen_width/height: Resolución de pantalla
 * - device_data: Datos adicionales en formato JSON
 * 
 * Datos de geolocalización:
 * - country: País de origen del visitante
 * - city: Ciudad de origen del visitante
 * 
 * Casos de uso:
 * - Análisis de tráfico web y métricas de contenido
 * - Estudios de comportamiento de usuarios
 * - Optimización de contenido basada en engagement
 * - Análisis de fuentes de tráfico y conversión
 * - Reportes de audiencia y demografía
 * - Detección de patrones de navegación
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 * 
 * @property int $id Identificador único de la visita
 * @property string $url URL completa visitada
 * @property string|null $route_name Nombre de la ruta visitada
 * @property string $visitable_type Tipo de modelo relacionado (Post, Page, etc)
 * @property int|null $visitable_id ID del modelo relacionado
 * @property string $ip_address Dirección IP del visitante
 * @property string|null $user_agent User Agent del navegador
 * @property string|null $referer_url URL de referencia
 * @property int $duration_seconds Duración de la visita en segundos
 * @property array|null $device_data Datos detallados del dispositivo en formato JSON
 * @property string|null $browser Navegador utilizado
 * @property string|null $browser_version Versión del navegador
 * @property string|null $operating_system Sistema operativo
 * @property string|null $device_type Tipo de dispositivo (móvil, tablet, escritorio)
 * @property int|null $screen_width Ancho de pantalla
 * @property int|null $screen_height Alto de pantalla
 * @property string|null $country País de origen
 * @property string|null $city Ciudad de origen
 * @property int|null $user_id ID del usuario si está autenticado
 * @property bool $is_unique Si es una visita única
 * @property Carbon $visited_at Fecha y hora de la visita
 * @property Carbon $created_at Fecha de creación del registro
 * @property Carbon $updated_at Fecha de última actualización
 */
class PageVisit extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables masivamente.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'url',                  // URL completa visitada
        'route_name',           // Nombre de la ruta Laravel
        'visitable_type',       // Tipo de modelo relacionado (polimórfico)
        'visitable_id',         // ID del modelo relacionado (polimórfico)
        'ip_address',           // Dirección IP del visitante
        'user_agent',           // User Agent del navegador
        'referer_url',          // URL de referencia (fuente de tráfico)
        'duration_seconds',     // Duración de la visita en segundos
        'device_data',          // Datos adicionales del dispositivo (JSON)
        'browser',              // Navegador utilizado
        'browser_version',      // Versión del navegador
        'operating_system',     // Sistema operativo
        'device_type',          // Tipo de dispositivo
        'screen_width',         // Ancho de pantalla
        'screen_height',        // Alto de pantalla
        'country',              // País de origen
        'city',                 // Ciudad de origen
        'user_id',              // ID del usuario autenticado (opcional)
        'is_unique',            // Flag de visita única
        'visited_at',           // Fecha y hora de la visita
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
        'device_data' => 'array',           // Conversión JSON a array PHP
        'is_unique' => 'boolean',           // Conversión automática a booleano
        'duration_seconds' => 'integer',    // Conversión automática a entero
        'screen_width' => 'integer',        // Conversión automática a entero
        'screen_height' => 'integer',       // Conversión automática a entero
        'visited_at' => 'datetime',         // Conversión automática a objeto Carbon
    ];

    /**
     * Obtener el modelo visitable (Post, Page, etc).
     * 
     * Relación polimórfica que permite que este modelo se relacione
     * con cualquier tipo de contenido del sistema (posts, páginas, etc.).
     * Esto proporciona flexibilidad para trackear visitas a diferentes tipos de recursos.
     * 
     * @return MorphTo Relación polimórfica con el contenido visitado
     */
    public function visitable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Obtener el usuario relacionado con la visita.
     * 
     * Relación que conecta la visita con el usuario autenticado que la realizó.
     * Puede ser null para visitantes anónimos, permitiendo análisis tanto
     * de usuarios registrados como de tráfico anónimo.
     * 
     * @return BelongsTo Relación con el modelo User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para filtrar por modelo visitable específico.
     * 
     * Permite filtrar visitas a una instancia específica de contenido,
     * útil para obtener métricas de un post o página en particular.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param Model $visitable Instancia del modelo a filtrar
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeOfVisitable($query, Model $visitable)
    {
        return $query->where('visitable_type', get_class($visitable))
                    ->where('visitable_id', $visitable->getKey());
    }

    /**
     * Scope para filtrar por tipo de modelo visitable.
     * 
     * Permite filtrar visitas por tipo de contenido (ej: todos los posts),
     * útil para análisis agregados por tipo de contenido.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param string $type Nombre de clase del modelo a filtrar
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeOfVisitableType($query, string $type)
    {
        return $query->where('visitable_type', $type);
    }

    /**
     * Scope para filtrar por URL específica.
     * 
     * Permite obtener todas las visitas a una URL específica,
     * útil para análisis de páginas particulares o tracking de campañas.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param string $url URL a filtrar
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeOfUrl($query, string $url)
    {
        return $query->where('url', $url);
    }

    /**
     * Scope para filtrar por nombre de ruta.
     * 
     * Permite filtrar visitas por ruta de Laravel, útil para análisis
     * de funcionalidades específicas del sistema.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param string $routeName Nombre de la ruta a filtrar
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeOfRouteName($query, string $routeName)
    {
        return $query->where('route_name', $routeName);
    }

    /**
     * Scope para filtrar por rango de fechas.
     * 
     * Permite obtener visitas dentro de un período específico,
     * fundamental para reportes temporales y análisis de tendencias.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param string $start Fecha de inicio del rango
     * @param string $end Fecha de fin del rango
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeBetweenDates($query, string $start, string $end)
    {
        return $query->whereBetween('visited_at', [$start, $end]);
    }

    /**
     * Scope para filtrar solo visitas únicas.
     * 
     * Permite obtener únicamente las visitas marcadas como únicas,
     * útil para análisis de audiencia sin duplicados.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeUnique($query)
    {
        return $query->where('is_unique', true);
    }

    /**
     * Scope para filtrar por tipo de dispositivo.
     * 
     * Permite análisis específico por tipo de dispositivo (móvil, tablet, escritorio),
     * útil para optimización responsive y análisis de audiencia.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param string $deviceType Tipo de dispositivo a filtrar
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeByDeviceType($query, string $deviceType)
    {
        return $query->where('device_type', $deviceType);
    }

    /**
     * Scope para filtrar por país.
     * 
     * Permite análisis geográfico del tráfico por país,
     * útil para estrategias de localización y marketing geográfico.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param string $country País a filtrar
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopeFromCountry($query, string $country)
    {
        return $query->where('country', $country);
    }

    /**
     * Obtener la duración de la visita en formato legible.
     * 
     * Convierte la duración en segundos a un formato más legible
     * para interfaces de usuario y reportes.
     * 
     * @return string Duración formateada (ej: "2m 30s", "1h 15m")
     */
    public function getFormattedDuration(): string
    {
        $seconds = $this->duration_seconds;
        
        if ($seconds < 60) {
            return $seconds . 's';
        } elseif ($seconds < 3600) {
            $minutes = floor($seconds / 60);
            $remainingSeconds = $seconds % 60;
            return $minutes . 'm' . ($remainingSeconds > 0 ? ' ' . $remainingSeconds . 's' : '');
        } else {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            return $hours . 'h' . ($minutes > 0 ? ' ' . $minutes . 'm' : '');
        }
    }

    /**
     * Determinar si la visita proviene de un dispositivo móvil.
     * 
     * Analiza el tipo de dispositivo para determinar si es móvil,
     * útil para análisis de tráfico móvil vs escritorio.
     * 
     * @return bool True si es un dispositivo móvil
     */
    public function isMobile(): bool
    {
        return in_array($this->device_type, ['mobile', 'tablet']);
    }

    /**
     * Obtener información resumida del navegador.
     * 
     * Combina navegador y versión en un formato legible,
     * útil para reportes de compatibilidad y análisis técnico.
     * 
     * @return string Información del navegador formateada
     */
    public function getBrowserInfo(): string
    {
        if (!$this->browser) {
            return 'Unknown';
        }
        
        return $this->browser . ($this->browser_version ? ' ' . $this->browser_version : '');
    }
}
