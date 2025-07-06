<?php

/*
============================================================================
Test Unitario de Ejemplo - ZapCMS
============================================================================

Este archivo contiene tests unitarios básicos de ejemplo que demuestran
el funcionamiento correcto de PHPUnit y sirven como plantilla para otros
tests unitarios. Los tests unitarios se enfocan en probar componentes
individuales de manera aislada.

Funcionalidades principales:
- Verificación básica de funcionamiento de PHPUnit
- Test unitario simple para validar configuración
- Ejemplo de estructura para otros tests unitarios
- Validación de lógica básica sin dependencias externas

Características técnicas:
- Extiende PHPUnit\Framework\TestCase directamente
- No utiliza RefreshDatabase (tests unitarios puros)
- Sin dependencias de Laravel para máximo aislamiento
- Tests rápidos y enfocados en lógica específica

Tests incluidos:
- test_that_true_is_true: Verifica funcionamiento básico de PHPUnit

Diferencias con Feature Tests:
- No requiere base de datos
- No utiliza el framework completo de Laravel
- Enfoque en unidades individuales de código
- Ejecución más rápida
- Mayor aislamiento

Casos de uso:
- Verificación de lógica de negocio pura
- Tests de métodos específicos sin dependencias
- Validación de algoritmos y cálculos
- Tests de utilidades y helpers
- Verificación de configuración de testing

Configuración de testing:
- PHPUnit puro sin Laravel
- Sin acceso a base de datos
- Sin servicios de Laravel
- Máximo aislamiento y velocidad

@package Tests\Unit
@author Luis Cajigas
@version 1.0
@framework PHPUnit
@group unit
@group basic
============================================================================
*/

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests unitarios básicos de ejemplo
 * 
 * Contiene tests unitarios fundamentales que verifican el funcionamiento
 * de PHPUnit y sirven como ejemplo para otros tests unitarios del sistema.
 */
class ExampleTest extends TestCase
{
    /**
     * Test unitario básico que verifica el funcionamiento de PHPUnit
     * 
     * Este test verifica que la configuración de PHPUnit está funcionando
     * correctamente realizando una aserción básica. Es útil como test de
     * smoke para el entorno de testing unitario.
     * 
     * @test
     * @group unit
     * @group basic
     * @return void
     */
    public function test_that_true_is_true(): void
    {
        // Verificar que true es verdadero (test básico de PHPUnit)
        $this->assertTrue(true);
    }
}
