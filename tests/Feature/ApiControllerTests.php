<?php

/*
============================================================================
Tests de Funcionalidades del Controlador de API - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para el controlador de administración
de API y sus funcionalidades relacionadas. Cubre el acceso a logs de API,
filtrado de datos, paginación y control de acceso para administradores
del sistema de gestión de contenidos.

Funcionalidades principales:
- Tests de acceso a página de logs de API para administradores
- Filtrado de logs por método HTTP (GET, POST, etc.)
- Filtrado por código de estado HTTP
- Filtrado por rango de fechas
- Filtrado por usuario específico
- Combinación de múltiples filtros
- Ordenamiento de logs por fecha descendente
- Paginación de resultados con preservación de filtros
- Control de acceso para usuarios no autorizados

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios para tests de autenticación
- Tests de vistas y datos de vista
- Verificación de rutas y parámetros
- Tests de filtros de consulta
- Validación de paginación
- Tests de autorización y control de acceso

Tests de funcionalidades incluidos:
- Admin puede acceder a página de logs de API
- Logs ordenados por fecha descendente
- Filtrado por método HTTP funciona
- Filtrado por código de estado funciona
- Filtrado por rango de fechas funciona
- Filtrado por usuario específico funciona
- Combinación de múltiples filtros
- Paginación preserva filtros aplicados
- Usuarios no autorizados no pueden acceder

Casos de uso:
- Administradores monitoreando uso de API
- Análisis de errores y rendimiento de API
- Auditoría de acceso a endpoints
- Filtrado de logs para debugging
- Reportes de uso por usuario
- Monitoreo de actividad sospechosa

Configuración de testing:
- Usuario administrador autenticado automáticamente
- Factory de usuarios para tests de relaciones
- Datos de prueba con diferentes parámetros
- Tests de rutas con parámetros de filtro
- Verificación de datos de vista

Integración con el sistema:
- Rutas: admin.api.logs
- Controlador: Admin\ApiController
- Vista: admin.api.logs
- Modelo: ApiLog
- Middleware: auth, admin
- Paginación: Laravel pagination

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group api
@group admin
@group controller
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ApiLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ApiControllerTests extends TestCase
{
    use RefreshDatabase;
    
    protected User $admin;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear un usuario administrador y autenticarlo
        $this->admin = User::factory()->create();
        $this->actingAs($this->admin);
    }
    
    #[Test]
    public function admin_can_access_api_logs_page()
    {
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert
        $response->assertStatus(200);
        $response->assertViewIs('admin.api.logs');
        $response->assertViewHas('logs');
    }
    
    #[Test]
    public function api_logs_are_ordered_by_requested_at_desc()
    {
        // Arrange - Crear logs con diferentes fechas
        $olderLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/older',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now()->subDays(2),
        ]);
        
        $newerLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/newer',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - El log más reciente debe aparecer primero
        $logs = $response->viewData('logs');
        $this->assertEquals($newerLog->id, $logs->first()->id);
    }
    
    #[Test]
    public function it_can_filter_logs_by_method()
    {
        // Arrange
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        ApiLog::create([
            'method' => 'POST',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 201,
            'requested_at' => now(),
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs', ['method' => 'GET']));
        
        // Assert
        $logs = $response->viewData('logs');
        $this->assertEquals(1, $logs->count());
        $this->assertEquals('GET', $logs->first()->method);
    }
    
    #[Test]
    public function it_can_filter_logs_by_status_code()
    {
        // Arrange
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 404,
            'requested_at' => now(),
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs', ['status_code' => 404]));
        
        // Assert
        $logs = $response->viewData('logs');
        $this->assertEquals(1, $logs->count());
        $this->assertEquals(404, $logs->first()->status_code);
    }
    
    #[Test]
    public function it_can_filter_logs_by_date_range()
    {
        // Arrange
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/old',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => '2025-01-01 10:00:00',
        ]);
        
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/recent',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => '2025-05-01 10:00:00',
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs', [
            'date_from' => '2025-04-01',
            'date_to' => '2025-05-31'
        ]));
        
        // Assert
        $logs = $response->viewData('logs');
        $this->assertEquals(1, $logs->count());
        $this->assertEquals('/api/recent', $logs->first()->endpoint);
    }
    
    #[Test]
    public function it_can_filter_logs_by_user_id()
    {
        // Arrange
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/user1',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => $user1->id,
        ]);
        
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/user2',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => $user2->id,
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs', ['user_id' => $user1->id]));
        
        // Assert
        $logs = $response->viewData('logs');
        $this->assertEquals(1, $logs->count());
        $this->assertEquals('/api/user1', $logs->first()->endpoint);
        $this->assertEquals($user1->id, $logs->first()->user_id);
    }
    
    #[Test]
    public function it_can_combine_multiple_filters()
    {
        // Arrange
        $user = User::factory()->create();
        
        // Log que debe coincidir con todos los filtros
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/match',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => '2025-05-01 10:00:00',
            'user_id' => $user->id,
        ]);
        
        // Logs que coinciden parcialmente con los filtros
        ApiLog::create([
            'method' => 'POST', // Método diferente
            'endpoint' => '/api/nomatch1',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => '2025-05-01 10:00:00',
            'user_id' => $user->id,
        ]);
        
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/nomatch2',
            'ip_address' => '192.168.1.1',
            'status_code' => 404, // Status diferente
            'requested_at' => '2025-05-01 10:00:00',
            'user_id' => $user->id,
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs', [
            'method' => 'GET',
            'status_code' => 200,
            'date_from' => '2025-04-01',
            'date_to' => '2025-05-31',
            'user_id' => $user->id
        ]));
        
        // Assert
        $logs = $response->viewData('logs');
        $this->assertEquals(1, $logs->count());
        $this->assertEquals('/api/match', $logs->first()->endpoint);
    }
    
    #[Test]
    public function it_correctly_displays_endpoints_not_paths()
    {
        // Arrange
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test-endpoint', // Nótese que usamos 'endpoint', no 'path'
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Comprobamos que el endpoint se muestra correctamente
        $response->assertSee('/api/test-endpoint');
    }
    
    #[Test]
    public function it_shows_pagination_when_needed()
    {
        // Arrange - Crear 20 logs (más de una página)
        for ($i = 0; $i < 20; $i++) {
            ApiLog::create([
                'method' => 'GET',
                'endpoint' => "/api/test-{$i}",
                'ip_address' => '192.168.1.1',
                'status_code' => 200,
                'requested_at' => now()->subMinutes($i),
            ]);
        }
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Comprobar que existe paginación
        $response->assertSee('pagination');
        
        // Verificar que solo se muestran 15 registros por página
        $logs = $response->viewData('logs');
        $this->assertEquals(15, $logs->count());
        $this->assertEquals(20, $logs->total());
    }
    
    #[Test]
    public function pagination_preserves_applied_filters()
    {
        // Arrange - Crear 20 logs con el mismo método
        for ($i = 0; $i < 20; $i++) {
            ApiLog::create([
                'method' => 'POST',
                'endpoint' => "/api/test-{$i}",
                'ip_address' => '192.168.1.1',
                'status_code' => 200,
                'requested_at' => now()->subMinutes($i),
            ]);
        }
        
        // Act - Solicitar la primera página filtrada por método
        $response = $this->get(route('admin.api.logs', ['method' => 'POST']));
        
        // Assert - Verificar que los enlaces de paginación contienen el filtro
        $response->assertSee('method=POST', false);
    }
    
    #[Test]
    public function unauthorized_user_cannot_access_api_logs()
    {
        // Arrange - Desautenticar al usuario
        $this->post(route('logout'));
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Debe redirigir al login
        $response->assertRedirect(route('login'));
    }
}
