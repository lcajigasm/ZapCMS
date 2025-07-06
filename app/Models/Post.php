<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Models\Comment;
use App\Models\PageVisit;

/**
 * Modelo Post - Representa las entradas del blog en el sistema CMS
 * 
 * Este modelo gestiona toda la funcionalidad relacionada con las publicaciones del blog,
 * incluyendo contenido, metadatos SEO, relaciones con usuarios y categorías, y optimización
 * para motores de búsqueda. Es el núcleo del sistema de gestión de contenidos.
 * 
 * Características principales:
 * - Gestión completa de contenido con título, slug y cuerpo
 * - Sistema de publicación con estados y fechas programadas
 * - Optimización SEO automática con meta tags y Schema.org
 * - Relaciones con usuarios, categorías, etiquetas y comentarios
 * - Generación automática de slugs únicos y SEO-friendly
 * - Soporte para Open Graph y Twitter Cards
 * - Sistema de comentarios configurable por post
 * - Tracking de visitas mediante relación polimórfica
 * - Generación automática de metadescripciones
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Post extends Model
{
    use HasFactory;
    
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
        static::saving(function($post) {
            // Generar datos estructurados Schema.org si están vacíos
            if (empty($post->schema_org_data)) {
                $post->schema_org_data = $post->generateSchemaOrgData();
            }
            
            // Generar título meta automáticamente si está vacío pero hay título
            if (empty($post->meta_title) && !empty($post->title)) {
                $post->meta_title = $post->getMetaTitle();
            }
            
            // Generar descripción meta automáticamente si está vacía pero hay contenido
            if (empty($post->meta_description) && !empty($post->content)) {
                $post->meta_description = $post->generateMetaDescription();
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
        'title',                    // Título principal del post
        'slug',                     // URL amigable generada automáticamente
        'content',                  // Contenido principal del post (HTML)
        'user_id',                  // ID del autor del post
        'category_id',              // ID de la categoría del post
        'is_published',             // Estado de publicación (booleano)
        'published_at',             // Fecha y hora de publicación
        'comments_enabled',         // Permitir comentarios en este post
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
        'is_published' => 'boolean',        // Conversión automática a booleano
        'published_at' => 'datetime',       // Conversión a objeto Carbon para fechas
        'comments_enabled' => 'boolean',    // Conversión automática a booleano
        'schema_org_data' => 'array',       // Conversión JSON a array PHP
        'hreflang_urls' => 'array',         // Conversión JSON a array PHP
    ];
    
    /**
     * Obtener el valor del atributo comments_enabled.
     * 
     * Accesor que asegura un comportamiento consistente del campo comments_enabled
     * independientemente de cómo esté almacenado en la base de datos.
     *
     * @param mixed $value Valor almacenado en la base de datos
     * @return bool Valor booleano consistente
     */
    public function getCommentsEnabledAttribute($value)
    {
        // Convertir explícitamente el valor a booleano para consistencia
        return (bool) $value;
    }

    /**
     * Establecer el valor del atributo comments_enabled.
     * 
     * Mutador que asegura un almacenamiento consistente del campo comments_enabled
     * en la base de datos como valores 1/0.
     *
     * @param mixed $value Valor a almacenar
     * @return void
     */
    public function setCommentsEnabledAttribute($value)
    {
        // Almacenar como 1/0 explícitamente para compatibilidad con diferentes DBMS
        $this->attributes['comments_enabled'] = $value ? 1 : 0;
    }
    
    /**
     * Obtener el valor del atributo is_published.
     * 
     * Accesor que asegura un comportamiento consistente del campo is_published
     * independientemente de cómo esté almacenado en la base de datos.
     *
     * @param mixed $value Valor almacenado en la base de datos
     * @return bool Valor booleano consistente
     */
    public function getIsPublishedAttribute($value)
    {
        // Convertir explícitamente el valor a booleano para consistencia
        return (bool) $value;
    }

    /**
     * Establecer el valor del atributo is_published.
     * 
     * Mutador que asegura un almacenamiento consistente del campo is_published
     * en la base de datos como valores 1/0.
     *
     * @param mixed $value Valor a almacenar
     * @return void
     */
    public function setIsPublishedAttribute($value)
    {
        // Almacenar como 1/0 explícitamente para compatibilidad con diferentes DBMS
        $this->attributes['is_published'] = $value ? 1 : 0;
    }

    /**
     * Indica si el modelo debe tener marcas de tiempo.
     * 
     * Laravel gestionará automáticamente created_at y updated_at.
     *
     * @var bool
     */
    public $timestamps = true;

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
     * Obtener el usuario propietario del post.
     * 
     * Relación que conecta cada post con su autor.
     * Un post pertenece a un usuario (relación many-to-one).
     * 
     * @return BelongsTo Relación con el modelo User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener la categoría a la que pertenece el post.
     * 
     * Relación que conecta cada post con su categoría.
     * Un post pertenece a una categoría (relación many-to-one).
     * 
     * @return BelongsTo Relación con el modelo Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Obtener las etiquetas del post.
     * 
     * Relación many-to-many que permite que un post tenga múltiples etiquetas
     * y que una etiqueta pueda estar asociada a múltiples posts.
     * 
     * @return BelongsToMany Relación con el modelo Tag
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Obtener los comentarios del post.
     * 
     * Relación one-to-many que permite que un post tenga múltiples comentarios.
     * Los comentarios se eliminan automáticamente si se elimina el post.
     * 
     * @return HasMany Relación con el modelo Comment
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
    
    /**
     * Obtener las visitas registradas para este post.
     * 
     * Relación polimórfica que permite trackear las visitas a este post.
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
     * Scope para filtrar solo los posts publicados.
     * 
     * Query scope que filtra los posts que están publicados y cuya fecha
     * de publicación ya ha pasado. Útil para mostrar solo contenido público.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query Constructor de consulta de Eloquent
     * @return \Illuminate\Database\Eloquent\Builder Constructor de consulta modificado
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)           // Solo posts marcados como publicados
                     ->whereNotNull('published_at')          // Que tengan fecha de publicación
                     ->where('published_at', '<=', now());   // Y que esa fecha ya haya pasado
    }
    
    /**
     * Generar una meta description óptima para SEO basada en el contenido del post.
     * 
     * Crea automáticamente una meta descripción optimizada para motores de búsqueda
     * siguiendo las mejores prácticas de SEO. Prioriza meta_description personalizada,
     * luego excerpt, y finalmente extrae del contenido principal.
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
        
        // Prioridad 2: Usar el extracto si existe
        if (!empty($this->excerpt)) {
            $plainExcerpt = strip_tags($this->excerpt);
            if (mb_strlen($plainExcerpt) <= $maxLength) {
                return $plainExcerpt;
            }
            
            // Truncar en el último espacio para no cortar palabras
            return mb_substr($plainExcerpt, 0, mb_strrpos(mb_substr($plainExcerpt, 0, $maxLength), ' ')) . '...';
        }
        
        // Prioridad 3: Extraer del contenido principal eliminando HTML
        $plainContent = strip_tags($this->content);
        if (mb_strlen($plainContent) <= $maxLength) {
            return $plainContent;
        }
        
        // Truncar en el último espacio para no cortar palabras y mantener legibilidad
        return mb_substr($plainContent, 0, mb_strrpos(mb_substr($plainContent, 0, $maxLength), ' ')) . '...';
    }

    /**
     * Generar datos estructurados Schema.org para el post en formato JSON-LD.
     * 
     * Crea automáticamente los datos estructurados siguiendo el estándar Schema.org
     * para mejorar la comprensión del contenido por parte de los motores de búsqueda.
     * Incluye información del autor, fechas, categorías, etiquetas e imágenes.
     * 
     * @return array Datos estructurados en formato compatible con JSON-LD
     */
    public function generateSchemaOrgData(): array
    {
        // Si ya tenemos datos de schema_org_data almacenados, los usamos
        if (!empty($this->schema_org_data)) {
            return $this->schema_org_data;
        }
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->getMetaTitle(),
            'description' => $this->generateMetaDescription(),
            'datePublished' => $this->published_at ? $this->published_at->toIso8601String() : now()->toIso8601String(),
            'dateModified' => $this->updated_at ? $this->updated_at->toIso8601String() : now()->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $this->user?->name ?? 'Unknown',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => route('blog.show', $this->slug),
            ],
            'keywords' => $this->tags->pluck('name')->join(', '),
        ];
        
        // Añadir imagen destacada o meta_image si existe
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
     * Establecer el título y generar automáticamente un slug SEO-friendly.
     * 
     * @param string $value
     * @return void
     */
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        
        // Solo generar slug si es un nuevo post o si el título ha cambiado
        if (!$this->exists || $this->isDirty('title')) {
            // Guardar slug antiguo para redirecciones si existe
            if ($this->exists && isset($this->attributes['slug'])) {
                $oldSlug = $this->attributes['slug'];
                $previousSlugs = $this->previous_slugs ?? [];
                
                if (!in_array($oldSlug, $previousSlugs)) {
                    $previousSlugs[] = $oldSlug;
                    $this->attributes['previous_slugs'] = json_encode($previousSlugs);
                }
            }
            
            $this->attributes['slug'] = $this->generateUniqueSlug($value);
        }
    }
    
    /**
     * Generar un slug único verificando que no exista ya en la base de datos.
     * 
     * @param string $title
     * @return string
     */
    protected function generateUniqueSlug($title)
    {
        $slug = \Illuminate\Support\Str::slug($title);
        $count = 0;
        
        // Verificar que el slug sea único
        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
            $count++;
            $slug = \Illuminate\Support\Str::slug($title) . '-' . $count;
        }
        
        return $slug;
    }
    
    /**
     * Obtener el título meta optimizado para SEO.
     * Si no hay meta_title definido, usa el título normal.
     *
     * @param int $maxLength Longitud máxima del título (por defecto 60)
     * @return string
     */
    public function getMetaTitle(int $maxLength = 60): string
    {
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
        
        return mb_substr($this->title, 0, mb_strrpos(mb_substr($this->title, 0, $maxLength), ' ')) . '...';
    }
    
    /**
     * Obtener la URL de la imagen para meta tags (Open Graph, Twitter Card).
     * Prioriza meta_image sobre featured_image.
     *
     * @return string|null
     */
    public function getMetaImage(): ?string
    {
        if (!empty($this->meta_image)) {
            return $this->meta_image;
        }
        
        if (!empty($this->featured_image)) {
            return $this->featured_image;
        }
        
        // Imagen por defecto si no hay ninguna definida
        return config('blog.default_meta_image', 'images/default-meta-image.jpg');
    }
    
    /**
     * Obtener la configuración de robots meta tag.
     *
     * @return string
     */
    public function getMetaRobots(): string
    {
        if (!empty($this->meta_robots)) {
            return $this->meta_robots;
        }
        
        // Por defecto, permitir indexación y seguimiento si el post está publicado
        if ($this->is_published) {
            return 'index, follow';
        }
        
        // Para posts no publicados, no permitir indexación
        return 'noindex, nofollow';
    }
    
    /**
     * Generar los datos para tags Open Graph.
     *
     * @return array
     */
    public function getOpenGraphData(): array
    {
        return [
            'og:title' => $this->getMetaTitle(),
            'og:description' => $this->generateMetaDescription(),
            'og:url' => route('blog.show', $this->slug),
            'og:type' => 'article',
            'og:image' => asset($this->getMetaImage()),
            'og:image:width' => '1200',
            'og:image:height' => '630',
            'article:published_time' => $this->published_at?->toIso8601String(),
            'article:modified_time' => $this->updated_at->toIso8601String(),
            'article:section' => $this->category?->name ?? '',
            'article:tag' => $this->tags->pluck('name')->join(', '),
        ];
    }
    
    /**
     * Generar los datos para Twitter Card.
     *
     * @return array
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
