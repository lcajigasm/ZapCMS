<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory PostFactory - Generación de datos de prueba para posts del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo Post,
 * proporcionando métodos para crear posts con diferentes estados de
 * publicación y configuraciones. Es fundamental para testing del sistema
 * de blog, seeding de contenido y desarrollo con datos variados.
 * 
 * Funcionalidades principales:
 * - Generación de posts con contenido realista usando Faker
 * - Estados específicos para posts publicados y no publicados
 * - Asociación automática con usuarios y categorías
 * - Generación automática de slugs SEO-friendly
 * - Fechas de publicación realistas y coherentes
 * - Contenido variado con múltiples párrafos
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para contenido realista y variado
 * - Implementa estados para diferentes configuraciones de publicación
 * - Generación automática de slugs basados en títulos
 * - Fechas coherentes entre publicación y actualización
 * - Relaciones automáticas con User y Category factories
 * 
 * Estados disponibles:
 * - published(): Post publicado con fecha de publicación
 * - unpublished(): Post en borrador sin fecha de publicación
 * 
 * Campos generados:
 * - user_id: ID del autor (usando UserFactory)
 * - category_id: ID de categoría (usando CategoryFactory)
 * - title: Título realista usando Faker
 * - slug: Slug SEO generado automáticamente del título
 * - content: Contenido con múltiples párrafos realistas
 * - is_published: Estado de publicación (por defecto true)
 * - published_at: Fecha de publicación (últimos 2 meses)
 * - updated_at: Fecha de actualización (último mes)
 * 
 * Casos de uso:
 * - Testing de funcionalidades del blog
 * - Seeding de contenido para desarrollo
 * - Generación de datos para demos
 * - Testing de SEO y slugs
 * - Pruebas de estados de publicación
 * - Testing de relaciones entre modelos
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class PostFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo Post
     */
    protected $model = Post::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo Post,
     * utilizando Faker para generar contenido realista y variado. Configura
     * un post publicado con relaciones automáticas a usuario y categoría.
     * 
     * Configuración por defecto:
     * - Post publicado con fecha de publicación realista
     * - Título y contenido generados con Faker
     * - Slug SEO-friendly generado automáticamente
     * - Relaciones automáticas con User y Category
     * - Fechas coherentes de publicación y actualización
     *
     * @return array<string, mixed> Array con los atributos por defecto del post
     */
    public function definition(): array
    {
        $title = $this->faker->sentence;
        
        return [
            'user_id' => User::factory(),                                       // Autor usando UserFactory
            'category_id' => Category::factory(),                              // Categoría usando CategoryFactory
            'title' => $title,                                                 // Título realista
            'slug' => Str::slug($title),                                       // Slug SEO generado del título
            'content' => $this->faker->paragraphs(5, true),                   // Contenido con 5 párrafos
            'is_published' => true,                                            // Publicado por defecto
            'published_at' => $this->faker->dateTimeBetween('-2 months', 'now'), // Fecha de publicación realista
            'updated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),  // Fecha de actualización reciente
        ];
    }

    /**
     * Indica que el post está publicado.
     * 
     * Este estado configura explícitamente el post como publicado,
     * útil para testing de funcionalidades de contenido público,
     * listados de posts y verificación de visibilidad.
     * 
     * @return static Instancia de factory con post publicado
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_at' => $this->faker->dateTimeBetween('-2 months', 'now'),
        ]);
    }

    /**
     * Indica que el post no está publicado (borrador).
     * 
     * Este estado configura el post como borrador sin fecha de publicación,
     * útil para testing de funcionalidades de administración, flujos de
     * edición y verificación de restricciones de acceso a contenido privado.
     * 
     * @return static Instancia de factory con post en borrador
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
