<?php

/*
============================================================================
Tests de Controlador de Gestión de API - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para el controlador de gestión de
API del panel de administración. Cubre control de acceso, configuración
de API, gestión de tokens, visualización de logs y todas las funcionalidades
administrativas relacionadas con el sistema de API del CMS.

Funcionalidades principales:
- Tests de control de acceso a panel de gestión de API
- Configuración y actualización de settings de API
- Creación y revocación de tokens de API
- Visualización de logs de API por administradores
- Validación de formularios de gestión
- Control de permisos por roles de usuario
- Gestión de configuración de retención de logs

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios administradores y regulares
- Configuración de settings dinámicos
- Tests de Laravel Sanctum para tokens
- Verificación de Gates y políticas
- Tests de validación de formularios
- Verificación de redirecciones y sesiones

Tests de gestión incluidos:
- Administradores pueden acceder a página de gestión de API
- Usuarios no administradores no pueden acceder
- Invitados son redirigidos al login
- Administradores pueden actualizar configuración de API
- Validación de datos en actualización de settings
- Creación de tokens de API por administradores
- Revocación de tokens existentes
- Validación en creación de tokens
- Visualización de logs de API
- Control de acceso a logs por roles

Casos de uso:
- Administrador configurando API del sistema
- Habilitación/deshabilitación de funcionalidades API
- Gestión de tokens para usuarios del sistema
- Monitoreo de actividad mediante logs
- Configuración de retención de datos
- Auditoría de uso de API
- Control granular de acceso a funcionalidades

Configuración de testing:
- Usuario administrador y regular en setUp
- Settings de API habilitada por defecto
- Configuración de retención de logs
- Gates definidos para control de acceso
- Tokens de prueba para gestión
- Validación de rutas y vistas

Integración con el sistema:
- Controlador: Admin\ApiManagementController
- Modelo: Setting, User, PersonalAccessToken
- Rutas: admin.api.index, admin.api.settings.update, admin.api.tokens.*
- Vistas: admin.api.index, admin.api.logs
- Middleware: Admin access control
- Gates: viewAny para control de acceso

@package Tests\Feature\Admin
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group admin
@group api
@group management
============================================================================
*/

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Tests del controlador de gestión de API del panel de administración
 * 
 * Verifica todas las funcionalidades administrativas relacionadas con
 * la gestión de API, incluyendo configuración, tokens y logs.
 */
class ApiManagementControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuarios de prueba con diferentes roles
        $this->adminUser = User::factory()->create(['is_admin' => true]);
        $this->regularUser = User::factory()->create(['is_admin' => false]);

        // Configurar settings iniciales para las pruebas
        Setting::updateOrCreate(['key' => 'api_enabled'], ['value' => 'true']);
        Setting::updateOrCreate(['key' => 'api_log_retention_days'], ['value' => '30']);
        
        // Definir Gate para verificaciones de acceso sin mocking
        \Illuminate\Support\Facades\Gate::define('viewAny', function ($user, $model) {
            return $user->is_admin;
        });
    }

    // --- Tests de Control de Acceso --- //

    /**
     * Test que verifica que administradores pueden acceder a la página de gestión de API
     * 
     * Verifica que usuarios con privilegios de administrador pueden acceder
     * correctamente a la página principal de gestión de API.
     * 
     * @test
     * @group admin
     * @group api
     * @group access
     * @return void
     */
    #[Test]
    public function test_admin_can_access_api_management_page(): void
    {
        // Actuar como administrador y acceder a la página de gestión
        $response = $this->actingAs($this->adminUser)->get(route('admin.api.index'));
        
        // Verificar que la respuesta es exitosa y usa la vista correcta
        $response->assertOk();
        $response->assertViewIs('admin.api.index');
    }

    /**
     * Test que verifica que usuarios no administradores no pueden acceder
     * 
     * Confirma que usuarios regulares sin privilegios de administrador
     * reciben una respuesta de acceso prohibido.
     * 
     * @test
     * @group admin
     * @group api
     * @group access
     * @return void
     */
    #[Test]
    public function test_non_admin_cannot_access_api_management_page(): void
    {
        // Actuar como usuario regular e intentar acceder
        $response = $this->actingAs($this->regularUser)->get(route('admin.api.index'));
        
        // Verificar que el acceso es prohibido
        $response->assertForbidden();
    }

    /**
     * Test que verifica que invitados son redirigidos al login
     * 
     * Confirma que usuarios no autenticados son redirigidos
     * apropiadamente a la página de login.
     * 
     * @test
     * @group admin
     * @group api
     * @group access
     * @return void
     */
    #[Test]
    public function test_guest_cannot_access_api_management_page(): void
    {
        // Intentar acceder sin autenticación
        $response = $this->get(route('admin.api.index'));
        
        // Verificar redirección al login
        $response->assertRedirect(route('login'));
    }

    // --- Tests de Actualización de Configuración --- //

    /**
     * Test que verifica que administradores pueden actualizar configuración de API
     * 
     * Confirma que los administradores pueden modificar exitosamente
     * la configuración de la API y retención de logs.
     * 
     * @test
     * @group admin
     * @group api
     * @group settings
     * @return void
     */
    #[Test]
    public function test_admin_can_update_api_settings(): void
    {
        // Obtener valores iniciales de configuración
        $initialEnabled = Setting::where('key', 'api_enabled')->first()->value === 'true';
        $initialRetention = Setting::where('key', 'api_log_retention_days')->first()->value;

        // Preparar datos de actualización (invertir estado actual)
        $updateData = [
            'api_enabled' => ! $initialEnabled,
            'api_log_retention_days' => (int)$initialRetention + 10,
        ];

        // Realizar actualización como administrador
        $response = $this->actingAs($this->adminUser)
                         ->patch(route('admin.api.settings.update'), $updateData);

        // Verificar redirección exitosa y mensaje de éxito
        $response->assertRedirect(route('admin.api.index'));
        $response->assertSessionHas('success');

        // Verificar que los valores se actualizaron correctamente
        $this->assertEquals(! $initialEnabled, Setting::where('key', 'api_enabled')->first()->value === 'true');
        $this->assertEquals((int)$initialRetention + 10, Setting::where('key', 'api_log_retention_days')->first()->value);
    }

    /**
     * Test que verifica que usuarios no administradores no pueden actualizar configuración
     * 
     * Confirma que usuarios regulares no pueden modificar la configuración
     * de la API y que los valores permanecen sin cambios.
     * 
     * @test
     * @group admin
     * @group api
     * @group settings
     * @return void
     */
    #[Test]
    public function test_non_admin_cannot_update_api_settings(): void
    {
        // Obtener valor inicial para verificar que no cambie
        $initialEnabled = Setting::where('key', 'api_enabled')->first()->value === 'true';
        $updateData = ['api_enabled' => ! $initialEnabled, 'api_log_retention_days' => 45];

        // Intentar actualización como usuario regular
        $response = $this->actingAs($this->regularUser)
                         ->patch(route('admin.api.settings.update'), $updateData);

        // Verificar acceso prohibido y que el valor no cambió
        $response->assertForbidden();
        $this->assertEquals($initialEnabled, Setting::where('key', 'api_enabled')->first()->value === 'true');
    }

    /**
     * Test que verifica validación en actualización de configuración
     * 
     * Confirma que se validan correctamente los datos enviados
     * y se muestran errores apropiados para datos inválidos.
     * 
     * @test
     * @group admin
     * @group api
     * @group validation
     * @return void
     */
    #[Test]
    public function test_update_api_settings_validation(): void
    {
        // Enviar datos inválidos para probar validación
        $response = $this->actingAs($this->adminUser)
                         ->patch(route('admin.api.settings.update'), [
                             'api_enabled' => 'not-a-boolean',
                             'api_log_retention_days' => 'invalid-number'
                         ]);

        // Verificar que se muestran errores de validación
        $response->assertSessionHasErrors(['api_enabled', 'api_log_retention_days']);
    }

    // --- Tests de Gestión de Tokens --- //

    /**
     * Test que verifica que administradores pueden crear tokens de API
     * 
     * Confirma que los administradores pueden crear tokens de API
     * para otros usuarios y que se almacenan correctamente.
     * 
     * @test
     * @group admin
     * @group api
     * @group tokens
     * @return void
     */
    #[Test]
    public function test_admin_can_create_api_token(): void
    {
        $tokenName = 'Test Token From Admin';
        $initialTokenCount = PersonalAccessToken::count();

        // Crear token como administrador para otro usuario
        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.api.tokens.store'), [
                             'user_id' => $this->regularUser->id,
                             'name' => $tokenName,
                         ]);

        // Verificar redirección exitosa y token en sesión
        $response->assertRedirect(route('admin.api.tokens'));
        $response->assertSessionHas('token');
        
        // Verificar que se creó el token correctamente
        $this->assertEquals($initialTokenCount + 1, PersonalAccessToken::count());
        $newToken = PersonalAccessToken::latest('id')->first();
        $this->assertEquals($tokenName, $newToken->name);
        $this->assertEquals($this->regularUser->id, $newToken->tokenable_id);
    }

    /**
     * Test que verifica que usuarios no administradores no pueden crear tokens
     * 
     * Confirma que usuarios regulares no tienen permisos para
     * crear tokens de API para otros usuarios.
     * 
     * @test
     * @group admin
     * @group api
     * @group tokens
     * @return void
     */
    #[Test]
    public function test_non_admin_cannot_create_api_token(): void
    {
        // Intentar crear token como usuario regular
        $response = $this->actingAs($this->regularUser)
                         ->post(route('admin.api.tokens.store'), [
                             'user_id' => $this->regularUser->id,
                             'name' => 'Forbidden Token',
                         ]);
        
        // Verificar acceso prohibido
        $response->assertForbidden();
    }

    /**
     * Test que verifica validación en creación de tokens
     * 
     * Confirma que se validan correctamente los datos para
     * crear tokens y se muestran errores apropiados.
     * 
     * @test
     * @group admin
     * @group api
     * @group validation
     * @return void
     */
    #[Test]
    public function test_create_api_token_validation(): void
    {
        // Enviar datos inválidos para probar validación
        $response = $this->actingAs($this->adminUser)
                         ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidatePostSize::class)
                         ->from(route('admin.api.tokens'))
                         ->post(route('admin.api.tokens.store'), [
                             'user_id' => 9999, // Usuario inexistente
                             'name' => '', // Nombre vacío
                         ]);

        // Verificar redirección con errores de validación
        $response->assertRedirect();
        $response->assertSessionHasErrors(['user_id', 'name']);
    }

    /**
     * Test que verifica que administradores pueden revocar tokens
     * 
     * Confirma que los administradores pueden eliminar tokens
     * existentes y que se remueven de la base de datos.
     * 
     * @test
     * @group admin
     * @group api
     * @group tokens
     * @return void
     */
    #[Test]
    public function test_admin_can_revoke_api_token(): void
    {
        // Crear token para luego revocarlo
        $tokenInstance = $this->regularUser->createToken('Token To Revoke');
        $tokenId = $tokenInstance->accessToken->id;
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $tokenId]);

        // Revocar token como administrador
        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.api.tokens.destroy', $tokenId));

        // Verificar redirección exitosa y eliminación del token
        $response->assertRedirect(route('admin.api.tokens'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
    }

    /**
     * Test que verifica que usuarios no administradores no pueden revocar tokens
     * 
     * Confirma que usuarios regulares no pueden eliminar tokens
     * y que estos permanecen en la base de datos.
     * 
     * @test
     * @group admin
     * @group api
     * @group tokens
     * @return void
     */
    #[Test]
    public function test_non_admin_cannot_revoke_api_token(): void
    {
        // Crear token para intentar revocarlo
        $tokenInstance = $this->regularUser->createToken('Cannot Revoke');
        $tokenId = $tokenInstance->accessToken->id;

        // Intentar revocar como usuario regular
        $response = $this->actingAs($this->regularUser)
                         ->delete(route('admin.api.tokens.destroy', $tokenId));

        // Verificar acceso prohibido y que el token permanece
        $response->assertForbidden();
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $tokenId]);
    }

    /**
     * Test que verifica manejo de tokens inexistentes
     * 
     * Confirma que se maneja apropiadamente el intento de
     * revocar tokens que no existen en el sistema.
     * 
     * @test
     * @group admin
     * @group api
     * @group tokens
     * @return void
     */
    #[Test]
    public function test_revoke_non_existent_token(): void
    {
        // Intentar revocar token inexistente
        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.api.tokens.destroy', 9999));

        // Verificar respuesta 404
        $response->assertNotFound();
    }

    // --- Tests de Visualización de Logs --- //

    /**
     * Test que verifica que administradores pueden ver logs de API
     * 
     * Confirma que los administradores tienen acceso a la página
     * de logs de API y que se cargan los datos correctamente.
     * 
     * @test
     * @group admin
     * @group api
     * @group logs
     * @return void
     */
    #[Test]
    public function test_admin_can_view_api_logs_page(): void
    {
        // Acceder a página de logs como administrador
        $response = $this->actingAs($this->adminUser)->get(route('admin.api.logs'));
        
        // Verificar respuesta exitosa y vista correcta
        $response->assertOk();
        $response->assertViewIs('admin.api.logs');
        $response->assertViewHas('logs');
    }

    /**
     * Test que verifica que usuarios no administradores no pueden ver logs
     * 
     * Confirma que usuarios regulares no tienen acceso a los
     * logs de API del sistema.
     * 
     * @test
     * @group admin
     * @group api
     * @group logs
     * @return void
     */
    #[Test]
    public function test_non_admin_cannot_view_api_logs_page(): void
    {
        // Intentar acceder a logs como usuario regular
        $response = $this->actingAs($this->regularUser)->get(route('admin.api.logs'));
        
        // Verificar acceso prohibido
        $response->assertForbidden();
    }
}
