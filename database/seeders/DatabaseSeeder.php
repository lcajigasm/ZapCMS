<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\UserSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\CommentSeeder;
use Illuminate\Database\Seeder;

/**
 * Seeder DatabaseSeeder - Seeder principal para inicialización de base de datos
 * 
 * Esta clase coordina la ejecución de todos los seeders del sistema para
 * poblar la base de datos con datos iniciales y de prueba. Establece el
 * orden correcto de ejecución respetando las dependencias entre modelos
 * y proporciona un punto de entrada único para la inicialización completa.
 * 
 * Funcionalidades principales:
 * - Coordinación de múltiples seeders en orden de dependencias
 * - Inicialización completa del sistema con datos de prueba
 * - Creación de usuarios administradores y regulares
 * - Población de contenido del blog y páginas estáticas
 * - Generación de comentarios para interacción del blog
 * - Configuración de datos base para desarrollo y testing
 * 
 * Características técnicas:
 * - Extiende Seeder de Laravel para funcionalidad estándar
 * - Utiliza call() para ejecutar seeders en orden específico
 * - Respeta dependencias entre modelos (usuarios antes que posts)
 * - Configuración modular para fácil extensión
 * - Soporte para entornos de desarrollo y testing
 * 
 * Orden de ejecución:
 * 1. UserSeeder: Crea usuarios administradores y regulares
 * 2. PageSeeder: Crea páginas estáticas del sitio
 * 3. ContentSeeder: Crea contenido del blog (posts, categorías, tags)
 * 4. CommentSeeder: Añade comentarios a los posts del blog
 * 
 * Casos de uso:
 * - Inicialización de base de datos para desarrollo
 * - Configuración de entornos de testing
 * - Población de datos para demos
 * - Restauración de datos base del sistema
 * - Configuración inicial de nuevas instalaciones
 * 
 * Comandos de ejecución:
 * - php artisan db:seed (ejecuta todos los seeders)
 * - php artisan migrate:fresh --seed (resetea y puebla BD)
 * - php artisan db:seed --class=DatabaseSeeder (específico)
 * 
 * @package Database\Seeders
 * @author Luis Cajigas
 * @version 1.0
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta el seeding de la base de datos de la aplicación.
     * 
     * Método principal que coordina la ejecución de todos los seeders
     * del sistema en el orden correcto para respetar las dependencias
     * entre modelos. Proporciona una inicialización completa de la
     * base de datos con datos realistas para desarrollo y testing.
     * 
     * Proceso de seeding:
     * 1. UserSeeder: Crea usuarios base incluyendo administrador
     * 2. PageSeeder: Crea páginas estáticas como inicio, contacto, etc.
     * 3. ContentSeeder: Crea contenido del blog (categorías, tags, posts)
     * 4. CommentSeeder: Añade comentarios a los posts para interacción
     * 
     * Nota: El orden es importante debido a las relaciones entre modelos.
     * Los usuarios deben existir antes que los posts, y los posts antes
     * que los comentarios.
     * 
     * @return void
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Ejecutar seeders en orden de dependencias
        $this->call([
            UserSeeder::class,      // Crear todos los usuarios (administrador y regulares)
            PageSeeder::class,      // Crear páginas estáticas del sitio
            ContentSeeder::class,   // Crear contenido para blog y páginas
            CommentSeeder::class,   // Añadir comentarios a las entradas del blog
            // Aquí puedes añadir otras clases Seeder que hayas creado
            // AnotherSeeder::class,
            // YetAnotherSeeder::class,
        ]);
    }
}
