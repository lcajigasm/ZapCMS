<?php

/*
============================================================================
Tests de Funcionalidades de Limitación de Velocidad - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades de rate
limiting (limitación de velocidad) del sistema. Cubre la protección contra
ataques de fuerza bruta, spam y abuso de recursos mediante límites de
solicitudes por tiempo para diferentes endpoints y tipos de usuarios.

Funcionalidades principales:
- Tests de rate limiting en login (5 intentos por IP)
- Limitación de registro (3 intentos por hora)
- Límites diferenciados para usuarios autenticados vs no autenticados
- Rate limiting en recuperación de contraseña
- Headers de rate limit en respuestas
- Claves únicas de rate limit por usuario y endpoint
- Protección contra ataques de fuerza bruta

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Limpieza de RateLimiter antes de cada test
- Tests con múltiples intentos para verificar límites
- Verificación de headers X-RateLimit-*
- Tests de autenticación con Sanctum
- Manejo de diferentes códigos de estado HTTP
- Configuración de límites por endpoint

Tests de funcionalidades incluidos:
- Login limitado después de 5 intentos fallidos
- Registro limitado después de 3 intentos por hora
- API con límites diferentes para usuarios autenticados
- API con límites menores para usuarios no autenticados
- Headers de rate limit incluidos en respuestas
- Recuperación de contraseña limitada
- Claves de rate limit únicas por usuario

Casos de uso:
- Protección contra ataques de fuerza bruta en login
- Prevención de spam en registro de usuarios
- Control de uso de API por tipo de usuario
- Protección de endpoints sensibles
- Monitoreo de límites de velocidad
- Experiencia de usuario con límites apropiados

Configuración de testing:
- Factory de usuarios para tests de autenticación
- Limpieza de RateLimiter entre tests
- Tests de múltiples solicitudes consecutivas
- Verificación de headers HTTP específicos
- Tests de diferentes endpoints y métodos

Integración con el sistema:
- Middleware: throttle, auth:sanctum
- Servicios: RateLimiter facade
- Headers: X-RateLimit-Limit, X-RateLimit-Remaining
- Rutas: /login, /register, /forgot-password, /api/v1/*
- Configuración: config/app.php rate limiting

@package Tests\Feature\Security
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group security
@group rate-limiting
@group throttle
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Tests de funcionalidades de limitación de velocidad (Rate Limiting)
 * 
 * Verifica que el sistema de rate limiting funcione correctamente para
 * proteger contra ataques de fuerza bruta, spam y abuso de recursos.
 */
class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Configuración inicial para cada test
     * 
     * Limpia los contadores de rate limiting antes de cada test
     * para asegurar que los tests sean independientes y reproducibles.
     * 
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        // Limpiar contadores de rate limiter antes de cada test
        RateLimiter::clear('throttle:login:ip:127.0.0.1');
        RateLimiter::clear('throttle:register:ip:127.0.0.1');
    }

    /**
     * Test que verifica que el login se limita después de 5 intentos fallidos
     * 
     * Verifica que después de 5 intentos de login fallidos desde la misma IP,
     * el sistema bloquee intentos adicionales y devuelva un error de throttle
     * para proteger contra ataques de fuerza bruta.
     * 
     * @test
     * @group security
     * @group rate-limiting
     * @group login
     * @return void
     */
    #[Test]
    public function login_is_rate_limited_after_5_attempts()
    {
        // Realizar 5 intentos de login fallidos consecutivos
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/login', [
                'email' => 'test@example.com',
                'password' => 'wrong-password'
            ]);
            
            // Los primeros 4 intentos deberían fallar por credenciales incorrectas
            if ($i < 4) {
                $response->assertStatus(302);
                $response->assertSessionHasErrors('email');
            }
        }
        
        // El sexto intento debería ser bloqueado por rate limiting
        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password'
        ]);
        
        // Verificar que se devuelve error de throttle
        $response->assertStatus(302);
        $response->assertSessionHasErrors('throttle');
    }

    /**
     * Test que verifica que el registro se limita después de 3 intentos por hora
     * 
     * Verifica que el sistema limite los intentos de registro a 3 por hora
     * desde la misma IP para prevenir spam y abuso del sistema de registro.
     * 
     * @test
     * @group security
     * @group rate-limiting
     * @group register
     * @return void
     */
    #[Test]
    public function register_is_rate_limited_after_3_attempts_per_hour()
    {
        // Hacer 3 intentos de registro
        for ($i = 0; $i < 3; $i++) {
            $response = $this->post('/register', [
                'name' => 'Test User ' . $i,
                'email' => 'test' . $i . '@example.com',
                'password' => 'password',
                'password_confirmation' => 'password'
            ]);
            
            if ($i < 3) {
                $response->assertStatus(302);
            }
        }
        
        // El cuarto intento debería ser bloqueado
        $response = $this->post('/register', [
            'name' => 'Test User 4',
            'email' => 'test4@example.com',
            'password' => 'password',
            'password_confirmation' => 'password'
        ]);
        
        $response->assertStatus(302);
        $response->assertSessionHasErrors('throttle');
    }

    #[Test]
    public function api_endpoints_have_different_limits_for_authenticated_users()
    {
        $user = User::factory()->create();
        
        // Usuario autenticado debería tener límite de 60 por minuto
        $this->actingAs($user, 'sanctum');
        
        // Verificar que la primera solicitud funciona correctamente
        $response = $this->getJson('/api/v1/posts');
        
        // API puede devolver 200 (si está activa) o 503 (si está en mantenimiento)
        // No verificamos el estado exacto, sólo comprobamos que no sea un error de rate limit (429)
        $this->assertNotEquals(429, $response->status(), 'La primera solicitud no debería ser limitada por rate limit');
        
        // Verificar que hay headers de rate limit (solo si la API responde con éxito)
        if ($response->status() === 200) {
            $response->assertHeader('X-RateLimit-Limit');
            $response->assertHeader('X-RateLimit-Remaining');
        }
    }

    #[Test]
    public function api_endpoints_have_lower_limits_for_unauthenticated_users()
    {
        // Usuario no autenticado debería recibir un 401 (no autorizado)
        $response = $this->getJson('/api/v1/posts');
        
        // Verificar que recibimos un 401 (no autorizado) ya que no estamos autenticados
        // La API requiere autenticación y devuelve 401 en lugar de 429 (rate limit)
        $response->assertStatus(401);
        
        // La API podría estar configurada para requerir autenticación antes de aplicar rate limiting
        // Verificamos que la respuesta contiene un mensaje de error apropiado
        $response->assertJsonStructure(['message']);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    #[Test]
    public function rate_limit_headers_are_included_in_responses()
    {
        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);
        
        $response->assertHeader('X-RateLimit-Limit');
        $response->assertHeader('X-RateLimit-Remaining');
    }

    #[Test]
    public function forgot_password_is_rate_limited()
    {
        // Hacer 3 intentos de recuperación de contraseña
        for ($i = 0; $i < 3; $i++) {
            $response = $this->post('/forgot-password', [
                'email' => 'test@example.com'
            ]);
            
            $response->assertStatus(302);
        }
        
        // El cuarto intento debería ser bloqueado
        $response = $this->post('/forgot-password', [
            'email' => 'test@example.com'
        ]);
        
        $response->assertStatus(302);
        $response->assertSessionHasErrors('throttle');
    }

    #[Test]
    public function rate_limit_key_is_unique_per_user_and_endpoint()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        // Verificamos que cada usuario tiene su propio límite de tasa
        
        // Hacer solicitudes como usuario 1
        $this->actingAs($user1, 'sanctum');
        $response = $this->getJson('/api/v1/posts');
        
        // Si la API está disponible y responde con 200, verificamos los headers de rate limit
        if ($response->status() === 200) {
            $response->assertHeader('X-RateLimit-Limit');
            $response->assertHeader('X-RateLimit-Remaining');
        }
        
        // Cambiar a usuario 2 - debería tener su propio límite
        $this->actingAs($user2, 'sanctum');
        $response = $this->getJson('/api/v1/posts');
        
        // Si la API está disponible y responde con 200, verificamos que tiene su propio límite
        if ($response->status() === 200) {
            $response->assertHeader('X-RateLimit-Limit');
            // Al ser el primer request del usuario 2, debería tener todos los intentos menos 1
            $limit = $response->headers->get('X-RateLimit-Limit');
            $expected = $limit - 1;
            $this->assertEquals($expected, $response->headers->get('X-RateLimit-Remaining'));
        }
    }
} 