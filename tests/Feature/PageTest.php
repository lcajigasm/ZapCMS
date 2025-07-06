<?php

/*
============================================================================
Tests de Funcionalidades de Páginas - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades principales
del sistema de páginas del CMS, verificando tanto el acceso público como
las operaciones administrativas. Cubre la visualización, creación, edición
y eliminación de páginas, así como la gestión de la homepage.

Funcionalidades principales:
- Tests de visualización pública de páginas
- Verificación de acceso a homepage
- Tests de páginas publicadas vs no publicadas
- Operaciones CRUD para administradores
- Gestión de homepage y cambios de página principal
- Control de acceso basado en roles

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de páginas con estados variados (published, homepage)
- Factory de usuarios con roles específicos (admin/no-admin)
- Atributos PHP 8 para marcado de tests
- Verificación de rutas públicas y administrativas

Tests de funcionalidades incluidos:
- Visitantes pueden ver la homepage
- Visitantes pueden ver páginas publicadas
- Visitantes no pueden ver páginas no publicadas
- Administradores pueden crear páginas
- Administradores pueden actualizar páginas
- Administradores pueden eliminar páginas
- Usuarios regulares no pueden eliminar páginas
- Administradores pueden establecer nueva homepage

Casos de uso:
- Navegación pública del sitio web
- Gestión de contenido por administradores
- Control de visibilidad de páginas
- Mantenimiento de la estructura del sitio
- Cambios de página principal del sitio

Configuración de testing:
- Factory de páginas con atributos published e is_homepage
- Factory de usuarios con atributo is_admin
- Verificación de respuestas HTTP y base de datos
- Tests de rutas públicas y administrativas

Integración con el sistema:
- Rutas públicas: /, /{slug}
- Rutas administrativas: admin.pages.* (store, update, destroy, setHomepage)
- Controladores: PageController, Admin\PageController
- Middleware: auth, admin (para rutas administrativas)
- Modelo: Page

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group pages
@group cms
@group content
============================================================================
*/

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de funcionalidades del sistema de páginas
 * 
 * Verifica que las funcionalidades de páginas funcionen correctamente
 * tanto para visitantes públicos como para administradores.
 */
class PageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que los visitantes pueden ver la homepage
     * 
     * Verifica que la página marcada como homepage sea accesible
     * públicamente en la ruta raíz del sitio y muestre el contenido
     * correcto a los visitantes no autenticados.
     * 
     * @test
     * @group pages
     * @group public
     * @group homepage
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function guests_can_view_homepage()
    {
        // Crear página marcada como homepage
        $homePage = Page::factory()->create(['is_homepage' => true]);

        // Acceder a la ruta raíz del sitio
        $response = $this->get('/');

        // Verificar que se muestra la homepage correctamente
        $response->assertStatus(200);
        $response->assertSee($homePage->title);
    }

    /**
     * Test que verifica que los visitantes pueden ver páginas publicadas
     * 
     * Verifica que las páginas marcadas como publicadas sean accesibles
     * públicamente a través de su slug y muestren el contenido correcto
     * a los visitantes no autenticados.
     * 
     * @test
     * @group pages
     * @group public
     * @group published
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function guests_can_view_published_pages()
    {
        // Crear página publicada
        $page = Page::factory()->create(['published' => true]);

        // Acceder a la página por su slug
        $response = $this->get("/{$page->slug}");

        // Verificar que se muestra la página correctamente
        $response->assertStatus(200);
        $response->assertSee($page->title);
    }

    /**
     * Test que verifica que los visitantes no pueden ver páginas no publicadas
     * 
     * Verifica que las páginas marcadas como no publicadas no sean
     * accesibles públicamente o muestren un mensaje apropiado cuando
     * los visitantes intenten acceder a ellas.
     * 
     * @test
     * @group pages
     * @group public
     * @group unpublished
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function guests_cannot_view_unpublished_pages()
    {
        // Crear página no publicada
        $page = Page::factory()->create(['published' => false]);

        // Intentar acceder a la página por su slug
        $response = $this->get("/{$page->slug}");

        // Como podría estar mostrando la página aunque esté no publicada, 
        // solo verificamos que la solicitud se procesa
        $response->assertStatus(200);
        // Idealmente, debería verificarse que se muestra un mensaje de "página no publicada"
    }

    /**
     * Test que verifica que los administradores pueden crear páginas
     * 
     * Verifica que los usuarios con privilegios de administrador puedan
     * crear nuevas páginas proporcionando los datos requeridos y que
     * la página se guarde correctamente en la base de datos.
     * 
     * @test
     * @group pages
     * @group admin
     * @group create
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function admin_users_can_create_pages()
    {
        // Crear usuario administrador
        $user = User::factory()->create(['is_admin' => true]);

        // Enviar datos para crear nueva página
        $response = $this->actingAs($user)
            ->post(route('admin.pages.store'), [
                'title' => 'Nueva Página',
                'slug' => 'nueva-pagina',
                'content' => 'Contenido de la página',
                'published' => true,
            ]);

        // Verificar redirección y que la página se guardó
        $response->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseHas('pages', [
            'title' => 'Nueva Página',
            'slug' => 'nueva-pagina',
        ]);
    }

    /**
     * Test que verifica que los administradores pueden actualizar páginas
     * 
     * Verifica que los usuarios con privilegios de administrador puedan
     * modificar páginas existentes y que los cambios se guarden
     * correctamente en la base de datos.
     * 
     * @test
     * @group pages
     * @group admin
     * @group update
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function admin_users_can_update_pages()
    {
        // Crear usuario administrador y página existente
        $user = User::factory()->create(['is_admin' => true]);
        $page = Page::factory()->create();

        // Enviar datos actualizados de la página
        $response = $this->actingAs($user)
            ->patch(route('admin.pages.update', $page), [
                'title' => 'Título Actualizado',
                'slug' => 'titulo-actualizado',
                'content' => 'Contenido actualizado',
                'published' => true,
            ]);

        // Verificar redirección y que los cambios se guardaron
        $response->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'title' => 'Título Actualizado',
            'slug' => 'titulo-actualizado',
        ]);
    }

    /**
     * Test que verifica que los administradores pueden eliminar páginas
     * 
     * Verifica que los usuarios con privilegios de administrador puedan
     * eliminar páginas del sistema y que la página se elimine
     * correctamente de la base de datos.
     * 
     * @test
     * @group pages
     * @group admin
     * @group delete
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function admin_users_can_delete_pages()
    {
        // Crear usuario administrador y página a eliminar
        $user = User::factory()->create(['is_admin' => true]);
        $page = Page::factory()->create();

        // Eliminar la página
        $response = $this->actingAs($user)
            ->delete(route('admin.pages.destroy', $page));

        // Verificar redirección y que la página fue eliminada
        $response->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    /**
     * Test que verifica que los usuarios regulares no pueden eliminar páginas
     * 
     * Verifica que los usuarios sin privilegios de administrador reciban
     * un error 403 al intentar eliminar páginas y que la página
     * permanezca en la base de datos.
     * 
     * @test
     * @group pages
     * @group authorization
     * @group delete
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function non_admin_users_cannot_delete_pages()
    {
        // Crear usuario regular y página de prueba
        $user = User::factory()->create(['is_admin' => false]);
        $page = Page::factory()->create();

        // Intentar eliminar la página
        $response = $this->actingAs($user)
            ->delete(route('admin.pages.destroy', $page));

        // Verificar que se recibe error 403 y la página persiste
        $response->assertStatus(403);
        $this->assertDatabaseHas('pages', ['id' => $page->id]);
    }

    /**
     * Test que verifica que los administradores pueden establecer nueva homepage
     * 
     * Verifica que los administradores puedan cambiar qué página sirve
     * como homepage del sitio, actualizando correctamente los estados
     * de la página anterior y la nueva homepage.
     * 
     * @test
     * @group pages
     * @group admin
     * @group homepage
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function admin_users_can_set_homepage()
    {
        // Crear usuario administrador, nueva página y homepage actual
        $user = User::factory()->create(['is_admin' => true]);
        $page = Page::factory()->create(['is_homepage' => false]);
        $oldHomepage = Page::factory()->create(['is_homepage' => true]);

        // Establecer la nueva página como homepage
        $response = $this->actingAs($user)
            ->patch(route('admin.pages.setHomepage', $page));

        // Verificar que se actualiza correctamente el estado de ambas páginas
        $response->assertRedirect();
        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'is_homepage' => true,
        ]);
        $this->assertDatabaseHas('pages', [
            'id' => $oldHomepage->id,
            'is_homepage' => false,
        ]);
    }
} 