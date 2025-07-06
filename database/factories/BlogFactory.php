<?php

namespace Database\Factories;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory BlogFactory - Generación de datos de prueba para blogs del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo Blog,
 * proporcionando métodos para crear blogs con nombres descriptivos y
 * descripciones detalladas. Es fundamental para testing del sistema
 * multi-blog, configuración de sitios y gestión de contenido.
 * 
 * Funcionalidades principales:
 * - Generación de blogs con nombres realistas usando Faker
 * - Descripciones detalladas y apropiadas
 * - Nombres concisos de 3 palabras aproximadamente
 * - Contenido descriptivo variado
 * - Estructura simple y eficiente
 * - Datos apropiados para configuración de sitios
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para nombres y descripciones realistas
 * - Longitud optimizada para nombres de blog (3 palabras)
 * - Descripciones de párrafo completo para contexto
 * - Formato apropiado para configuración de CMS
 * - Datos variados para testing de múltiples blogs
 * 
 * Campos generados:
 * - name: Nombre del blog (3 palabras aproximadamente)
 * - description: Descripción detallada del blog (párrafo completo)
 * 
 * Casos de uso:
 * - Testing de sistema multi-blog
 * - Seeding de configuración de blogs para desarrollo
 * - Generación de datos para demos
 * - Testing de configuración de sitios
 * - Pruebas de gestión de múltiples blogs
 * - Testing de personalización de contenido
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class BlogFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo Blog
     */
    protected $model = Blog::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo Blog,
     * utilizando Faker para generar nombres y descripciones realistas. Configura
     * un blog con nombre conciso y descripción detallada.
     * 
     * Configuración por defecto:
     * - Nombre conciso de aproximadamente 3 palabras
     * - Descripción detallada de párrafo completo
     * - Contenido apropiado para configuración de blog
     * - Datos variados para testing de múltiples instancias
     *
     * @return array<string, mixed> Array con los atributos por defecto del blog
     */
    public function definition(): array
    {
        $name = $this->faker->sentence(3);
        
        return [
            'name' => $name,                                                    // Nombre conciso del blog
            'description' => $this->faker->paragraph,                          // Descripción detallada del blog
        ];
    }
}
