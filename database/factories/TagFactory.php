<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory TagFactory - Generación de datos de prueba para etiquetas del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo Tag,
 * proporcionando métodos para crear etiquetas con nombres únicos y
 * slugs SEO-friendly. Es fundamental para testing del sistema de
 * etiquetado, clasificación de contenido y mejora del SEO del blog.
 * 
 * Funcionalidades principales:
 * - Generación de etiquetas con nombres únicos usando Faker
 * - Slugs SEO-friendly generados automáticamente
 * - Nombres concisos de 1 a 2 palabras
 * - Capitalización apropiada de nombres
 * - Prevención de duplicados con unique()
 * - Estructura optimizada para etiquetado
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para nombres realistas y únicos
 * - Generación automática de slugs basados en nombres
 * - Longitud optimizada para etiquetas (1-2 palabras)
 * - Capitalización automática del primer carácter
 * - Slugs compatibles con URLs y SEO
 * 
 * Campos generados:
 * - name: Nombre único de la etiqueta (1-2 palabras, capitalizado)
 * - slug: Slug SEO generado automáticamente del nombre
 * 
 * Casos de uso:
 * - Testing de sistema de etiquetas
 * - Seeding de etiquetas para desarrollo
 * - Generación de datos para demos
 * - Testing de SEO y slugs
 * - Pruebas de clasificación de contenido
 * - Testing de filtros y búsquedas por etiquetas
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tag>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class TagFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo Tag
     */
    protected $model = Tag::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo Tag,
     * utilizando Faker para generar nombres únicos y concisos. Configura
     * una etiqueta con nombre capitalizado y slug SEO-friendly.
     * 
     * Configuración por defecto:
     * - Nombre único de 1-2 palabras capitalizado
     * - Slug SEO generado automáticamente del nombre
     * - Prevención de duplicados con unique()
     * - Formato optimizado para etiquetado y SEO
     *
     * @return array<string, mixed> Array con los atributos por defecto de la etiqueta
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->words(rand(1, 2), true);
        
        return [
            'name' => ucfirst($name),                                           // Nombre capitalizado único
            'slug' => Str::slug($name),                                         // Slug SEO generado del nombre
        ];
    }
}
