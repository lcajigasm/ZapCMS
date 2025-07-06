<?php

/*
============================================================================
Tests de Funcionalidades de Confirmación de Contraseña - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades de
confirmación de contraseña del sistema de autenticación. Cubre el proceso
de re-autenticación mediante confirmación de contraseña para operaciones
sensibles que requieren validación adicional de identidad.

Funcionalidades principales:
- Tests de renderizado de pantalla de confirmación
- Proceso de confirmación exitosa de contraseña
- Validación de contraseña para confirmación
- Manejo de contraseñas incorrectas
- Redirecciones después de confirmación
- Seguridad en operaciones sensibles

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Tests de autenticación requerida
- Verificación de validación de contraseñas
- Tests de errores de sesión
- Verificación de redirecciones apropiadas
- Middleware de confirmación de contraseña

Tests de funcionalidades incluidos:
- Pantalla de confirmación de contraseña se renderiza correctamente
- Contraseña puede ser confirmada exitosamente
- Contraseña no se confirma con contraseña inválida

Casos de uso:
- Usuario accede a operación sensible que requiere confirmación
- Re-autenticación para operaciones críticas
- Validación de identidad antes de cambios importantes
- Prevención de acceso no autorizado a funciones sensibles
- Experiencia de usuario en confirmación de identidad

Configuración de testing:
- Factory de usuarios con contraseñas conocidas
- Tests de rutas de confirmación
- Verificación de estados de sesión
- Validación de errores y redirecciones

Integración con el sistema:
- Rutas: /confirm-password (GET, POST)
- Controlador: ConfirmablePasswordController
- Middleware: auth, password.confirm
- Validación: password
- Sesión: password_confirmed_at

@package Tests\Feature\Auth
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group auth
@group password
@group confirmation
============================================================================
*/

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de funcionalidades de confirmación de contraseña
 * 
 * Verifica que el sistema de confirmación de contraseña funcione correctamente
 * para operaciones sensibles que requieren re-autenticación del usuario.
 */
class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la pantalla de confirmación se renderiza correctamente
     * 
     * Verifica que los usuarios autenticados puedan acceder a la pantalla
     * de confirmación de contraseña cuando sea requerida para operaciones
     * sensibles del sistema.
     * 
     * @test
     * @group auth
     * @group password
     * @group confirmation
     * @return void
     */
    public function test_confirm_password_screen_can_be_rendered(): void
    {
        // Crear usuario para la prueba
        $user = User::factory()->create();

        // Acceder a la pantalla de confirmación como usuario autenticado
        $response = $this->actingAs($user)->get('/confirm-password');

        // Verificar que la pantalla se carga correctamente
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que la contraseña puede ser confirmada exitosamente
     * 
     * Verifica que cuando un usuario proporciona su contraseña correcta
     * en el formulario de confirmación, el sistema la acepte y permita
     * continuar con la operación sensible solicitada.
     * 
     * @test
     * @group auth
     * @group password
     * @group confirmation
     * @group success
     * @return void
     */
    public function test_password_can_be_confirmed(): void
    {
        // Crear usuario para la prueba
        $user = User::factory()->create();

        // Confirmar contraseña proporcionando la contraseña correcta
        $response = $this->actingAs($user)->post('/confirm-password', [
            'password' => 'password',
        ]);

        // Verificar redirección exitosa y ausencia de errores
        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    /**
     * Test que verifica que la contraseña no se confirma con contraseña inválida
     * 
     * Verifica que cuando un usuario proporciona una contraseña incorrecta
     * en el formulario de confirmación, el sistema rechace la confirmación
     * y muestre errores de validación apropiados.
     * 
     * @test
     * @group auth
     * @group password
     * @group confirmation
     * @group security
     * @return void
     */
    public function test_password_is_not_confirmed_with_invalid_password(): void
    {
        // Crear usuario para la prueba
        $user = User::factory()->create();

        // Intentar confirmar con contraseña incorrecta
        $response = $this->actingAs($user)->post('/confirm-password', [
            'password' => 'wrong-password',
        ]);

        // Verificar que se producen errores de validación
        $response->assertSessionHasErrors();
    }
}
