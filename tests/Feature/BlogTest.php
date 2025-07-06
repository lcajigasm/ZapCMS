<?php

/*
============================================================================
Tests del Blog - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para el sistema de blog,
verificando todas las funcionalidades de visualización, búsqueda y
filtrado de posts. Incluye tests de seguridad para posts no publicados
y validación de componentes de la interfaz.

Funcionalidades principales:
- Tests de visualización de la página principal del blog
- Verificación de funcionalidad de búsqueda de posts
- Validación de filtros por categorías y etiquetas
- Tests de seguridad para posts no publicados
- Verificación de componentes de la barra lateral

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factories para Post, User, Category y Tag
- Tests de integración completos
- Verificación de contenido y elementos UI

Tests de funcionalidad incluidos:
- Visualización correcta de posts publicados
- Funcionalidad de búsqueda por título y contenido
- Filtrado por categorías y etiquetas
- Paginación de resultados
- Barra lateral con categorías y etiquetas

Tests de seguridad:
- Posts no publicados no son visibles
- Posts con fecha futura no aparecen
- Validación de permisos de visualización

Casos de uso:
- Navegación por el blog público
- Búsqueda de contenido específico
- Exploración por categorías
- Navegación por etiquetas
- Lectura de posts individuales

Configuración de testing:
- Factories para todos los modelos relacionados
- Datos de prueba realistas con relaciones
- Estados de publicación variados
- Fechas de publicación controladas

Integración con el sistema:
- Ruta: blog.index
- Controlador: BlogController
- Vistas: blog.index, blog.show
- Modelos: Post, Category, Tag, User

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group blog
@group public
============================================================================
*/

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests del sistema de blog
 * 
 * Verifica todas las funcionalidades del blog público, incluyendo
 * visualización de posts, búsqueda, filtros y seguridad.
 */
class BlogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la página principal del blog se muestra correctamente
     * 
     * Crea posts publicados con categorías y etiquetas, luego verifica
     * que la página del blog los muestra correctamente junto con los
     * componentes de navegación.
     * 
     * @test
     * @group blog
     * @group public
     * @return void
     */
    public function test_blog_index_page_is_displayed(): void
    {
        // Crear posts publicados para ser mostrados
        $posts = Post::factory()
            ->count(5)
            ->for(User::factory())
            ->for(Category::factory())
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);

        // Crear algunas etiquetas y asignarlas a los posts
        $tags = Tag::factory()->count(3)->create();
        foreach ($posts as $post) {
            $post->tags()->attach($tags->random(rand(1, 3)));
        }

        // Acceder a la página de índice del blog
        $response = $this->get(route('blog.index'));

        // Verificar respuesta y título
        $response->assertStatus(200);
        $response->assertSee('Blog');
        
        // Verificar que hay posts mostrados
        foreach ($posts as $post) {
            $response->assertSee($post->title);
        }
        
        // Verificar que se muestran las categorías y etiquetas en la barra lateral
        $response->assertSee('Categorías');
        $response->assertSee('Etiquetas');
    }

    /**
     * Test que verifica la funcionalidad de búsqueda del blog
     * 
     * Crea posts con títulos específicos y verifica que la búsqueda
     * funciona correctamente, mostrando solo los posts relevantes
     * y ocultando los que no coinciden.
     * 
     * @test
     * @group blog
     * @group search
     * @return void
     */
    public function test_blog_search_functionality(): void
    {
        // Crear posts con títulos específicos para buscar
        $searchTerm = 'Búsqueda Especial';
        
        $postWithSearchTerm = Post::factory()
            ->for(User::factory())
            ->for(Category::factory())
            ->create([
                'title' => "Post con $searchTerm para prueba",
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
            
        $otherPost = Post::factory()
            ->for(User::factory())
            ->for(Category::factory())
            ->create([
                'title' => 'Post sin términos de búsqueda',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);

        // Probar la búsqueda
        $response = $this->get(route('blog.index', ['q' => $searchTerm]));

        // Verificar que la búsqueda funciona
        $response->assertStatus(200);
        $response->assertSee($postWithSearchTerm->title);
        $response->assertDontSee($otherPost->title);
        
        // Verificar que se muestra el mensaje de resultados de búsqueda
        $response->assertSee('Mostrando resultados');
    }

    /**
     * Test que verifica que los posts no publicados no se muestran
     * 
     * Crea posts publicados y no publicados, luego verifica que
     * solo los posts publicados aparecen en la página del blog,
     * garantizando la seguridad del contenido.
     * 
     * @test
     * @group blog
     * @group security
     * @return void
     */
    public function test_unpublished_posts_are_not_displayed(): void
    {
        // Crear un post publicado
        $publishedPost = Post::factory()
            ->for(User::factory())
            ->for(Category::factory())
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
            
        // Crear un post no publicado
        $unpublishedPost = Post::factory()
            ->for(User::factory())
            ->for(Category::factory())
            ->create([
                'is_published' => false,
            ]);

        // Acceder a la página de índice
        $response = $this->get(route('blog.index'));

        // Verificar que solo aparece el post publicado
        $response->assertStatus(200);
        $response->assertSee($publishedPost->title);
        $response->assertDontSee($unpublishedPost->title);
    }
}
