<?php

/*
============================================================================
Tests de Gestión de Usuarios - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para las funcionalidades de gestión
de usuarios en el panel de administración, verificando que solo los
administradores puedan realizar operaciones CRUD sobre usuarios y que
se apliquen las restricciones de seguridad apropiadas.

Funcionalidades principales:
- Tests de visualización del listado de usuarios
- Verificación de permisos de acceso por rol
- Tests de creación de nuevos usuarios
- Validación de actualización de datos de usuario
- Tests de eliminación de usuarios
- Protección contra auto-eliminación de administradores

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory de usuarios con roles específicos (admin/no-admin)
- Verificación de respuestas HTTP y base de datos
- Tests de autorización y restricciones de seguridad
- Validación de formularios y datos

Tests de gestión incluidos:
- Administradores pueden ver listado de usuarios
- Usuarios regulares no pueden acceder al panel
- Administradores pueden crear nuevos usuarios
- Administradores pueden actualizar datos de usuarios
- Administradores pueden eliminar usuarios
- Administradores no pueden eliminarse a sí mismos

Casos de uso:
- Gestión de usuarios en panel de administración
- Control de acceso basado en roles
- Operaciones CRUD de usuarios
- Prevención de auto-eliminación accidental
- Validación de permisos de administrador

Configuración de testing:
- Factory de usuarios con atributo is_admin
- Datos de prueba para formularios
- Verificación de redirecciones y mensajes
- Tests de base de datos y persistencia

Integración con el sistema:
- Rutas: admin.users.* (index, store, update, destroy)
- Controlador: Admin\UserController
- Middleware: auth, admin
- Modelo: User
- Políticas: UserPolicy

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group user
@group admin
@group management
============================================================================
*/

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de gestión de usuarios en el panel de administración
 * 
 * Verifica que las funcionalidades de gestión de usuarios funcionen
 * correctamente y que se apliquen las restricciones de seguridad.
 */
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que los administradores pueden ver el listado de usuarios
     * 
     * Verifica que los usuarios con privilegios de administrador tengan
     * acceso al listado completo de usuarios del sistema y puedan ver
     * la información básica de cada usuario.
     * 
     * @test
     * @group user
     * @group admin
     * @group management
     * @return void
     */
    public function admin_can_view_users_list()
    {
        // Crear usuario administrador y usuario regular
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        // Acceder al listado de usuarios como administrador
        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        // Verificar que se muestra la página y los datos de usuarios
        $response->assertStatus(200);
        $response->assertSee($user->name);
        $response->assertSee($user->email);
    }

    /**
     * Test que verifica que los usuarios regulares no pueden ver el listado de usuarios
     * 
     * Verifica que los usuarios sin privilegios de administrador reciban
     * un error 403 al intentar acceder al panel de gestión de usuarios.
     * 
     * @test
     * @group user
     * @group admin
     * @group authorization
     * @return void
     */
    public function non_admin_cannot_view_users_list()
    {
        // Crear usuario regular (no administrador)
        $regularUser = User::factory()->create(['is_admin' => false]);

        // Intentar acceder al listado de usuarios
        $response = $this->actingAs($regularUser)->get(route('admin.users.index'));

        // Verificar que se recibe error 403 (Forbidden)
        $response->assertStatus(403);
    }

    /**
     * Test que verifica que los administradores pueden crear nuevos usuarios
     * 
     * Verifica que los administradores puedan crear nuevos usuarios
     * proporcionando los datos requeridos y que el usuario se guarde
     * correctamente en la base de datos.
     * 
     * @test
     * @group user
     * @group admin
     * @group management
     * @return void
     */
    public function admin_can_create_a_user()
    {
        // Crear usuario administrador
        $admin = User::factory()->create(['is_admin' => true]);

        // Enviar datos para crear nuevo usuario
        $response = $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Nuevo Usuario',
                'email' => 'nuevo@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'is_admin' => false,
            ]);

        // Verificar redirección y que el usuario se guardó en la base de datos
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Nuevo Usuario',
            'email' => 'nuevo@example.com',
        ]);
    }

    /**
     * Test que verifica que los administradores pueden actualizar datos de usuarios
     * 
     * Verifica que los administradores puedan modificar la información
     * de usuarios existentes, incluyendo cambios de rol y datos personales.
     * 
     * @test
     * @group user
     * @group admin
     * @group management
     * @return void
     */
    public function admin_can_update_a_user()
    {
        // Crear usuario administrador y usuario a actualizar
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        // Enviar datos actualizados del usuario
        $response = $this->actingAs($admin)
            ->patch(route('admin.users.update', $user), [
                'name' => 'Nombre Actualizado',
                'email' => $user->email,
                'is_admin' => true,
            ]);

        // Verificar redirección y que los cambios se guardaron
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nombre Actualizado',
            'is_admin' => true,
        ]);
    }

    /**
     * Test que verifica que los administradores pueden eliminar usuarios
     * 
     * Verifica que los administradores puedan eliminar usuarios del sistema
     * y que el usuario se elimine correctamente de la base de datos.
     * 
     * @test
     * @group user
     * @group admin
     * @group management
     * @return void
     */
    public function admin_can_delete_a_user()
    {
        // Crear usuario administrador y usuario a eliminar
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        // Eliminar el usuario
        $response = $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user));

        // Verificar redirección y que el usuario fue eliminado
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /**
     * Test que verifica que los administradores no pueden eliminarse a sí mismos
     * 
     * Verifica que existe una protección que impide que los administradores
     * se eliminen a sí mismos accidentalmente, manteniendo al menos un
     * administrador en el sistema.
     * 
     * @test
     * @group user
     * @group admin
     * @group security
     * @return void
     */
    public function admin_cannot_delete_themselves()
    {
        // Crear usuario administrador
        $admin = User::factory()->create(['is_admin' => true]);

        // Intentar auto-eliminarse
        $response = $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin));

        // Verificar que se redirecciona con error y el usuario persiste
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
        $response->assertSessionHas('error');
    }
} 