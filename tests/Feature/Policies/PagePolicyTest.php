<?php

/*
============================================================================
Tests de Políticas de Páginas - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las políticas de autorización
de páginas, verificando que los permisos se apliquen correctamente según
el rol del usuario (administrador vs usuario regular) y las características
específicas de las páginas (homepage, publicadas, etc.).

Funcionalidades principales:
- Tests de autorización para visualización de páginas
- Verificación de permisos de creación de páginas
- Tests de autorización para edición de páginas
- Validación de permisos de eliminación de páginas
- Tests especiales para gestión de homepage
- Verificación de restricciones por estado de publicación

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios con roles específicos (admin/no-admin)
- Factory de páginas con estados variados
- Atributos PHP 8 para marcado de tests
- Verificación de políticas directas y respuestas HTTP

Tests de autorización incluidos:
- Administradores pueden ver todas las páginas
- Usuarios regulares no pueden crear páginas
- Administradores pueden crear páginas
- Administradores pueden editar cualquier página
- Usuarios regulares no pueden editar páginas
- Administradores pueden eliminar páginas regulares
- Nadie puede eliminar la homepage
- Usuarios regulares no pueden eliminar páginas
- Administradores pueden establecer homepage (solo publicadas)
- No se puede establecer homepage con páginas no publicadas

Casos de uso:
- Control de acceso al panel de administración
- Gestión de contenido por administradores
- Protección de la homepage del sitio
- Validación de permisos por rol de usuario
- Seguridad en operaciones CRUD de páginas

Configuración de testing:
- Factory de usuarios con atributo is_admin
- Factory de páginas con estados published e is_homepage
- Verificación de respuestas HTTP y base de datos
- Tests de políticas directas con can()

Integración con el sistema:
- Políticas: PagePolicy
- Rutas: admin.pages.* (index, create, edit, destroy, setHomepage)
- Controlador: Admin\PageController
- Middleware: auth, admin
- Modelos: Page, User

@package Tests\Feature\Policies
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit, Policies
@group policies
@group pages
@group authorization
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature\Policies;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Tests de políticas de autorización para páginas
 * 
 * Verifica que las políticas de autorización se apliquen correctamente
 * según el rol del usuario y las características de las páginas.
 */
class PagePolicyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que los administradores pueden ver todas las páginas
     * 
     * Verifica que los usuarios con rol de administrador tengan acceso
     * completo al índice de páginas en el panel de administración.
     * 
     * @test
     * @group policies
     * @group pages
     * @group admin
     * @return void
     */
    #[Test]
    public function admin_can_view_any_pages()
    {
        // Crear usuario administrador
        $admin = User::factory()->create(['is_admin' => true]);
        
        // Intentar acceder al índice de páginas
        $response = $this->actingAs($admin)->get(route('admin.pages.index'));
        
        // Verificar que el acceso es exitoso
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que los usuarios regulares pueden crear páginas
     * 
     * Verifica que los usuarios autenticados (no administradores) tengan acceso
     * al formulario de creación de páginas para gestionar su propio contenido.
     * 
     * @test
     * @group policies
     * @group pages
     * @group authorization
     * @return void
     */
    #[Test]
    public function non_admin_can_create_pages()
    {
        // Crear usuario regular (no administrador)
        $user = User::factory()->create(['is_admin' => false]);
        
        // Intentar acceder al formulario de creación
        $response = $this->actingAs($user)->get(route('admin.pages.create'));
        
        // Verificar que el acceso es exitoso - los usuarios pueden crear páginas
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que los administradores pueden crear páginas
     * 
     * Verifica que los usuarios con privilegios de administrador tengan
     * acceso completo al formulario de creación de páginas.
     * 
     * @test
     * @group policies
     * @group pages
     * @group admin
     * @return void
     */
    #[Test]
    public function admin_can_create_pages()
    {
        // Crear usuario administrador
        $admin = User::factory()->create(['is_admin' => true]);
        
        // Intentar acceder al formulario de creación
        $response = $this->actingAs($admin)->get(route('admin.pages.create'));
        
        // Verificar que el acceso es exitoso
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que los administradores pueden editar cualquier página
     * 
     * Verifica que los usuarios con privilegios de administrador tengan
     * acceso completo al formulario de edición de cualquier página.
     * 
     * @test
     * @group policies
     * @group pages
     * @group admin
     * @return void
     */
    #[Test]
    public function admin_can_update_any_page()
    {
        // Crear usuario administrador y página de prueba
        $admin = User::factory()->create(['is_admin' => true]);
        $page = Page::factory()->create();
        
        // Intentar acceder al formulario de edición
        $response = $this->actingAs($admin)->get(route('admin.pages.edit', $page));
        
        // Verificar que el acceso es exitoso
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que los usuarios regulares pueden editar sus propias páginas
     * 
     * Verifica que los usuarios sin privilegios de administrador puedan
     * editar las páginas que ellos mismos han creado.
     * 
     * @test
     * @group policies
     * @group pages
     * @group authorization
     * @return void
     */
    #[Test]
    public function non_admin_can_update_own_pages()
    {
        // Crear usuario regular
        $user = User::factory()->create(['is_admin' => false]);
        
        // Crear página que pertenece al usuario
        $page = Page::factory()->create(['user_id' => $user->id]);
        
        // Intentar acceder al formulario de edición de su propia página
        $response = $this->actingAs($user)->get(route('admin.pages.edit', $page));
        
        // Verificar que el acceso es exitoso
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que los usuarios regulares no pueden editar páginas de otros
     * 
     * Verifica que los usuarios sin privilegios de administrador reciban
     * un error 403 al intentar acceder al formulario de edición de páginas de otros usuarios.
     * 
     * @test
     * @group policies
     * @group pages
     * @group authorization
     * @return void
     */
    #[Test]
    public function non_admin_cannot_update_others_pages()
    {
        // Crear usuario regular y página de otro usuario
        $user = User::factory()->create(['is_admin' => false]);
        $otherUser = User::factory()->create(['is_admin' => false]);
        $page = Page::factory()->create(['user_id' => $otherUser->id]);
        
        // Intentar acceder al formulario de edición de página de otro usuario
        $response = $this->actingAs($user)->get(route('admin.pages.edit', $page));
        
        // Verificar que se recibe error 403 (Forbidden)
        $response->assertStatus(403);
    }

    /**
     * Test que verifica que los administradores pueden eliminar páginas regulares
     * 
     * Verifica que los usuarios con privilegios de administrador puedan
     * eliminar páginas que no sean la homepage del sitio.
     * 
     * @test
     * @group policies
     * @group pages
     * @group admin
     * @return void
     */
    #[Test]
    public function admin_can_delete_regular_pages()
    {
        // Crear administrador y página regular (no homepage)
        $admin = User::factory()->create(['is_admin' => true]);
        $page = Page::factory()->create(['is_homepage' => false]);
        
        // Intentar eliminar la página
        $response = $this->actingAs($admin)->delete(route('admin.pages.destroy', $page));
        
        // Verificar que la eliminación es exitosa
        $response->assertRedirect();
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    /**
     * Test que verifica que los administradores no pueden eliminar la homepage
     * 
     * Verifica que incluso los administradores reciban una restricción
     * al intentar eliminar la página marcada como homepage del sitio.
     * 
     * @test
     * @group policies
     * @group pages
     * @group homepage
     * @return void
     */
    #[Test]
    public function admin_cannot_delete_homepage()
    {
        // Crear administrador y página homepage
        $admin = User::factory()->create(['is_admin' => true]);
        $homepage = Page::factory()->create(['is_homepage' => true]);
        
        // Intentar eliminar la homepage
        $response = $this->actingAs($admin)->delete(route('admin.pages.destroy', $homepage));
        
        // Verificar que se redirecciona con error y la página persiste
        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('pages', ['id' => $homepage->id]);
    }

    /**
     * Test que verifica que los usuarios regulares pueden eliminar sus propias páginas
     * 
     * Verifica que los usuarios sin privilegios de administrador puedan
     * eliminar las páginas que ellos mismos han creado (excepto homepage).
     * 
     * @test
     * @group policies
     * @group pages
     * @group authorization
     * @return void
     */
    #[Test]
    public function non_admin_can_delete_own_pages()
    {
        // Crear usuario regular
        $user = User::factory()->create(['is_admin' => false]);
        
        // Crear página que pertenece al usuario (no homepage)
        $page = Page::factory()->create(['user_id' => $user->id, 'is_homepage' => false]);
        
        // Intentar eliminar su propia página
        $response = $this->actingAs($user)->delete(route('admin.pages.destroy', $page));
        
        // Verificar que la eliminación es exitosa
        $response->assertRedirect();
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    /**
     * Test que verifica que los usuarios regulares no pueden eliminar páginas de otros
     * 
     * Verifica que los usuarios sin privilegios de administrador reciban
     * un error 403 al intentar eliminar páginas de otros usuarios.
     * 
     * @test
     * @group policies
     * @group pages
     * @group authorization
     * @return void
     */
    #[Test]
    public function non_admin_cannot_delete_others_pages()
    {
        // Crear usuario regular y página de otro usuario
        $user = User::factory()->create(['is_admin' => false]);
        $otherUser = User::factory()->create(['is_admin' => false]);
        $page = Page::factory()->create(['user_id' => $otherUser->id]);
        
        // Intentar eliminar página de otro usuario
        $response = $this->actingAs($user)->delete(route('admin.pages.destroy', $page));
        
        // Verificar que se recibe error 403 y la página persiste
        $response->assertStatus(403);
        $this->assertDatabaseHas('pages', ['id' => $page->id]);
    }

    /**
     * Test que verifica que los administradores pueden establecer páginas publicadas como homepage
     * 
     * Verifica que los administradores puedan establecer una página publicada
     * como homepage del sitio, verificando tanto la política como la funcionalidad.
     * 
     * @test
     * @group policies
     * @group pages
     * @group homepage
     * @return void
     */
    #[Test]
    public function admin_can_set_published_page_as_homepage()
    {
        // Crear administrador y página publicada
        $admin = User::factory()->create(['is_admin' => true]);
        $page = Page::factory()->create(['published' => true, 'is_homepage' => false]);
        
        // Verificar que la política permita la acción
        $this->assertTrue($admin->can('setAsHomepage', $page));
        
        // Ejecutar la acción a través de la ruta
        $response = $this->actingAs($admin)->patch(route('admin.pages.setHomepage', $page));
        
        // Verificar que la acción es exitosa y se actualiza la base de datos
        $response->assertRedirect();
        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'is_homepage' => true
        ]);
    }

    /**
     * Test que verifica que no se pueden establecer páginas no publicadas como homepage
     * 
     * Verifica que incluso los administradores no puedan establecer una página
     * no publicada como homepage, garantizando que solo contenido público
     * sea visible en la página principal.
     * 
     * @test
     * @group policies
     * @group pages
     * @group homepage
     * @return void
     */
    #[Test]
    public function admin_cannot_set_unpublished_page_as_homepage()
    {
        // Crear administrador y página no publicada
        $admin = User::factory()->create(['is_admin' => true]);
        $page = Page::factory()->create(['published' => false, 'is_homepage' => false]);
        
        // Verificar que la política deniegue la acción para páginas no publicadas
        $this->assertFalse($admin->can('setAsHomepage', $page));
        
        // Verificar que el controlador rechace la solicitud
        $response = $this->actingAs($admin)->patch(route('admin.pages.setHomepage', $page));
        
        // Verificar que se recibe error 403 y la página no se modifica
        $response->assertStatus(403);
        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'is_homepage' => false
        ]);
    }
} 