<?php

/*
============================================================================
Test de Ejemplo - ZapCMS
============================================================================

Este archivo contiene tests básicos de ejemplo que demuestran el funcionamiento
correcto de la aplicación y sirven como plantilla para otros tests. Incluye
verificaciones fundamentales de que la aplicación responde correctamente a
requests básicos.

Funcionalidades principales:
- Verificación de respuesta exitosa de la página principal
- Test básico de conectividad de la aplicación
- Ejemplo de estructura de test para otros desarrolladores
- Validación de configuración básica del sistema

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Extiende TestCase base del proyecto
- Tests de integración básicos
- Verificación de códigos de estado HTTP

Tests incluidos:
- test_the_application_returns_a_successful_response: Verifica que la página
  principal responde con código 200

Casos de uso:
- Verificación rápida de que la aplicación funciona
- Test de smoke para CI/CD
- Ejemplo para nuevos desarrolladores
- Validación de configuración básica

Integración con el sistema:
- Ruta: / (página principal)
- Método: GET
- Respuesta esperada: 200 OK
- Sin autenticación requerida

Configuración de testing:
- RefreshDatabase: Limpia la base de datos entre tests
- Sin middlewares específicos deshabilitados
- Sin datos de prueba específicos requeridos

@package Tests\Feature
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group basic
@group smoke
============================================================================
*/

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests básicos de ejemplo para verificar el funcionamiento de la aplicación
 * 
 * Contiene tests fundamentales que verifican que la aplicación responde
 * correctamente a requests básicos y sirve como ejemplo para otros tests.
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test básico que verifica que la aplicación responde exitosamente
     * 
     * Este test hace una petición GET a la página principal y verifica
     * que la respuesta sea exitosa (código 200). Es útil como test de
     * smoke para verificar que la aplicación está funcionando correctamente.
     * 
     * @test
     * @group basic
     * @group smoke
     * @return void
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Realizar petición GET a la página principal
        $response = $this->get('/');

        // Verificar que la respuesta sea exitosa (código 200)
        $response->assertStatus(200);
    }
}
