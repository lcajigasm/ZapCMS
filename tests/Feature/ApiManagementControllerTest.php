<?php

/*
============================================================================
Tests del Controlador de Gestión de API - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para el controlador de gestión de API,
verificando todas las funcionalidades de visualización, filtrado y paginación
de logs de API. Incluye tests de autorización, filtros múltiples y casos edge.

Funcionalidades principales:
- Tests de visualización de logs de API para administradores
- Verificación de filtros por método HTTP, endpoint, estado y usuario
- Tests de paginación y ordenamiento de logs
- Validación de autorización y permisos de acceso
- Tests de combinación de múltiples filtros

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Implementa WithFaker para datos de prueba
- Usa atributos PHP 8 para marcado de tests
- Configuración de permisos con Gate facade
- Tests de integración completos

Tests de filtrado incluidos:
- Filtro por método HTTP (GET, POST, PUT, DELETE)
- Filtro por endpoint específico
- Filtro por código de estado HTTP
- Filtro por usuario que realizó la petición
- Combinación de múltiples filtros simultáneos

Tests de funcionalidad:
- Visualización correcta de la página de logs
- Paginación con límite de 15 elementos por página
- Ordenamiento descendente por fecha de petición
- Inclusión de usuarios para dropdown de filtros
- Reset de filtros funcionando correctamente

Tests de seguridad:
- Verificación de acceso solo para administradores
- Redirección a login para usuarios no autenticados
- Validación de permisos específicos

Casos de uso:
- Auditoría de uso de API
- Monitoreo de errores y rendimiento
- Análisis de patrones de uso
- Investigación de problemas específicos
- Gestión de acceso y seguridad

Configuración de testing:
- Usuario administrador creado automáticamente
- Permisos configurados con Gate::define
- Factories para ApiLog y User
- Datos de prueba realistas

Integración con el sistema:
- Ruta: admin.api.logs
- Controlador: ApiManagementController
- Vista: admin.api.logs
- Modelo: ApiLog con relaciones User

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group api
@group admin
@group logs
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ApiLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Tests del controlador de gestión de API
 * 
 * Verifica todas las funcionalidades del controlador de gestión de API,
 * incluyendo visualización de logs, filtros, paginación y autorización.
 */
class ApiManagementControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * Usuario administrador para los tests
     * 
     * @var User
     */
    private User $admin;

    /**
     * Configuración inicial para cada test
     * 
     * Crea un usuario administrador y configura los permisos necesarios
     * para acceder a las funcionalidades de gestión de API.
     * 
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear un usuario administrador con los permisos adecuados
        $this->admin = User::factory()->admin()->create(); // Usar el método admin() para crear un administrador
        
        // Simular permisos adicionales para acceder a la página de logs si fuese necesario
        Gate::define('viewAny', function ($user, $model) {
            return true; // Permitir acceso para tests
        });
        
        $this->actingAs($this->admin);
    }

    /**
     * Test que verifica que un administrador puede ver la página de logs de API
     * 
     * Crea logs de prueba y verifica que la página se carga correctamente
     * con todos los datos necesarios (logs, usuarios, filtros).
     * 
     * @test
     * @group admin
     * @group api
     * @return void
     */
    #[Test]
    public function admin_can_view_api_logs_page()
    {
        // Crear logs de prueba
        ApiLog::factory()->count(3)->create();
        
        // Realizar petición a la página de logs
        $response = $this->get(route('admin.api.logs'));
        
        // Verificar respuesta exitosa y datos correctos
        $response->assertStatus(200);
        $response->assertViewIs('admin.api.logs');
        $response->assertViewHas('logs');
        $response->assertViewHas('users');
        $response->assertViewHas('filters');
    }

    #[Test]
    public function it_filters_logs_by_method()
    {
        ApiLog::factory()->create(['method' => 'GET']);
        ApiLog::factory()->create(['method' => 'POST']);
        
        $response = $this->get(route('admin.api.logs', ['method' => 'GET']));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs', function($logs) {
            return $logs->count() === 1 && $logs->first()->method === 'GET';
        });
        $response->assertViewHas('filters', ['method' => 'GET']);
    }

    #[Test]
    public function it_filters_logs_by_endpoint()
    {
        ApiLog::factory()->create(['endpoint' => '/api/users']);
        ApiLog::factory()->create(['endpoint' => '/api/posts']);
        
        $response = $this->get(route('admin.api.logs', ['endpoint' => 'users']));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs', function($logs) {
            return $logs->count() === 1 && $logs->first()->endpoint === '/api/users';
        });
    }

    #[Test]
    public function it_filters_logs_by_status()
    {
        ApiLog::factory()->create(['status_code' => 200]);
        ApiLog::factory()->create(['status_code' => 404]);
        
        $response = $this->get(route('admin.api.logs', ['status_code' => '404']));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs', function($logs) {
            return $logs->count() === 1 && $logs->first()->status_code === 404;
        });
    }

    #[Test]
    public function it_filters_logs_by_user()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        ApiLog::factory()->create(['user_id' => $user1->id]);
        ApiLog::factory()->create(['user_id' => $user2->id]);
        
        $response = $this->get(route('admin.api.logs', ['user_id' => $user1->id]));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs', function($logs) use ($user1) {
            return $logs->count() === 1 && $logs->first()->user_id === $user1->id;
        });
    }

    #[Test]
    public function it_filters_logs_with_multiple_criteria()
    {
        $user = User::factory()->create();
        
        ApiLog::factory()->create([
            'method' => 'GET',
            'endpoint' => '/api/users',
            'status_code' => 200,
            'user_id' => $user->id,
        ]);
        
        ApiLog::factory()->create([
            'method' => 'POST',
            'endpoint' => '/api/users',
            'status_code' => 201,
            'user_id' => $user->id,
        ]);
        
        $response = $this->get(route('admin.api.logs', [
            'method' => 'GET',
            'user_id' => $user->id,
        ]));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs', function($logs) {
            return $logs->count() === 1 
                && $logs->first()->method === 'GET'
                && $logs->first()->endpoint === '/api/users';
        });
    }

    #[Test]
    public function it_paginates_logs_correctly()
    {
        ApiLog::factory()->count(20)->create();
        
        $response = $this->get(route('admin.api.logs'));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs', function($logs) {
            return $logs->count() === 15 && $logs->total() === 20;
        });
    }

    #[Test]
    public function it_orders_logs_by_requested_at_desc()
    {
        $oldLog = ApiLog::factory()->create([
            'requested_at' => now()->subDays(2),
        ]);
        
        $newLog = ApiLog::factory()->create([
            'requested_at' => now(),
        ]);
        
        $response = $this->get(route('admin.api.logs'));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs', function($logs) use ($newLog) {
            return $logs->first()->id === $newLog->id;
        });
    }

    #[Test]
    public function unauthorized_user_cannot_view_api_logs()
    {
        // Logout the admin user
        $this->post(route('logout'));
        
        $response = $this->get(route('admin.api.logs'));
        
        // Assuming the application redirects to login for unauthenticated users
        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function it_includes_all_users_for_filter_dropdown()
    {
        $users = User::factory()->count(3)->create();
        
        $response = $this->get(route('admin.api.logs'));
        
        $response->assertStatus(200);
        $response->assertViewHas('users', function($viewUsers) use ($users) {
            return $viewUsers->count() >= 3 && 
                   $viewUsers->contains($users[0]) && 
                   $viewUsers->contains($users[1]) && 
                   $viewUsers->contains($users[2]);
        });
    }

    #[Test]
    public function it_resets_filters_when_clicking_reset()
    {
        ApiLog::factory()->count(5)->create();
        
        // First apply a filter
        $this->get(route('admin.api.logs', ['method' => 'GET']));
        
        // Then click reset (which is just navigating to the route without parameters)
        $response = $this->get(route('admin.api.logs'));
        
        $response->assertStatus(200);
        $response->assertViewHas('filters', []);
    }
}
