<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Category - Representa las categorías de posts del blog
 * 
 * Este modelo gestiona las categorías que se utilizan para organizar
 * y clasificar los posts del blog. Proporciona una estructura jerárquica
 * simple para la organización del contenido.
 * 
 * Características principales:
 * - Organización de posts por categorías temáticas
 * - URLs amigables con slugs SEO-friendly
 * - Relación one-to-many con posts
 * - Soporte para factory en testing
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Category extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',     // Nombre de la categoría
        'slug',     // URL amigable para la categoría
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
     * Obtener los posts que pertenecen a esta categoría.
     * 
     * Relación one-to-many que permite que una categoría tenga múltiples posts.
     * Cada post pertenece a una sola categoría.
     * 
     * @return HasMany Relación con el modelo Post
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
