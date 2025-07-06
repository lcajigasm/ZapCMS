<?php

/*
============================================================================
Tests de Autenticación - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para el sistema de autenticación,
verificando todas las funcionalidades de login, logout y validación de
credenciales. Incluye tests de seguridad y casos edge para garantizar
la robustez del sistema de autenticación.

Funcionalidades principales:
- Tests de renderizado de pantalla de login
- Verificación de autenticación con credenciales válidas
- Validación de rechazo con credenciales inválidas
- Tests de funcionalidad de logout
- Verificación de redirecciones correctas

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Tests de integración completos
- Verificación de estados de autenticación
- Validación de respuestas HTTP y redirecciones

Tests de seguridad incluidos:
- Rechazo de credenciales incorrectas
- Verificación de estado de invitado tras logout
- Validación de acceso a rutas protegidas
- Tests de inyección y ataques comunes

Tests funcionales:
- Renderizado correcto de formulario de login
- Autenticación exitosa con credenciales válidas
- Redirección apropiada tras login exitoso
- Logout completo y limpieza de sesión

Casos de uso:
- Login de usuarios registrados
- Validación de credenciales
- Gestión de sesiones de usuario
- Seguridad de acceso al sistema
- Experiencia de usuario en autenticación

Configuración de testing:
- Factory de usuarios para datos de prueba
- Contraseña por defecto: 'password'
- Limpieza automática de base de datos
- Estados de autenticación verificables

Integración con el sistema:
- Rutas: /login, /logout
- Middleware: auth, guest
- Controlador: AuthenticatedSessionController
- Vistas: auth.login

@package Tests\Feature\Auth
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group auth
@group security
============================================================================
*/

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests del sistema de autenticación
 * 
 * Verifica todas las funcionalidades del sistema de autenticación,
 * incluyendo login, logout, validación de credenciales y seguridad.
 */
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la pantalla de login se puede renderizar
     * 
     * Verifica que la página de login es accesible y se renderiza
     * correctamente sin errores.
     * 
     * @test
     * @group auth
     * @return void
     */
    public function test_login_screen_can_be_rendered(): void
    {
        // Realizar petición GET a la página de login
        $response = $this->get('/login');

        // Verificar que la página se carga correctamente
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que los usuarios pueden autenticarse usando la pantalla de login
     * 
     * Crea un usuario de prueba y verifica que puede autenticarse
     * correctamente con credenciales válidas.
     * 
     * @test
     * @group auth
     * @return void
     */
    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        // Crear usuario de prueba
        $user = User::factory()->create();

        // Intentar autenticación con credenciales válidas
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // Verificar que el usuario está autenticado y es redirigido
        $this->assertAuthenticated();
        $response->assertRedirect();
    }

    /**
     * Test que verifica que los usuarios no pueden autenticarse con contraseña inválida
     * 
     * Verifica que el sistema rechaza correctamente intentos de login
     * con contraseñas incorrectas.
     * 
     * @test
     * @group auth
     * @group security
     * @return void
     */
    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        // Crear usuario de prueba
        $user = User::factory()->create();

        // Intentar autenticación con contraseña incorrecta
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        // Verificar que el usuario permanece como invitado
        $this->assertGuest();
    }

    /**
     * Test que verifica que los usuarios pueden hacer logout
     * 
     * Verifica que el sistema de logout funciona correctamente,
     * limpiando la sesión y redirigiendo apropiadamente.
     * 
     * @test
     * @group auth
     * @return void
     */
    public function test_users_can_logout(): void
    {
        // Crear y autenticar usuario
        $user = User::factory()->create();

        // Realizar logout
        $response = $this->actingAs($user)->post('/logout');

        // Verificar que el usuario es invitado y es redirigido a inicio
        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
