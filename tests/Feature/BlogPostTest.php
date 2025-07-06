<?php

/*
============================================================================
Tests de Funcionalidades de Posts del Blog - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades específicas
de posts individuales del blog, incluyendo visualización de detalles,
navegación por etiquetas, control de acceso y funcionalidades de autor.
Complementa los tests generales del blog con casos específicos de posts.

Funcionalidades principales:
- Tests de visualización de detalles de posts
- Verificación de layout de página individual
- Tests de acceso a posts no publicados
- Control de acceso para autores
- Navegación por etiquetas y filtrado
- Manejo de errores 404 para posts inexistentes

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de posts con relaciones completas (User, Category, Tags)
- Tests de rutas públicas y autenticadas
- Verificación de contenido HTML y elementos específicos
- Tests de autorización y permisos de autor

Tests de funcionalidades incluidos:
- Página de detalle de post se muestra correctamente
- Layout de una columna para posts individuales
- Posts inexistentes devuelven error 404
- Posts no publicados no son accesibles directamente
- Autores pueden ver enlace de edición en sus posts
- Página de etiquetas muestra solo posts con esa etiqueta

Casos de uso:
- Lectura de posts individuales por visitantes
- Navegación por contenido relacionado (etiquetas)
- Gestión de contenido por autores
- Control de visibilidad de contenido no publicado
- Experiencia de usuario en páginas de detalle

Configuración de testing:
- Factory de posts con relaciones User, Category, Tags
- Datos de prueba con contenido HTML completo
- Verificación de elementos específicos de UI
- Tests de autorización con usuarios autenticados

Integración con el sistema:
- Rutas: blog.show, blog.tag
- Controlador: BlogController
- Modelos: Post, User, Category, Tag
- Vistas: blog.show, blog.tag
- Relaciones: posts-users, posts-categories, posts-tags

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group blog
@group posts
@group content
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
 * Tests de funcionalidades específicas de posts del blog
 * 
 * Verifica que las funcionalidades de posts individuales funcionen
 * correctamente, incluyendo visualización, navegación y control de acceso.
 */
class BlogPostTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la página de detalle de post se muestra correctamente
     * 
     * Verifica que los posts individuales se muestren con todos sus elementos:
     * título, contenido, autor, categoría, etiquetas y metadatos. Incluye
     * verificación de contenido HTML y relaciones del modelo.
     * 
     * @test
     * @group blog
     * @group posts
     * @group public
     * @return void
     */
    public function test_post_detail_page_is_displayed(): void
    {
        // Crear un usuario, categoría y etiquetas para el post
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(3)->create();
        
        // Crear un post completo con todos los detalles
        $post = Post::factory()
            ->for($user)
            ->for($category)
            ->create([
                'title' => 'Post de prueba con contenido detallado',
                'content' => '<p>Este es un párrafo de contenido para pruebas.</p><h2>Subtítulo de prueba</h2><p>Más contenido de prueba.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ]);
            
        // Asignar etiquetas al post
        $post->tags()->attach($tags);

        // Acceder a la página de detalle del post
        $response = $this->get(route('blog.show', $post));

        // Verificar que se muestra el post correctamente
        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertSee('Este es un párrafo de contenido para pruebas');
        $response->assertSee('Subtítulo de prueba');
        
        // Verificar que se muestra el autor y la categoría
        $response->assertSee($user->name);
        $response->assertSee($category->name);
        
        // Verificar que se muestran las etiquetas
        foreach ($tags as $tag) {
            $response->assertSee($tag->name);
        }
    }

    /**
     * Test que verifica que el detalle de post usa layout de una columna
     * 
     * Verifica que las páginas de detalle de posts usen un layout
     * específico de una columna sin sidebar, proporcionando una
     * experiencia de lectura enfocada en el contenido.
     * 
     * @test
     * @group blog
     * @group posts
     * @group layout
     * @return void
     */
    public function test_post_detail_uses_single_column_layout(): void
    {
        // Crear un post completo para la prueba
        $post = Post::factory()
            ->for(User::factory())
            ->for(Category::factory())
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
            
        // Acceder a la página de detalle del post
        $response = $this->get(route('blog.show', $post));
        
        // Verificar que la página se carga correctamente
        $response->assertStatus(200);
        
        // Verificar que el layout usado es de una sola columna (sin sidebar)
        // Esto es difícil de probar directamente con TestResponse, pero podemos verificar que 
        // no aparecen elementos típicos de la barra lateral
        $response->assertDontSee('Todas las entradas', false);
        $response->assertDontSee('class="blog-sidebar', false);
    }

    /**
     * Test que verifica que posts inexistentes devuelven error 404
     * 
     * Verifica que cuando se intenta acceder a un post que no existe
     * en la base de datos, el sistema devuelva correctamente un error
     * 404 en lugar de mostrar contenido incorrecto.
     * 
     * @test
     * @group blog
     * @group posts
     * @group errors
     * @return void
     */
    public function test_nonexistent_post_returns_404(): void
    {
        // Intentar acceder a un post que no existe
        $nonExistentSlug = 'post-que-no-existe';
        $response = $this->get("/blog/{$nonExistentSlug}");
        
        // Verificar que se devuelve error 404
        $response->assertStatus(404);
    }

    /**
     * Test que verifica que posts no publicados no son accesibles directamente
     * 
     * Verifica que cuando se intenta acceder directamente a un post que no
     * está publicado (is_published = false), el sistema devuelva un error
     * 404 en lugar de mostrar el contenido no publicado, protegiendo así
     * el contenido que aún no debe ser público.
     * 
     * @test
     * @group blog
     * @group posts
     * @group access
     * @return void
     */
    public function test_unpublished_post_cannot_be_accessed_directly(): void
    {
        // Crear un post no publicado
        $unpublishedPost = Post::factory()
            ->for(User::factory())
            ->for(Category::factory())
            ->create([
                'is_published' => false,
            ]);
            
        // Intentar acceder directamente a la página del post
        $response = $this->get(route('blog.show', $unpublishedPost));
        
        // Debería redirigir o mostrar un error (depende de la implementación)
        // Esta prueba podría necesitar ajustes dependiendo de cómo maneje la aplicación 
        // los posts no publicados
        $response->assertStatus(404);
    }

    /**
     * Test que verifica que los autores pueden ver enlace de edición en sus posts
     * 
     * Verifica que cuando un autor autenticado visualiza uno de sus propios
     * posts, aparezca un enlace de edición que le permita acceder rápidamente
     * al panel de administración para modificar el contenido.
     * 
     * @test
     * @group blog
     * @group posts
     * @group author
     * @return void
     */
    public function test_author_can_see_edit_link_for_own_post(): void
    {
        // Crear un usuario autor
        $user = User::factory()->create();
        
        // Crear un post propiedad del usuario
        $post = Post::factory()
            ->for($user)
            ->for(Category::factory())
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
            
        // Establecer localización a español
        app()->setLocale('es');
            
        // Acceder como usuario autenticado
        $response = $this->actingAs($user)->get(route('blog.show', $post));
        
        // Verificar que la página se carga y aparece el enlace de edición
        $response->assertStatus(200);
        
        // En lugar de buscar el texto literal, buscamos la URL de edición
        $editUrl = route('admin.posts.edit', $post);
        $response->assertSee($editUrl);
    }

    /**
     * Test que verifica que la página de etiquetas muestra solo posts con esa etiqueta
     * 
     * Verifica que el sistema de filtrado por etiquetas funcione correctamente,
     * mostrando únicamente los posts que tienen asignada la etiqueta específica
     * y excluyendo posts con otras etiquetas.
     * 
     * @test
     * @group blog
     * @group posts
     * @group tags
     * @return void
     */
    public function test_tag_page_shows_only_posts_with_that_tag(): void
    {
        // Crear usuarios y categorías para los posts
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        // Crear etiquetas específicas para la prueba
        $tag = Tag::factory()->create(['name' => 'Laravel']);
        $otherTag = Tag::factory()->create(['name' => 'PHP']);
        
        // Crear posts con la etiqueta específica
        $postsWithTag = Post::factory()
            ->count(2)
            ->for($user)
            ->for($category)
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
            
        foreach ($postsWithTag as $post) {
            $post->tags()->attach($tag);
        }
        
        // Crear posts con otra etiqueta diferente
        $postsWithOtherTag = Post::factory()
            ->count(2)
            ->for($user)
            ->for($category)
            ->create([
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
            
        foreach ($postsWithOtherTag as $post) {
            $post->tags()->attach($otherTag);
        }
        
        // Acceder a la página de la etiqueta específica
        $response = $this->get(route('blog.tag', $tag));
        
        // Verificar que solo aparecen los posts con esa etiqueta
        $response->assertStatus(200);
        $response->assertSee($tag->name);
        
        // Verificar que se muestran los posts con la etiqueta
        foreach ($postsWithTag as $post) {
            $response->assertSee($post->title);
        }
        
        // Verificar que NO se muestran los posts con otra etiqueta
        foreach ($postsWithOtherTag as $post) {
            $response->assertDontSee($post->title);
        }
    }
}
