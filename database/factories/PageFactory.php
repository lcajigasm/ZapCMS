<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory PageFactory - Generación de datos de prueba para páginas del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo Page,
 * proporcionando métodos para crear páginas con diferentes estados de
 * publicación y configuraciones especiales. Es fundamental para testing
 * del sistema de páginas estáticas, gestión de contenido y navegación.
 * 
 * Funcionalidades principales:
 * - Generación de páginas con contenido realista usando Faker
 * - Estados específicos para páginas publicadas y no publicadas
 * - Configuración especial para página de inicio (homepage)
 * - Slugs SEO-friendly generados automáticamente
 * - Contenido variado con múltiples párrafos
 * - Timestamps realistas de creación y actualización
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para contenido realista y variado
 * - Implementa estados para diferentes configuraciones
 * - Generación automática de slugs basados en títulos
 * - Configuración de páginas especiales (homepage)
 * - Gestión de estados de publicación
 * 
 * Estados disponibles:
 * - unpublished(): Página no publicada (borrador)
 * - homepage(): Página configurada como inicio del sitio
 * 
 * Campos generados:
 * - title: Título de la página (3 palabras aproximadamente)
 * - slug: Slug SEO generado automáticamente del título
 * - content: Contenido con múltiples párrafos realistas
 * - published: Estado de publicación (por defecto true)
 * - is_homepage: Indicador de página de inicio (por defecto false)
 * - created_at: Timestamp de creación (actual)
 * - updated_at: Timestamp de actualización (actual)
 * 
 * Casos de uso:
 * - Testing de sistema de páginas estáticas
 * - Seeding de contenido para desarrollo
 * - Generación de datos para demos
 * - Testing de SEO y slugs
 * - Pruebas de estados de publicación
 * - Testing de configuración de homepage
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class PageFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo Page
     */
    protected $model = Page::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo Page,
     * utilizando Faker para generar contenido realista y variado. Configura
     * una página publicada con contenido estándar y slug SEO-friendly.
     * 
     * Configuración por defecto:
     * - Página publicada con contenido realista
     * - Título conciso de aproximadamente 3 palabras
     * - Slug SEO generado automáticamente del título
     * - Contenido con múltiples párrafos variados
     * - No configurada como página de inicio
     * - Timestamps actuales de creación y actualización
     *
     * @return array<string, mixed> Array con los atributos por defecto de la página
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);
        return [
            'title' => $title,                                                  // Título conciso de la página
            'slug' => Str::slug($title),                                        // Slug SEO generado del título
            'content' => $this->faker->paragraphs(3, true),                   // Contenido con 3 párrafos
            'published' => true,                                               // Publicada por defecto
            'is_homepage' => false,                                            // No es homepage por defecto
            'created_at' => now(),                                             // Timestamp de creación actual
            'updated_at' => now(),                                             // Timestamp de actualización actual
        ];
    }

    /**
     * Indica que la página no está publicada (borrador).
     * 
     * Este estado configura la página como no publicada,
     * útil para testing de funcionalidades de administración,
     * flujos de edición y verificación de restricciones de acceso.
     * 
     * @return static Instancia de factory con página no publicada
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'published' => false,
        ]);
    }

    /**
     * Indica que la página es la página de inicio del sitio.
     * 
     * Este estado configura la página como homepage del sitio,
     * útil para testing de funcionalidades de navegación,
     * configuración de sitio y verificación de página principal.
     * 
     * @return static Instancia de factory con página configurada como homepage
     */
    public function homepage(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_homepage' => true,
            'published' => true,                                               // Homepage debe estar publicada
        ]);
    }
} 