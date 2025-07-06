<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modelo Tag - Representa las etiquetas de posts del blog
 * 
 * Este modelo gestiona las etiquetas que se utilizan para etiquetar
 * y clasificar los posts del blog de manera más granular que las categorías.
 * Permite una clasificación flexible mediante relaciones many-to-many.
 * 
 * Características principales:
 * - Etiquetado flexible de posts con múltiples tags por post
 * - URLs amigables con slugs SEO-friendly
 * - Relación many-to-many con posts
 * - Soporte para factory en testing
 * - Permite filtrado y búsqueda por etiquetas
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Tag extends Model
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
        'name',     // Nombre de la etiqueta
        'slug',     // URL amigable para la etiqueta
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
     * Obtener los posts que tienen esta etiqueta.
     * 
     * Relación many-to-many que permite que una etiqueta esté asociada
     * a múltiples posts y que un post tenga múltiples etiquetas.
     * 
     * @return BelongsToMany Relación con el modelo Post
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
