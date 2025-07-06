<?php

/*
============================================================================
Tests de Funcionalidades de Reset de Contraseña - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades de reset
de contraseña del sistema de autenticación. Cubre el proceso completo desde
la solicitud de reset hasta la confirmación de nueva contraseña, incluyendo
validación de tokens, notificaciones por email y experiencia de usuario.

Funcionalidades principales:
- Tests de renderizado de formulario de solicitud de reset
- Solicitud de enlace de reset de contraseña
- Envío de notificaciones por email
- Renderizado de formulario de reset con token
- Proceso completo de reset de contraseña
- Validación de tokens de reset

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Fake de notificaciones para testing
- Verificación de envío de notificaciones específicas
- Tests de rutas públicas de reset
- Validación de tokens y redirecciones

Tests de funcionalidades incluidos:
- Pantalla de solicitud de reset se renderiza correctamente
- Enlace de reset puede ser solicitado
- Pantalla de reset con token se renderiza correctamente
- Contraseña puede ser reseteada con token válido

Casos de uso:
- Usuario olvida su contraseña y solicita reset
- Recepción de email con enlace de reset
- Acceso al formulario de reset mediante token
- Establecimiento de nueva contraseña
- Validación de seguridad en el proceso

Configuración de testing:
- Factory de usuarios para datos de prueba
- Fake de notificaciones para verificación
- Tests de rutas de reset de contraseña
- Verificación de redirecciones y sesiones

Integración con el sistema:
- Rutas: /forgot-password (GET, POST), /reset-password (GET, POST)
- Controlador: PasswordResetLinkController, NewPasswordController
- Notificación: ResetPasswordNotification
- Middleware: guest, throttle
- Servicios: Password broker, Notification

@package Tests\Feature\Auth
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group auth
@group password
@group reset
============================================================================
*/

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Tests de funcionalidades de reset de contraseña
 * 
 * Verifica que el sistema de reset de contraseña funcione correctamente,
 * incluyendo solicitud, notificaciones, validación y proceso completo.
 */
class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la pantalla de solicitud de reset se renderiza correctamente
     * 
     * Verifica que la página de solicitud de enlace de reset de contraseña
     * sea accesible y se muestre correctamente a los usuarios que han
     * olvidado su contraseña.
     * 
     * @test
     * @group auth
     * @group password
     * @group reset
     * @return void
     */
    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        // Acceder a la página de solicitud de reset de contraseña
        $response = $this->get('/forgot-password');

        // Verificar que la página se carga correctamente
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que el enlace de reset puede ser solicitado
     * 
     * Verifica que cuando un usuario proporciona su email para solicitar
     * un reset de contraseña, se envíe la notificación correspondiente
     * con el enlace de reset.
     * 
     * @test
     * @group auth
     * @group password
     * @group reset
     * @group notifications
     * @return void
     */
    public function test_reset_password_link_can_be_requested(): void
    {
        // Configurar fake de notificaciones para testing
        Notification::fake();

        // Crear usuario para la prueba
        $user = User::factory()->create();

        // Solicitar enlace de reset de contraseña
        $this->post('/forgot-password', ['email' => $user->email]);

        // Verificar que se envió la notificación de reset al usuario
        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    /**
     * Test que verifica que la pantalla de reset con token se renderiza correctamente
     * 
     * Verifica que cuando un usuario accede al enlace de reset recibido
     * por email (con token válido), se muestre correctamente el formulario
     * para establecer la nueva contraseña.
     * 
     * @test
     * @group auth
     * @group password
     * @group reset
     * @group tokens
     * @return void
     */
    public function test_reset_password_screen_can_be_rendered(): void
    {
        // Configurar fake de notificaciones para testing
        Notification::fake();

        // Crear usuario y solicitar reset
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        // Verificar que se puede acceder al formulario de reset con el token
        Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) {
            // Acceder a la página de reset con el token de la notificación
            $response = $this->get('/reset-password/'.$notification->token);

            // Verificar que la página se carga correctamente
            $response->assertStatus(200);

            return true;
        });
    }

    /**
     * Test que verifica que la contraseña puede ser reseteada con token válido
     * 
     * Verifica el proceso completo de reset de contraseña: solicitud,
     * recepción de token, acceso al formulario y establecimiento exitoso
     * de nueva contraseña con redirección apropiada.
     * 
     * @test
     * @group auth
     * @group password
     * @group reset
     * @group success
     * @return void
     */
    public function test_password_can_be_reset_with_valid_token(): void
    {
        // Configurar fake de notificaciones para testing
        Notification::fake();

        // Crear usuario y solicitar reset
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        // Verificar que el proceso completo de reset funciona correctamente
        Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) use ($user) {
            // Resetear contraseña usando el token de la notificación
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            // Verificar que no hay errores y se redirige al login
            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }
}
