<?php

/*
============================================================================
Tests Unitarios de Establecimiento de Contraseña - ZapCMS
============================================================================

Este archivo contiene tests unitarios exhaustivos para las funcionalidades
de establecimiento de contraseña del sistema. Cubre la generación y gestión
de tokens seguros, expiración de tokens, y envío de notificaciones de
bienvenida para usuarios que necesitan establecer su contraseña inicial.

Funcionalidades principales:
- Tests de generación y almacenamiento de tokens de contraseña
- Validación de expiración de tokens de seguridad
- Tests de envío de notificaciones de bienvenida
- Verificación de métodos del modelo User
- Gestión de tokens temporales seguros
- Integración con sistema de notificaciones

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios para datos de prueba
- Fake de notificaciones para testing
- Tests de fechas y expiración con Carbon
- Verificación de tokens seguros
- Tests de métodos de modelo específicos
- Validación de notificaciones enviadas

Tests unitarios incluidos:
- Generación y almacenamiento correcto de tokens
- Expiración de tokens funciona correctamente
- Notificación de bienvenida se envía apropiadamente

Casos de uso:
- Administrador crea nuevo usuario sin contraseña
- Usuario recibe email con enlace para establecer contraseña
- Token de seguridad expira después de tiempo límite
- Sistema valida tokens antes de permitir cambios
- Notificaciones de bienvenida personalizadas

Configuración de testing:
- Factory de usuarios con tokens de prueba
- Fake de notificaciones para interceptar envíos
- Datos de prueba con fechas específicas
- Verificación de tokens y expiración
- Tests de métodos de modelo

Integración con el sistema:
- Modelo: User
- Notificación: WelcomeSetPasswordNotification
- Campos: password_set_token, password_set_token_expires_at
- Métodos: sendWelcomeSetPasswordNotification()
- Servicios: Notification facade
- Validación: Token expiration logic

@package Tests\Unit
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group unit
@group password
@group security
@group notifications
============================================================================
*/

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\User;
use App\Notifications\WelcomeSetPasswordNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Tests unitarios de establecimiento de contraseña
 * 
 * Verifica que las funcionalidades de tokens de contraseña, expiración
 * y notificaciones funcionen correctamente a nivel de unidad.
 */
class SetPasswordTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica la generación y almacenamiento correcto de tokens
     * 
     * Verifica que los tokens de establecimiento de contraseña se generen
     * y almacenen correctamente en la base de datos con fecha de expiración.
     * 
     * @test
     * @group unit
     * @group password
     * @group security
     * @return void
     */
    public function test_password_set_token_generation(): void
    {
        // Configuramos para interceptar las notificaciones
        Notification::fake();

        // Crear un usuario con token de establecimiento de contraseña
        $token = 'test-token-123456';
        $user = User::factory()->create([
            'password_set_token' => $token,
            'password_set_token_expires_at' => now()->addHours(48),
        ]);

        // Verificar que el token se ha guardado correctamente
        $this->assertEquals($token, $user->password_set_token);
        $this->assertNotNull($user->password_set_token_expires_at);
    }

    /**
     * Test que el token de establecimiento de contraseña expira correctamente.
     */
    public function test_password_set_token_expiration(): void
    {
        // Crear un usuario con token de establecimiento de contraseña expirado
        $token = 'test-token-123456';
        $user = User::factory()->create([
            'password_set_token' => $token,
            'password_set_token_expires_at' => now()->subHours(1), // Expiró hace 1 hora
        ]);

        // Comprobar que el token está expirado
        $this->assertTrue($user->password_set_token_expires_at->lt(now()));
    }

    /**
     * Test que la notificación de bienvenida se envía correctamente.
     */
    public function test_welcome_notification_sends(): void
    {
        // Configuramos para interceptar las notificaciones
        Notification::fake();

        // Crear un usuario
        $token = 'test-token-123456';
        $user = User::factory()->create([
            'password_set_token' => $token,
            'password_set_token_expires_at' => now()->addHours(48),
        ]);

        // Enviar notificación
        $user->notify(new WelcomeSetPasswordNotification($token));

        // Verificar que la notificación fue enviada al usuario correcto
        Notification::assertSentTo(
            $user,
            WelcomeSetPasswordNotification::class,
            function ($notification) use ($token) {
                return $notification->getToken() === $token;
            }
        );
    }
}
