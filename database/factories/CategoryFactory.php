<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory CategoryFactory - Generación de datos de prueba para categorías del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo Category,
 * proporcionando métodos para crear categorías con nombres únicos y
 * slugs SEO-friendly. Es esencial para testing del sistema de
 * categorización, organización de contenido y navegación del blog.
 * 
 * Funcionalidades principales:
 * - Generación de categorías con nombres únicos usando Faker
 * - Slugs SEO-friendly generados automáticamente
 * - Nombres realistas de 1 a 3 palabras
 * - Capitalización apropiada de nombres
 * - Prevención de duplicados con unique()
 * - Estructura simple y eficiente
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para nombres realistas y únicos
 * - Generación automática de slugs basados en nombres
 * - Longitud variable de nombres (1-3 palabras)
 * - Capitalización automática del primer carácter
 * - Slugs compatibles con URLs y SEO
 * 
 * Campos generados:
 * - name: Nombre único de la categoría (1-3 palabras, capitalizado)
 * - slug: Slug SEO generado automáticamente del nombre
 * 
 * Casos de uso:
 * - Testing de sistema de categorías
 * - Seeding de categorías para desarrollo
 * - Generación de datos para demos
 * - Testing de SEO y slugs
 * - Pruebas de organización de contenido
 * - Testing de navegación y filtros
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class CategoryFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo Category
     */
    protected $model = Category::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo Category,
     * utilizando Faker para generar nombres únicos y realistas. Configura
     * una categoría con nombre capitalizado y slug SEO-friendly.
     * 
     * Configuración por defecto:
     * - Nombre único de 1-3 palabras capitalizado
     * - Slug SEO generado automáticamente del nombre
     * - Prevención de duplicados con unique()
     * - Formato apropiado para URLs y navegación
     *
     * @return array<string, mixed> Array con los atributos por defecto de la categoría
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->words(rand(1, 3), true);
        
        return [
            'name' => ucfirst($name),                                           // Nombre capitalizado único
            'slug' => Str::slug($name),                                         // Slug SEO generado del nombre
        ];
    }
}
