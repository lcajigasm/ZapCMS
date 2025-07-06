<?php

/*
============================================================================
Tests de Funcionalidades de Verificación de Email - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades de
verificación de email del sistema de autenticación. Cubre el proceso
completo de verificación desde la pantalla inicial hasta la confirmación
exitosa, incluyendo validación de URLs firmadas y eventos del sistema.

Funcionalidades principales:
- Tests de renderizado de pantalla de verificación de email
- Proceso de verificación de email con URLs firmadas
- Validación de hash de verificación
- Eventos de verificación exitosa
- Manejo de intentos de verificación inválidos
- Redirecciones después de verificación

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios no verificados (unverified)
- URLs temporales firmadas para seguridad
- Fake de eventos para testing
- Verificación de estados de email
- Tests de autenticación requerida

Tests de funcionalidades incluidos:
- Pantalla de verificación de email se renderiza correctamente
- Email puede ser verificado con URL válida
- Email no se verifica con hash inválido

Casos de uso:
- Usuario registrado necesita verificar su email
- Acceso a pantalla de verificación
- Clic en enlace de verificación desde email
- Validación de seguridad del proceso
- Manejo de enlaces manipulados o inválidos

Configuración de testing:
- Factory de usuarios con email no verificado
- URLs firmadas temporales para verificación
- Fake de eventos para verificar dispatching
- Tests de estados de verificación

Integración con el sistema:
- Rutas: /verify-email (GET), verification.verify (GET)
- Controlador: EmailVerificationPromptController, VerifyEmailController
- Eventos: Verified
- Middleware: auth, signed, throttle
- Servicios: URL signing, Event dispatching

@package Tests\Feature\Auth
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group auth
@group email
@group verification
============================================================================
*/

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Tests de funcionalidades de verificación de email
 * 
 * Verifica que el sistema de verificación de email funcione correctamente,
 * incluyendo pantallas, URLs firmadas, eventos y validación de seguridad.
 */
class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la pantalla de verificación de email se renderiza correctamente
     * 
     * Verifica que los usuarios no verificados puedan acceder a la pantalla
     * de verificación de email y que se muestre correctamente con las
     * instrucciones y opciones apropiadas.
     * 
     * @test
     * @group auth
     * @group email
     * @group verification
     * @return void
     */
    public function test_email_verification_screen_can_be_rendered(): void
    {
        // Crear usuario con email no verificado
        $user = User::factory()->unverified()->create();

        // Acceder a la pantalla de verificación como usuario autenticado
        $response = $this->actingAs($user)->get('/verify-email');

        // Verificar que la pantalla se carga correctamente
        $response->assertStatus(200);
    }

    /**
     * Test que verifica que el email puede ser verificado con URL válida
     * 
     * Verifica el proceso completo de verificación de email: generación
     * de URL firmada, acceso a la URL, dispatch del evento Verified,
     * y actualización del estado de verificación del usuario.
     * 
     * @test
     * @group auth
     * @group email
     * @group verification
     * @group success
     * @return void
     */
    public function test_email_can_be_verified(): void
    {
        // Crear usuario con email no verificado
        $user = User::factory()->unverified()->create();

        // Configurar fake de eventos para testing
        Event::fake();

        // Generar URL de verificación firmada temporalmente
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // Acceder a la URL de verificación como usuario autenticado
        $response = $this->actingAs($user)->get($verificationUrl);

        // Verificar que se disparó el evento de verificación
        Event::assertDispatched(Verified::class);
        
        // Verificar que el usuario ahora tiene email verificado
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        
        // Verificar redirección después de verificación exitosa
        $response->assertRedirect();
    }

    /**
     * Test que verifica que el email no se verifica con hash inválido
     * 
     * Verifica que cuando se proporciona un hash incorrecto en la URL
     * de verificación, el email no se marque como verificado, manteniendo
     * la seguridad del proceso de verificación.
     * 
     * @test
     * @group auth
     * @group email
     * @group verification
     * @group security
     * @return void
     */
    public function test_email_is_not_verified_with_invalid_hash(): void
    {
        // Crear usuario con email no verificado
        $user = User::factory()->unverified()->create();

        // Generar URL de verificación con hash inválido (email incorrecto)
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email')]
        );

        // Intentar verificar con hash inválido
        $this->actingAs($user)->get($verificationUrl);

        // Verificar que el email NO se marcó como verificado
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
