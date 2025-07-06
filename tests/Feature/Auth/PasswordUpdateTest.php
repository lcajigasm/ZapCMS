<?php

/*
============================================================================
Tests de Funcionalidades de Actualización de Contraseña - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades de
actualización de contraseña por parte de usuarios autenticados. Cubre
la validación de contraseña actual, establecimiento de nueva contraseña,
y medidas de seguridad para prevenir cambios no autorizados.

Funcionalidades principales:
- Tests de actualización exitosa de contraseña
- Validación de contraseña actual requerida
- Verificación de nueva contraseña y confirmación
- Redirecciones apropiadas después de actualización
- Manejo de errores de validación
- Seguridad en el proceso de cambio

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Verificación de hashing de contraseñas con Hash::check()
- Tests de validación de formularios
- Verificación de errores de sesión específicos
- Tests de autenticación requerida
- Validación de contraseña actual

Tests de funcionalidades incluidos:
- Contraseña puede ser actualizada correctamente
- Contraseña actual correcta debe ser proporcionada

Casos de uso:
- Usuario autenticado quiere cambiar su contraseña
- Validación de identidad mediante contraseña actual
- Establecimiento de nueva contraseña segura
- Prevención de cambios no autorizados
- Experiencia de usuario en actualización de perfil

Configuración de testing:
- Factory de usuarios con contraseñas conocidas
- Tests desde página de perfil (/profile)
- Verificación de redirecciones y errores
- Validación de estados de contraseña

Integración con el sistema:
- Rutas: /password (PUT)
- Controlador: PasswordController
- Middleware: auth
- Servicios: Hash para verificación de contraseñas
- Validación: current_password, password, password_confirmation

@package Tests\Feature\Auth
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group auth
@group password
@group update
============================================================================
*/

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tests de funcionalidades de actualización de contraseña
 * 
 * Verifica que los usuarios autenticados puedan actualizar sus contraseñas
 * de forma segura, con validación apropiada y medidas de seguridad.
 */
class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la contraseña puede ser actualizada correctamente
     * 
     * Verifica el proceso completo de actualización de contraseña: validación
     * de contraseña actual, establecimiento de nueva contraseña, verificación
     * de hash actualizado y redirección apropiada.
     * 
     * @test
     * @group auth
     * @group password
     * @group update
     * @group success
     * @return void
     */
    public function test_password_can_be_updated(): void
    {
        // Crear usuario para la prueba
        $user = User::factory()->create();

        // Actualizar contraseña proporcionando datos válidos
        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        // Verificar que no hay errores y se redirige correctamente
        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        // Verificar que la nueva contraseña fue establecida correctamente
        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    /**
     * Test que verifica que se requiere contraseña actual correcta para actualizar
     * 
     * Verifica que cuando se proporciona una contraseña actual incorrecta,
     * el sistema rechace la actualización y muestre errores de validación
     * apropiados, manteniendo la seguridad del proceso.
     * 
     * @test
     * @group auth
     * @group password
     * @group update
     * @group security
     * @return void
     */
    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        // Crear usuario para la prueba
        $user = User::factory()->create();

        // Intentar actualizar contraseña con contraseña actual incorrecta
        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'wrong-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        // Verificar que se produce error de validación y redirección
        $response
            ->assertSessionHasErrorsIn('updatePassword', 'current_password')
            ->assertRedirect('/profile');
    }
}
