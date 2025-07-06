<?php

/*
============================================================================
Tests de Funcionalidades de Logs de API - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para el modelo ApiLog y sus
funcionalidades relacionadas. Cubre la creación, recuperación, relaciones
y métodos auxiliares del sistema de logging de API, incluyendo validación
de datos, casting de atributos y clasificación de códigos de estado.

Funcionalidades principales:
- Tests de creación y recuperación de logs de API
- Relaciones con el modelo User
- Casting correcto de atributos (fechas, enteros)
- Métodos de clasificación de códigos de estado HTTP
- Generación de clases CSS para colores de estado
- Manejo de usuarios nulos en logs
- Validación de estructura de datos

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios para tests de relaciones
- Tests de métodos auxiliares del modelo
- Verificación de casting de atributos
- Tests de diferentes códigos de estado HTTP
- Validación de relaciones Eloquent
- Tests de casos edge (usuarios nulos)

Tests de funcionalidades incluidos:
- Crear y recuperar log de API correctamente
- Relación belongsTo con User funciona
- Casting correcto de atributos (fechas, enteros)
- Determinación de códigos de estado exitosos
- Determinación de códigos de estado de error
- Generación correcta de clases CSS de color
- Manejo de user_id nulo

Casos de uso:
- Logging automático de peticiones API
- Monitoreo de uso de API por usuario
- Análisis de errores y rendimiento
- Auditoría de acceso a endpoints
- Visualización de logs en dashboard admin
- Reportes de uso de API

Configuración de testing:
- Factory de usuarios para tests de relaciones
- Datos de prueba con diferentes códigos de estado
- Tests de métodos auxiliares del modelo
- Verificación de estructura de base de datos
- Tests de casos con y sin usuario

Integración con el sistema:
- Modelo: ApiLog
- Relaciones: belongsTo User
- Middleware: API logging middleware
- Base de datos: tabla api_logs
- Dashboard: visualización de logs para admins

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group api
@group logging
@group model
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

/**
 * Tests de funcionalidades de logs de API
 * 
 * Verifica que el modelo ApiLog y sus métodos auxiliares funcionen
 * correctamente para el sistema de logging de peticiones API.
 */
class ApiLogTests extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que se puede crear y recuperar un log de API
     * 
     * Verifica que el modelo ApiLog puede ser creado con todos los campos
     * requeridos y que los datos se persisten correctamente en la base
     * de datos con los tipos de datos apropiados.
     * 
     * @test
     * @group api
     * @group logging
     * @group model
     * @return void
     */
    #[Test]
    public function it_can_create_and_retrieve_api_log()
    {
        // Arrange
        $user = User::factory()->create();
        
        // Act
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => $user->id,
        ]);
        
        // Assert
        $this->assertDatabaseHas('api_logs', [
            'id' => $apiLog->id,
            'method' => 'GET',
            'endpoint' => '/api/test',
            'status_code' => 200,
        ]);
        
        $retrievedLog = ApiLog::find($apiLog->id);
        $this->assertInstanceOf(ApiLog::class, $retrievedLog);
        $this->assertEquals('GET', $retrievedLog->method);
        $this->assertEquals(200, $retrievedLog->status_code);
    }
    
    #[Test]
    public function it_belongs_to_a_user()
    {
        // Arrange
        $user = User::factory()->create(['name' => 'Test User']);
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => $user->id,
        ]);
        
        // Act
        $retrievedLog = ApiLog::with('user')->find($apiLog->id);
        
        // Assert
        $this->assertInstanceOf(User::class, $retrievedLog->user);
        $this->assertEquals($user->id, $retrievedLog->user->id);
        $this->assertEquals('Test User', $retrievedLog->user->name);
    }
    
    #[Test]
    public function it_correctly_casts_attributes()
    {
        // Arrange
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => '2025-05-10 10:00:00',
        ]);
        
        // Act
        $retrievedLog = ApiLog::find($apiLog->id);
        
        // Assert
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $retrievedLog->requested_at);
        $this->assertIsInt($retrievedLog->status_code);
    }
    
    #[Test]
    public function it_determines_successful_status_code()
    {
        // Arrange
        $successLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        $errorLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 404,
            'requested_at' => now(),
        ]);
        
        // Assert
        $this->assertTrue($successLog->isSuccessful());
        $this->assertFalse($errorLog->isSuccessful());
    }
    
    #[Test]
    public function it_determines_error_status_code()
    {
        // Arrange
        $successLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        $errorLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 404,
            'requested_at' => now(),
        ]);
        
        // Assert
        $this->assertFalse($successLog->isError());
        $this->assertTrue($errorLog->isError());
    }
    
    #[Test]
    public function it_generates_correct_status_color_class()
    {
        // Arrange
        $successLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
        ]);
        
        $clientErrorLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 404,
            'requested_at' => now(),
        ]);
        
        $serverErrorLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 500,
            'requested_at' => now(),
        ]);
        
        // Assert
        $this->assertEquals('text-green-600 dark:text-green-400', $successLog->getStatusColorClass());
        $this->assertEquals('text-yellow-600 dark:text-yellow-400', $clientErrorLog->getStatusColorClass());
        $this->assertEquals('text-red-600 dark:text-red-400', $serverErrorLog->getStatusColorClass());
    }
    
    #[Test]
    public function it_can_handle_null_user_id()
    {
        // Arrange
        $apiLog = ApiLog::create([
            'method' => 'GET',
            'endpoint' => '/api/test',
            'ip_address' => '192.168.1.1',
            'status_code' => 200,
            'requested_at' => now(),
            'user_id' => null,
        ]);
        
        // Act
        $retrievedLog = ApiLog::with('user')->find($apiLog->id);
        
        // Assert
        $this->assertNull($retrievedLog->user);
    }
}
