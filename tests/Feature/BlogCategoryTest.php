<?php

/*
============================================================================
Tests de Funcionalidades de Categorías del Blog - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades específicas
de categorías del blog, incluyendo visualización de posts por categoría,
navegación, manejo de categorías vacías y elementos de la interfaz de usuario.
Complementa los tests generales del blog con casos específicos de categorías.

Funcionalidades principales:
- Tests de filtrado de posts por categoría
- Verificación de páginas de categorías específicas
- Manejo de categorías vacías y mensajes informativos
- Tests de navegación por categorías en sidebar
- Manejo de errores 404 para categorías inexistentes

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de categorías con nombres específicos
- Factory de posts con relaciones Category y User
- Tests de rutas públicas de categorías
- Verificación de contenido específico y elementos de UI

Tests de funcionalidades incluidos:
- Página de categoría muestra solo posts de esa categoría
- Categorías vacías muestran mensaje apropiado
- Categorías inexistentes devuelven error 404
- Sidebar muestra todas las categorías disponibles

Casos de uso:
- Navegación por contenido categorizado
- Exploración de posts por temas específicos
- Experiencia de usuario en páginas de categoría
- Manejo de casos edge (categorías vacías, inexistentes)
- Navegación lateral por categorías

Configuración de testing:
- Factory de categorías con nombres descriptivos
- Factory de posts con relaciones completas
- Datos de prueba con múltiples categorías
- Verificación de elementos específicos de UI

Integración con el sistema:
- Rutas: blog.category, blog.index
- Controlador: BlogController
- Modelos: Category, Post, User
- Vistas: blog.category, blog.index (sidebar)
- Relaciones: posts-categories, posts-users

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group blog
@group categories
@group content
============================================================================
*/

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de funcionalidades específicas de categorías del blog
 * 
 * Verifica que las funcionalidades de categorías funcionen correctamente,
 * incluyendo filtrado de posts, navegación y manejo de casos especiales.
 */
class BlogCategoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la página de categoría muestra solo posts de esa categoría
     * 
     * Verifica que el sistema de filtrado por categorías funcione correctamente,
     * mostrando únicamente los posts que pertenecen a la categoría específica
     * y excluyendo posts de otras categorías.
     * 
     * @test
     * @group blog
     * @group categories
     * @group filtering
     * @return void
     */
    public function test_category_page_displays_only_posts_from_that_category(): void
    {
        // Crear dos categorías diferentes para la prueba
        $category1 = Category::factory()->create(['name' => 'Tecnología']);
        $category2 = Category::factory()->create(['name' => 'Cultura']);
        
        // Crear posts para la primera categoría
        $postsInCategory1 = Post::factory()
            ->count(3)
            ->for(User::factory())
            ->for($category1)
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
            
        // Crear posts para la segunda categoría
        $postsInCategory2 = Post::factory()
            ->count(2)
            ->for(User::factory())
            ->for($category2)
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);

        // Acceder a la página de la primera categoría
        $response = $this->get(route('blog.category', $category1));
        
        // Verificar que solo aparecen los posts de esa categoría
        $response->assertStatus(200);
        $response->assertSee($category1->name);
        
        // Verificar que se muestran los posts de la categoría 1
        foreach ($postsInCategory1 as $post) {
            $response->assertSee($post->title);
        }
        
        // Verificar que NO se muestran los posts de la categoría 2
        foreach ($postsInCategory2 as $post) {
            $response->assertDontSee($post->title);
        }
    }

    /**
     * Test que verifica que las categorías vacías muestran mensaje apropiado
     * 
     * Verifica que cuando una categoría no tiene posts asociados,
     * se muestre un mensaje informativo al usuario en lugar de
     * una página vacía sin contexto.
     * 
     * @test
     * @group blog
     * @group categories
     * @group empty-state
     * @return void
     */
    public function test_category_page_shows_no_posts_message_when_empty(): void
    {
        // Crear una categoría sin posts asociados
        $emptyCategory = Category::factory()->create(['name' => 'Categoría Vacía']);
        
        // Acceder a la página de la categoría vacía
        $response = $this->get(route('blog.category', $emptyCategory));
        
        // Verificar que se muestra el nombre de la categoría y mensaje informativo
        $response->assertStatus(200);
        $response->assertSee($emptyCategory->name);
        $response->assertSee('No se encontraron entradas');
    }

    /**
     * Test que verifica que categorías inexistentes devuelven error 404
     * 
     * Verifica que cuando se intenta acceder a una categoría que no existe
     * en la base de datos, el sistema devuelva correctamente un error
     * 404 en lugar de mostrar contenido incorrecto.
     * 
     * @test
     * @group blog
     * @group categories
     * @group errors
     * @return void
     */
    public function test_nonexistent_category_returns_404(): void
    {
        // Intentar acceder a una categoría que no existe
        $nonExistentSlug = 'categoria-que-no-existe';
        $response = $this->get("/blog/categoria/{$nonExistentSlug}");
        
        // Verificar que se devuelve error 404
        $response->assertStatus(404);
    }

    /**
     * Test que verifica que el sidebar muestra todas las categorías disponibles
     * 
     * Verifica que en las páginas del blog aparezcan todas las categorías
     * disponibles en el sidebar para facilitar la navegación del usuario,
     * independientemente de si tienen posts o no.
     * 
     * @test
     * @group blog
     * @group categories
     * @group sidebar
     * @return void
     */
    public function test_category_sidebar_shows_all_categories(): void
    {
        // Crear varias categorías para la prueba
        $categories = Category::factory()->count(4)->create();
        
        // Crear algunos posts solo para algunas categorías (no todas)
        foreach ($categories->take(2) as $category) {
            Post::factory()
                ->count(rand(1, 3))
                ->for(User::factory())
                ->for($category)
                ->create([
                    'is_published' => true,
                    'published_at' => now()->subDay(),
                ]);
        }
        
        // Acceder a la página de índice del blog
        $response = $this->get(route('blog.index'));
        
        // Verificar que todas las categorías aparecen en la barra lateral
        $response->assertStatus(200);
        foreach ($categories as $category) {
            $response->assertSee($category->name);
        }
    }
}
