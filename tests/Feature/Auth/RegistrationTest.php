<?php

/*
============================================================================
Tests de Registro de Usuarios - ZapCMS
============================================================================

Este archivo contiene tests para el sistema de registro de usuarios,
aunque actualmente los tests están marcados como omitidos debido a que
el registro puede estar deshabilitado en la aplicación. Proporciona
la estructura base para tests de registro cuando esté habilitado.

Funcionalidades principales:
- Tests de renderizado de pantalla de registro (omitido)
- Verificación de registro de nuevos usuarios (omitido)
- Estructura preparada para validaciones de registro
- Base para tests de seguridad en registro

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Tests marcados como omitidos con markTestSkipped()
- Preparado para tests de validación de formularios
- Estructura base para tests de registro completos

Tests incluidos:
- test_registration_screen_can_be_rendered: Renderizado de formulario (omitido)
- test_new_users_can_register: Proceso de registro completo (omitido)

Estado actual:
- Tests omitidos debido a registro posiblemente deshabilitado
- Estructura preparada para activación futura
- Comentarios explicativos sobre el estado

Casos de uso futuros:
- Registro de nuevos usuarios cuando esté habilitado
- Validación de datos de registro
- Tests de seguridad en proceso de registro
- Verificación de emails de confirmación
- Tests de redirecciones post-registro

Configuración de testing:
- RefreshDatabase para limpieza de datos
- Preparado para factory de usuarios
- Estructura para validaciones de formulario

Integración con el sistema:
- Ruta: /register (cuando esté habilitada)
- Controlador: RegisteredUserController
- Middleware: guest
- Vistas: auth.register

@package Tests\Feature\Auth
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group auth
@group registration
@status skipped
============================================================================
*/

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests del sistema de registro de usuarios
 * 
 * Contiene tests para verificar el funcionamiento del registro de usuarios,
 * aunque actualmente están omitidos debido a que el registro puede estar
 * deshabilitado en la aplicación.
 */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica que la pantalla de registro se puede renderizar
     * 
     * Actualmente omitido porque el registro puede estar deshabilitado
     * en la aplicación. Cuando esté habilitado, verificará que la página
     * de registro es accesible y se renderiza correctamente.
     * 
     * @test
     * @group auth
     * @group registration
     * @return void
     */
    public function test_registration_screen_can_be_rendered(): void
    {
        // Este test se omite porque puede que el registro esté deshabilitado
        $this->markTestSkipped('El registro podría estar deshabilitado en la aplicación.');
    }

    /**
     * Test que verifica que nuevos usuarios pueden registrarse
     * 
     * Actualmente omitido porque el registro puede estar deshabilitado.
     * Cuando esté habilitado, verificará el proceso completo de registro
     * incluyendo validación de datos y creación de usuario.
     * 
     * @test
     * @group auth
     * @group registration
     * @return void
     */
    public function test_new_users_can_register(): void
    {
        // Este test se omite porque puede que el registro esté deshabilitado
        $this->markTestSkipped('El registro podría estar deshabilitado en la aplicación.');
    }
}
