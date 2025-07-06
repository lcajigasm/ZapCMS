<?php

/*
============================================================================
Tests de Funcionalidades de Establecimiento de Contraseña - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades de
establecimiento de contraseña mediante tokens seguros. Cubre la validación
de tokens, expiración, seguridad y el proceso completo de establecimiento
de contraseña para usuarios nuevos o que requieren resetear su contraseña.

Funcionalidades principales:
- Tests de renderizado de formulario de establecimiento de contraseña
- Validación de tokens de establecimiento de contraseña
- Verificación de expiración de tokens
- Proceso completo de establecimiento de contraseña
- Validación de requisitos de complejidad de contraseña
- Limpieza de tokens después del uso exitoso

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Generación de tokens seguros con Str::random()
- Verificación de hashing de contraseñas con Hash::check()
- Tests de validación de formularios
- Verificación de redirecciones y mensajes de sesión

Tests de funcionalidades incluidos:
- Página de establecer contraseña se renderiza correctamente
- Tokens inválidos fallan apropiadamente
- Tokens expirados fallan apropiadamente
- Contraseña se establece correctamente con token válido
- Validación de requisitos de complejidad de contraseña

Casos de uso:
- Establecimiento inicial de contraseña para usuarios nuevos
- Reset de contraseña mediante token seguro
- Validación de seguridad en el proceso
- Experiencia de usuario en establecimiento de contraseña
- Manejo de casos de error y validación

Configuración de testing:
- Factory de usuarios con tokens de establecimiento
- Tokens con fechas de expiración configurables
- Verificación de estados de base de datos
- Tests de validación de formularios

Integración con el sistema:
- Rutas: password.set (GET), password.set.store (POST)
- Controlador: SetPasswordController
- Modelo: User (password_set_token, password_set_token_expires_at)
- Middleware: guest, throttle
- Servicios: Hash, Str

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group auth
@group password
@group security
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Tests de funcionalidades de establecimiento de contraseña
 * 
 * Verifica que el sistema de establecimiento de contraseña mediante tokens
 * funcione correctamente, incluyendo validación, seguridad y experiencia de usuario.
 */
class SetPasswordTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la página de establecer contraseña se renderiza correctamente
     * 
     * Verifica que el formulario de establecimiento de contraseña se muestre
     * correctamente con todos los campos necesarios cuando se accede con
     * un token válido y no expirado.
     * 
     * @test
     * @group auth
     * @group password
     * @group forms
     * @return void
     */
    public function test_set_password_page_can_be_rendered(): void
    {
        // Generar token seguro y crear usuario con token válido
        $token = Str::random(64);
        $user = User::factory()->create([
            'password_set_token' => $token,
            'password_set_token_expires_at' => now()->addHours(48),
        ]);

        // Acceder a la página de establecimiento de contraseña
        $response = $this->get(route('password.set', [
            'token' => $token,
            'email' => $user->email,
        ]));

        // Verificar que la página se carga y contiene todos los campos necesarios
        $response->assertStatus(200);
        $response->assertSee('name="token"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    /**
     * Test que verifica que tokens inválidos no permiten establecer contraseña
     * 
     * Verifica que cuando se proporciona un token que no coincide con
     * el almacenado en la base de datos, el sistema rechace la solicitud
     * y muestre errores de validación apropiados.
     * 
     * @test
     * @group auth
     * @group password
     * @group security
     * @return void
     */
    public function test_set_password_fails_with_invalid_token(): void
    {
        // Crear usuario con token válido
        $user = User::factory()->create([
            'password_set_token' => 'valid-token',
            'password_set_token_expires_at' => now()->addHours(48),
        ]);

        // Intentar establecer contraseña con token inválido
        $response = $this->post(route('password.set.store'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        // Verificar que se produce error de validación
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test que verifica que tokens expirados no permiten establecer contraseña
     * 
     * Verifica que cuando se proporciona un token que ha expirado según
     * la fecha de expiración almacenada, el sistema rechace la solicitud
     * y muestre errores de validación apropiados.
     * 
     * @test
     * @group auth
     * @group password
     * @group security
     * @return void
     */
    public function test_set_password_fails_with_expired_token(): void
    {
        // Generar token y crear usuario con token expirado
        $token = Str::random(64);
        $user = User::factory()->create([
            'password_set_token' => $token,
            'password_set_token_expires_at' => now()->subHours(1), // Expirado
        ]);

        // Intentar establecer contraseña con token expirado
        $response = $this->post(route('password.set.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        // Verificar que se produce error de validación
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test que verifica que la contraseña se establece correctamente con token válido
     * 
     * Verifica el proceso completo de establecimiento de contraseña: validación
     * del token, actualización de la contraseña, limpieza del token usado,
     * redirección apropiada y mensaje de éxito.
     * 
     * @test
     * @group auth
     * @group password
     * @group success
     * @return void
     */
    public function test_password_can_be_set_with_valid_token(): void
    {
        // Generar token válido y crear usuario
        $token = Str::random(64);
        $user = User::factory()->create([
            'password_set_token' => $token,
            'password_set_token_expires_at' => now()->addHours(48),
        ]);

        // Guardar contraseña original para comparación
        $originalPassword = $user->password;
        $newPassword = 'new-secure-password';

        // Establecer nueva contraseña con token válido
        $response = $this->post(route('password.set.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        // Refrescar modelo para obtener datos actualizados
        $user->refresh();

        // Verificar redirección adecuada al dashboard
        $response->assertRedirect(route('dashboard'));
        
        // Verificar que la sesión contiene el mensaje de éxito
        $response->assertSessionHas('status', __('auth.password_set_success'));

        // Verificar que el token se ha limpiado después del uso
        $this->assertNull($user->password_set_token);
        $this->assertNull($user->password_set_token_expires_at);
        
        // Verificar que la contraseña ha cambiado y es correcta
        $this->assertNotEquals($originalPassword, $user->password);
        $this->assertTrue(Hash::check($newPassword, $user->password));
    }

    /**
     * Test que verifica los requisitos de complejidad de contraseña
     * 
     * Verifica que el sistema valide apropiadamente los requisitos
     * de complejidad de contraseña (longitud mínima, etc.) y que
     * el token permanezca válido después de un intento fallido.
     * 
     * @test
     * @group auth
     * @group password
     * @group validation
     * @return void
     */
    public function test_password_must_meet_complexity_requirements(): void
    {
        // Generar token válido y crear usuario
        $token = Str::random(64);
        $user = User::factory()->create([
            'password_set_token' => $token,
            'password_set_token_expires_at' => now()->addHours(48),
        ]);

        // Intentar establecer contraseña demasiado corta
        $response = $this->post(route('password.set.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        // Verificar que se produce error de validación
        $response->assertSessionHasErrors('password');

        // Verificar que el token no se ha eliminado y todavía puede usarse
        $user->refresh();
        $this->assertNotNull($user->password_set_token);
    }
}
