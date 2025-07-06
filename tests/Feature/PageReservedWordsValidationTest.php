<?php

/*
============================================================================
Tests de Validación de Palabras Reservadas en Páginas - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para la validación de palabras
reservadas en títulos de páginas, verificando que las páginas no puedan
usar títulos que entren en conflicto con rutas del sistema, rutas
administrativas o rutas comunes del sitio web.

Funcionalidades principales:
- Tests de validación para palabras reservadas exactas
- Verificación de títulos que comienzan con palabras reservadas
- Validación insensible a mayúsculas y minúsculas
- Tests de caracteres especiales e ignorados
- Verificación de creación y actualización de páginas

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factories para User y Page models
- Tests de integración con controladores
- Verificación de mensajes de error localizados
- Simulación de usuarios administradores

Tests de funcionalidad incluidos:
- Prevención de creación de páginas con títulos reservados
- Prevención de actualización a títulos reservados
- Validación de palabras específicas (admin, blog, api, etc.)
- Casos válidos que deben permitirse
- Variaciones de mayúsculas y caracteres especiales

Tests de seguridad:
- Protección de rutas administrativas (/admin)
- Protección de rutas del sistema (/api, /config)
- Protección de rutas comunes (/blog, /dashboard)
- Prevención de conflictos de navegación

Casos de uso:
- Creación de páginas desde el panel administrativo
- Edición de páginas existentes
- Prevención de conflictos con rutas del sistema
- Mantenimiento de la integridad de navegación

Configuración de testing:
- Usuario administrador para permisos de páginas
- Datos de prueba con títulos reservados y válidos
- Verificación de errores de validación
- Tests de casos límite y variaciones

Reglas de validación testadas:
- NoReservedWords: Regla personalizada implementada
- Coincidencias exactas: admin, blog, api, etc.
- Coincidencias de inicio: "admin panel", "blog post"
- Insensibilidad a mayúsculas: ADMIN, Admin, aDmIn
- Ignorar caracteres especiales: a.d.m.i.n, a-d-m-i-n

Integración con el sistema:
- Controlador: Admin\PageController
- Rutas: admin.pages.store, admin.pages.update
- Regla: App\Rules\NoReservedWords
- Modelo: Page
- Middleware: auth, admin

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group pages
@group validation
@group admin
@see App\Rules\NoReservedWords Para la regla de validación implementada
@see App\Http\Controllers\Admin\PageController Para el uso de la validación
============================================================================
*/

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

/**
 * Tests de validación de palabras reservadas en títulos de páginas
 * 
 * Verifica que la regla de validación NoReservedWords funcione correctamente
 * para prevenir el uso de palabras reservadas en títulos de páginas,
 * protegiendo las rutas del sistema y manteniendo la integridad de navegación.
 */
class PageReservedWordsValidationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Usuario administrador para las pruebas
     * 
     * Se utiliza un usuario administrador para tener permisos
     * completos de creación y edición de páginas.
     *
     * @var User
     */
    protected User $adminUser;

    /**
     * Configuración inicial para cada test
     * 
     * Crea un usuario administrador que será utilizado en todos
     * los tests para tener los permisos necesarios para gestionar páginas.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear un usuario admin para las pruebas
        $this->adminUser = User::factory()->create([
            'is_admin' => true,
        ]);
    }

    /**
     * Test que verifica que no se puede crear una página con título que sea una palabra reservada exacta.
     * 
     * Intenta crear una página con título "admin" y verifica que la validación
     * falle con el mensaje de error apropiado, protegiendo la ruta administrativa.
     * 
     * @test
     * @group validation
     * @group reserved-words
     * @return void
     */
    public function test_cannot_create_page_with_exact_reserved_word_title(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.pages.store'), [
            'title' => 'admin',
            'slug' => 'admin-test',
            'content' => 'Test content',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertStringContainsString(
            "El título no puede usar la palabra reservada 'admin'", 
            session('errors')->first('title')
        );
    }

    /**
     * Test que verifica que no se puede crear una página con título que comience con una palabra reservada.
     * 
     * Intenta crear una página con título "admin panel" y verifica que la validación
     * falle, ya que comienza con una palabra reservada aunque no sea idéntica.
     * 
     * @test
     * @group validation
     * @group reserved-words
     * @return void
     */
    public function test_cannot_create_page_with_title_starting_with_reserved_word(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.pages.store'), [
            'title' => 'admin panel',
            'slug' => 'admin-panel',
            'content' => 'Test content',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertStringContainsString(
            "El título no puede comenzar con la palabra reservada 'admin'", 
            session('errors')->first('title')
        );
    }

    /**
     * Test que verifica que no se puede crear una página con título 'blog'.
     * 
     * Verifica específicamente la protección de la ruta /blog que es una
     * de las rutas más importantes del sistema de CMS.
     * 
     * @test
     * @group validation
     * @group reserved-words
     * @return void
     */
    public function test_cannot_create_page_with_blog_title(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.pages.store'), [
            'title' => 'Blog',
            'slug' => 'blog-test',
            'content' => 'Test content',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertStringContainsString(
            "El título no puede usar la palabra reservada 'blog'", 
            session('errors')->first('title')
        );
    }

    /**
     * Test que verifica múltiples palabras reservadas.
     * 
     * Prueba varias palabras reservadas críticas del sistema para asegurar
     * que todas están protegidas correctamente por la validación.
     * 
     * @test
     * @group validation
     * @group reserved-words
     * @return void
     */
    public function test_cannot_create_page_with_multiple_reserved_words(): void
    {
        $this->actingAs($this->adminUser);

        $reservedWords = ['api', 'dashboard', 'login', 'logout', 'register'];

        foreach ($reservedWords as $word) {
            $response = $this->post(route('admin.pages.store'), [
                'title' => $word,
                'slug' => $word . '-test',
                'content' => 'Test content',
            ]);

            $response->assertSessionHasErrors('title');
            $this->assertStringContainsString(
                "El título no puede usar la palabra reservada '{$word}'", 
                session('errors')->first('title')
            );
        }
    }

    /**
     * Test que verifica que sí se puede crear una página con título válido (no reservado).
     * 
     * Confirma que la validación no bloquea títulos legítimos que no entran
     * en conflicto con palabras reservadas del sistema.
     * 
     * @test
     * @group validation
     * @group valid-titles
     * @return void
     */
    public function test_can_create_page_with_valid_title(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.pages.store'), [
            'title' => 'Mi página válida',
            'slug' => 'mi-pagina-valida',
            'content' => 'Contenido de prueba',
        ]);

        $response->assertRedirect(route('admin.pages.index'));
        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('pages', [
            'title' => 'Mi página válida',
            'slug' => 'mi-pagina-valida',
        ]);
    }

    /**
     * Test que verifica que títulos que contienen palabras reservadas pero no empiezan con ellas son válidos.
     * 
     * Confirma que palabras reservadas pueden aparecer en el medio del título
     * sin causar conflictos, permitiendo flexibilidad en la creación de contenido.
     * 
     * @test
     * @group validation
     * @group valid-titles
     * @return void
     */
    public function test_can_create_page_with_title_containing_but_not_starting_with_reserved_word(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.pages.store'), [
            'title' => 'Sobre nuestro admin',
            'slug' => 'sobre-nuestro-admin',
            'content' => 'Contenido de prueba',
        ]);

        $response->assertRedirect(route('admin.pages.index'));
        $response->assertSessionHas('success');
    }

    /**
     * Test que verifica que no se puede actualizar una página con título que sea una palabra reservada.
     * 
     * Confirma que la validación también funciona en la actualización de páginas
     * existentes, no solo en la creación, manteniendo la protección consistente.
     * 
     * @test
     * @group validation
     * @group update
     * @return void
     */
    public function test_cannot_update_page_with_reserved_word_title(): void
    {
        $this->actingAs($this->adminUser);

        $page = Page::factory()->create([
            'title' => 'Título válido',
            'slug' => 'titulo-valido',
            'user_id' => $this->adminUser->id,
        ]);

        $response = $this->put(route('admin.pages.update', $page), [
            'title' => 'admin',
            'slug' => 'admin-updated',
            'content' => 'Updated content',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertStringContainsString(
            "El título no puede usar la palabra reservada 'admin'", 
            session('errors')->first('title')
        );
    }

    /**
     * Test que verifica la validación es insensible a mayúsculas y minúsculas.
     * 
     * Confirma que usuarios no pueden evitar la validación usando diferentes
     * combinaciones de mayúsculas y minúsculas en palabras reservadas.
     * 
     * @test
     * @group validation
     * @group case-sensitivity
     * @return void
     */
    public function test_validation_is_case_insensitive(): void
    {
        $this->actingAs($this->adminUser);

        $cases = ['ADMIN', 'Admin', 'aDmIn', 'BLOG', 'Blog', 'bLoG'];

        foreach ($cases as $title) {
            $response = $this->post(route('admin.pages.store'), [
                'title' => $title,
                'slug' => strtolower($title) . '-test',
                'content' => 'Test content',
            ]);

            $response->assertSessionHasErrors('title');
        }
    }

    /**
     * Test que verifica que caracteres especiales son ignorados en la validación.
     * 
     * Confirma que usuarios no pueden evitar la validación insertando caracteres
     * especiales, espacios o puntuación en palabras reservadas.
     * 
     * @test
     * @group validation
     * @group special-characters
     * @return void
     */
    public function test_validation_ignores_special_characters(): void
    {
        $this->actingAs($this->adminUser);

        $cases = ['a.d.m.i.n', 'a-d-m-i-n', 'a_d_m_i_n', 'a d m i n'];

        foreach ($cases as $title) {
            $response = $this->post(route('admin.pages.store'), [
                'title' => $title,
                'slug' => 'test-' . uniqid(),
                'content' => 'Test content',
            ]);

            $response->assertSessionHasErrors('title');
        }
    }
}
