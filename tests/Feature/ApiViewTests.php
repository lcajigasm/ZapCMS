<?php

/*
============================================================================
Tests de Funcionalidades de Vistas de API - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las vistas de administración
de API y su renderizado correcto. Cubre la visualización de logs de API,
elementos de interfaz, formularios de filtrado, compatibilidad con modo
oscuro y manejo de diferentes estados de datos en el dashboard administrativo.

Funcionalidades principales:
- Tests de renderizado correcto de vistas de logs de API
- Visualización de campos de logs (método, endpoint, estado, fecha)
- Manejo de usuarios autenticados vs invitados (guest)
- Compatibilidad con modo oscuro (dark mode)
- Renderizado de formularios de filtrado
- Visualización de detalles en modales
- Aplicación de clases CSS según código de estado
- Manejo de casos edge (fechas nulas, usuarios nulos)

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios para tests de autenticación
- Tests de elementos de vista específicos
- Verificación de clases CSS y estilos
- Tests de internacionalización (__())
- Validación de formularios HTML
- Tests de compatibilidad visual

Tests de funcionalidades incluidos:
- Vista de logs se renderiza correctamente
- Muestra requested_at en lugar de created_at
- Maneja fechas nulas graciosamente
- Muestra endpoint correctamente
- Muestra nombre de usuario o "guest"
- Elementos compatibles con modo oscuro
- Formulario de filtros se renderiza
- Detalles de logs en modal
- Clases de color según código de estado

Casos de uso:
- Administradores visualizando logs de API
- Interfaz responsive y accesible
- Experiencia de usuario consistente
- Soporte para temas claro/oscuro
- Filtrado visual de logs
- Detalles expandidos de logs

Configuración de testing:
- Usuario administrador autenticado automáticamente
- Factory de usuarios para tests de relaciones
- Datos de prueba con diferentes estados
- Tests de elementos HTML específicos
- Verificación de clases CSS

Integración con el sistema:
- Vista: admin.api.logs
- Rutas: admin.api.logs
- Controlador: Admin\ApiController
- Modelo: ApiLog, User
- Internacionalización: __('api.guest'), __('common.filter')
- CSS: Tailwind CSS con soporte dark mode

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group api
@group views
@group admin
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ApiLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ApiViewTests extends TestCase
{
    use RefreshDatabase;
    
    protected User $admin;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear un usuario administrador y autenticarlo
        $this->admin = User::factory()->create(['name' => 'Admin User']);
        $this->actingAs($this->admin);
    }
    
    #[Test]
    public function it_renders_logs_view_correctly()
    {
        // Arrange
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => $this->admin->id,
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert
        $response->assertStatus(200);
        $response->assertViewIs('admin.api.logs');
        $response->assertSee('GET');
        $response->assertSee('/api/test');
        $response->assertSee('200');
        $response->assertSee('Admin User');
    }
    
    #[Test]
    public function it_displays_requested_at_not_created_at()
    {
        // Arrange
        $date = now()->subDay();
        $formattedDate = $date->format('Y-m-d H:i:s');
        
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => $date,
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Verificar que muestra requested_at correctamente
        $response->assertStatus(200);
        $response->assertSee($formattedDate);
    }
    
    #[Test]
    public function it_handles_null_requested_at_gracefully()
    {
        // Arrange - Crear un log sin requested_at (aunque normalmente no debería ocurrir)
        // Para simular este caso, usaremos DB directamente para evitar validaciones
        DB::table('api_logs')->insert([
            'method' => 'GET',
            'endpoint' => '/api/test-null-date',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Verificar que maneja el caso null adecuadamente
        $response->assertStatus(200);
        $response->assertSee('-');
    }
    
    #[Test]
    public function it_displays_endpoint_not_path()
    {
        // Arrange
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/specific-endpoint',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Verificar que muestra 'endpoint' correctamente
        $response->assertStatus(200);
        $response->assertSee('/api/specific-endpoint');
    }
    
    #[Test]
    public function it_displays_user_name_or_guest_correctly()
    {
        // Arrange - Crear un log con usuario
        $user = User::factory()->create(['name' => 'Test User']);
        $apiLogWithUser = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/with-user',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => $user->id,
        ]);
        
        // Crear un log sin usuario (guest)
        $apiLogWithoutUser = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/no-user',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => null,
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert
        $response->assertStatus(200);
        $response->assertSee('Test User');
        $response->assertSee(__('api.guest'));
    }
    
    #[Test]
    public function it_renders_dark_mode_compatible_elements()
    {
        // Arrange
        ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Verificar clases CSS para modo oscuro
        $response->assertStatus(200);
        $response->assertSee('dark:text-gray-200', false);
        $response->assertSee('dark:bg-gray-800', false);
        $response->assertSee('dark:text-gray-100', false);
    }
    
    #[Test]
    public function it_renders_filter_form_correctly()
    {
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Verificar elementos del formulario
        $response->assertStatus(200);
        $response->assertSee(__('common.filter'));
        $response->assertSee(__('common.reset'));
        $response->assertSee('name="method"', false);
        $response->assertSee('name="status_code"', false);
        $response->assertSee('name="date_from"', false);
        $response->assertSee('name="date_to"', false);
    }
    
    #[Test]
    public function it_shows_log_details_in_modal()
    {
        // Arrange
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test-modal',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => $this->admin->id,
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Verificar que existe modal con detalles
        $response->assertStatus(200);
        $response->assertSee(__('common.view'));
        $response->assertSee('view-log-' . $apiLog->id, false);
        $response->assertSee(__('api.log_details'));
    }
    
    #[Test]
    public function it_applies_appropriate_color_class_based_on_status_code()
    {
        // Arrange
        $successLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/success',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        $errorLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/error',
            'ip_address' => '192.168.1.1',
            'status_code' => 500,
            'requested_at' => now(),
        ]);
        
        // Act
        $response = $this->get(route('admin.api.logs'));
        
        // Assert - Verificar clases de color basadas en el status
        $response->assertStatus(200);
        $response->assertSee('text-green-600', false);
        $response->assertSee('text-red-600', false);
    }
}
