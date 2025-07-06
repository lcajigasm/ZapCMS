<?php

/*
============================================================================
Clase Base de Tests - ZapCMS
============================================================================

Esta clase abstracta proporciona la base para todos los tests del sistema,
configurando el entorno de pruebas con las configuraciones necesarias para
ejecutar tests de manera consistente y aislada. Extiende la clase TestCase
de Laravel y personaliza el comportamiento para las necesidades específicas
del CMS.

Funcionalidades principales:
- Configuración base para todos los tests del sistema
- Deshabilitación de middlewares problemáticos durante tests
- Configuración de eventos fake para evitar efectos secundarios
- Entorno aislado y controlado para pruebas
- Configuración consistente entre todos los tests

Características técnicas:
- Hereda de Illuminate\Foundation\Testing\TestCase
- Configuración automática en setUp()
- Middlewares deshabilitados para testing
- Eventos simulados para evitar envío de emails
- Namespace Tests para organización

Middlewares deshabilitados:
- TrackVisits: Evita tracking de visitas durante tests
- ValidateCsrfToken: Permite requests sin token CSRF
- Require2FA: Omite validación de 2FA en tests

Eventos simulados:
- Login: Evita envío de emails de notificación de login
- Otros eventos que puedan causar efectos secundarios

Casos de uso:
- Base para todos los Feature Tests
- Base para todos los Unit Tests
- Configuración consistente del entorno de testing
- Aislamiento de efectos secundarios
- Simulación de comportamientos externos

Configuración del entorno:
- Base de datos en memoria para tests
- Cache deshabilitado durante pruebas
- Queue en modo sync para tests inmediatos
- Mail en modo array para captura de emails
- Eventos fake para control total

Herencia y extensión:
- Todos los tests deben extender esta clase
- Proporciona métodos helper comunes
- Configuración centralizada de testing
- Mantenimiento simplificado de configuración

Integración con Laravel:
- Compatible con Laravel Testing Framework
- Utiliza traits de testing de Laravel
- Configuración de base de datos de testing
- Integración con PHPUnit

Mejores prácticas implementadas:
- Configuración DRY (Don't Repeat Yourself)
- Aislamiento de tests
- Configuración centralizada
- Prevención de efectos secundarios
- Entorno controlado y predecible

@package Tests
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@extends Illuminate\Foundation\Testing\TestCase
@abstract Clase base para todos los tests del sistema
============================================================================
*/

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;

/**
 * Clase base abstracta para todos los tests del sistema ZapCMS
 * 
 * Proporciona configuración común y métodos helper para todos los tests,
 * asegurando un entorno consistente y aislado para las pruebas.
 */
abstract class TestCase extends BaseTestCase
{
    /**
     * Configuración inicial ejecutada antes de cada test
     * 
     * Configura el entorno de testing deshabilitando middlewares
     * problemáticos y simulando eventos para evitar efectos secundarios.
     * 
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Deshabilitar middlewares problemáticos durante las pruebas
        // Esto evita tracking de visitas, validación CSRF y requerimientos 2FA
        $this->withoutMiddleware([
            \App\Http\Middleware\TrackVisits::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \App\Http\Middleware\Require2FA::class,
        ]);
        
        // Deshabilitar eventos de login para evitar envío de emails durante tests
        // Esto previene efectos secundarios como notificaciones por email
        Event::fake([
            Login::class,
        ]);
    }
}
