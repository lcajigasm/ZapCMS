<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Models\PageVisit;

/**
 * Modelo Page - Representa las páginas estáticas del sistema CMS
 * 
 * Este modelo gestiona las páginas estáticas del sitio web, como páginas de
 * información, términos de servicio, política de privacidad, etc. Incluye
 * funcionalidades completas de SEO y optimización para motores de búsqueda.
 * 
 * Características principales:
 * - Gestión de contenido estático con editor rich text
 * - Sistema de publicación con control de visibilidad
 * - Optimización SEO automática con meta tags y Schema.org
 * - Soporte para página de inicio configurable
 * - Generación automática de slugs únicos y SEO-friendly
 * - Soporte para Open Graph y Twitter Cards
 * - Tracking de visitas mediante relación polimórfica
 * - Generación automática de metadescripciones
 * - Soporte para múltiples idiomas con hreflang
 * - Control granular de indexación con meta robots
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Page extends Model
{
    use HasFactory; // Habilitamos la funcionalidad de factory para testing y seeding
    
    /**
     * El método boot del modelo para registrar los eventos.
     * 
     * Se ejecuta automáticamente cuando se carga el modelo y registra
     * eventos que se disparan durante el ciclo de vida del modelo.
     * Principalmente se usa para generar automáticamente datos SEO.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        // Evento que se ejecuta antes de guardar el modelo (crear o actualizar)
        static::saving(function($page) {
            // Generar datos estructurados Schema.org si están vacíos
            if (empty($page->schema_org_data)) {
                $page->schema_org_data = $page->generateSchemaOrgData();
            }
            
            // Generar título meta automáticamente si está vacío pero hay título
            if (empty($page->meta_title) && !empty($page->title)) {
                $page->meta_title = $page->getMetaTitle();
            }
            
            // Generar descripción meta automáticamente si está vacía pero hay contenido
            if (empty($page->meta_description) && !empty($page->content)) {
                $page->meta_description = $page->generateMetaDescription();
            }
        });
    }

    /**
     * Los atributos que son asignables masivamente.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',                    // Título principal de la página
        'slug',                     // URL amigable generada automáticamente
        'user_id',                  // ID del usuario que creó la página
        'content',                  // Contenido principal de la página (HTML)
        'is_homepage',              // Marca si esta página es la página de inicio
        'published',                // Estado de publicación (booleano)
        'meta_title',               // Título optimizado para SEO
        'meta_description',         // Descripción optimizada para SEO
        'meta_image',               // Imagen para redes sociales y SEO
        'schema_org_data',          // Datos estructurados JSON-LD
        'meta_robots',              // Directivas para robots de búsqueda
        'hreflang_urls',            // URLs alternativas para diferentes idiomas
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
        'is_homepage' => 'boolean',         // Conversión automática a booleano
        'published' => 'boolean',           // Conversión automática a booleano
        'schema_org_data' => 'array',       // Conversión JSON a array PHP
        'hreflang_urls' => 'array',         // Conversión JSON a array PHP
    ];

    /**
     * Obtener la clave de ruta para el modelo.
     * 
     * Define que las rutas del modelo usarán el slug en lugar del ID,
     * creando URLs más amigables y optimizadas para SEO.
     * 
     * @return string Nombre del campo a usar en las rutas
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Obtener el usuario que creó la página.
     * 
     * Relación que conecta cada página con su creador.
     * Una página pertenece a un usuario (relación many-to-one).
     * 
     * @return BelongsTo Relación con el modelo User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Obtener las visitas registradas para esta página.
     * 
     * Relación polimórfica que permite trackear las visitas a esta página.
     * Utiliza el patrón polimórfico para que diferentes tipos de contenido
     * puedan tener visitas registradas.
     * 
     * @return MorphMany Relación polimórfica con el modelo PageVisit
     */
    public function visits(): MorphMany
    {
        return $this->morphMany(PageVisit::class, 'visitable');
    }
    
    /**
     * Generar una meta description óptima para SEO basada en el contenido de la página.
     * 
     * Crea automáticamente una meta descripción optimizada para motores de búsqueda
     * siguiendo las mejores prácticas de SEO. Prioriza meta_description personalizada
     * y luego extrae del contenido principal.
     * 
     * @param int $maxLength Longitud máxima recomendada para meta description (por defecto 160)
     * @return string Meta descripción optimizada y truncada si es necesario
     */
    public function generateMetaDescription(int $maxLength = 160): string
    {
        // Prioridad 1: Usar meta_description personalizada si existe
        if (!empty($this->meta_description)) {
            if (mb_strlen($this->meta_description) <= $maxLength) {
                return $this->meta_description;
            }
            
            // Truncar en el último espacio para no cortar palabras
            return mb_substr($this->meta_description, 0, mb_strrpos(mb_substr($this->meta_description, 0, $maxLength), ' ')) . '...';
        }
        
        // Prioridad 2: Extraer del contenido principal eliminando HTML
        $plainContent = strip_tags($this->content);
        if (mb_strlen($plainContent) <= $maxLength) {
            return $plainContent;
        }
        
        // Truncar en el último espacio para no cortar palabras y mantener legibilidad
        return mb_substr($plainContent, 0, mb_strrpos(mb_substr($plainContent, 0, $maxLength), ' ')) . '...';
    }
    
    /**
     * Obtener el título meta optimizado para SEO.
     * 
     * Devuelve el título optimizado para motores de búsqueda, priorizando
     * el meta_title personalizado sobre el título normal. Trunca si es necesario
     * para cumplir con las mejores prácticas de SEO.
     *
     * @param int $maxLength Longitud máxima del título (por defecto 60)
     * @return string Título meta optimizado
     */
    public function getMetaTitle(int $maxLength = 60): string
    {
        // Priorizar meta_title personalizado si existe
        if (!empty($this->meta_title)) {
            if (mb_strlen($this->meta_title) <= $maxLength) {
                return $this->meta_title;
            }
            return mb_substr($this->meta_title, 0, $maxLength);
        }
        
        // Si no hay meta_title, usar el título normal y truncar si es necesario
        if (mb_strlen($this->title) <= $maxLength) {
            return $this->title;
        }
        
        // Truncar en el último espacio para no cortar palabras
        return mb_substr($this->title, 0, mb_strrpos(mb_substr($this->title, 0, $maxLength), ' ')) . '...';
    }
    
    /**
     * Obtener la URL de la imagen para meta tags (Open Graph, Twitter Card).
     * 
     * Devuelve la URL de la imagen que se usará en las redes sociales y
     * meta tags. Si no hay imagen personalizada, devuelve una imagen por defecto.
     *
     * @return string|null URL de la imagen meta o null si no hay ninguna
     */
    public function getMetaImage(): ?string
    {
        // Priorizar imagen personalizada si existe
        if (!empty($this->meta_image)) {
            return $this->meta_image;
        }
        
        // Imagen por defecto si no hay ninguna definida
        return config('app.default_meta_image', 'images/default-meta-image.jpg');
    }
    
    /**
     * Obtener la configuración de robots meta tag.
     * 
     * Devuelve las directivas para los robots de búsqueda, controlando
     * cómo deben indexar y seguir los enlaces de esta página.
     *
     * @return string Directivas para robots (ej: 'index, follow')
     */
    public function getMetaRobots(): string
    {
        // Usar configuración personalizada si existe
        if (!empty($this->meta_robots)) {
            return $this->meta_robots;
        }
        
        // Por defecto, permitir indexación y seguimiento si la página está publicada
        if ($this->published) {
            return 'index, follow';
        }
        
        // Para páginas no publicadas, no permitir indexación
        return 'noindex, nofollow';
    }
    
    /**
     * Generar datos estructurados Schema.org para la página en formato JSON-LD.
     * 
     * Crea automáticamente los datos estructurados siguiendo el estándar Schema.org
     * para mejorar la comprensión del contenido por parte de los motores de búsqueda.
     * Incluye información básica de la página, organización y metadatos.
     * 
     * @return array Datos estructurados en formato compatible con JSON-LD
     */
    public function generateSchemaOrgData(): array
    {
        // Si ya tenemos datos de schema_org_data almacenados, los usamos
        if (!empty($this->schema_org_data)) {
            return $this->schema_org_data;
        }
        
        // Crear estructura básica de Schema.org para WebPage
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $this->getMetaTitle(),
            'description' => $this->generateMetaDescription(),
            'dateModified' => $this->updated_at ? $this->updated_at->toIso8601String() : now()->toIso8601String(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ],
            ],
            'url' => route('page.show', $this->slug),
        ];
        
        // Añadir imagen si existe
        $imageUrl = $this->getMetaImage();
        if (!empty($imageUrl)) {
            $schema['image'] = [
                '@type' => 'ImageObject',
                'url' => asset($imageUrl),
                'width' => 1200,
                'height' => 630
            ];
        }
        
        return $schema;
    }
    
    /**
     * Generar los datos para tags Open Graph.
     * 
     * Crea los meta tags necesarios para la correcta visualización
     * de la página cuando se comparte en redes sociales como Facebook.
     *
     * @return array Array asociativo con los datos de Open Graph
     */
    public function getOpenGraphData(): array
    {
        return [
            'og:title' => $this->getMetaTitle(),
            'og:description' => $this->generateMetaDescription(),
            'og:url' => route('pages.show', $this->slug),
            'og:type' => 'website',
            'og:image' => asset($this->getMetaImage()),
            'og:image:width' => '1200',
            'og:image:height' => '630',
        ];
    }
    
    /**
     * Generar los datos para Twitter Card.
     * 
     * Crea los meta tags necesarios para la correcta visualización
     * de la página cuando se comparte en Twitter.
     *
     * @return array Array asociativo con los datos de Twitter Card
     */
    public function getTwitterCardData(): array
    {
        return [
            'twitter:card' => 'summary_large_image',
            'twitter:title' => $this->getMetaTitle(),
            'twitter:description' => $this->generateMetaDescription(),
            'twitter:image' => asset($this->getMetaImage()),
        ];
    }
}
