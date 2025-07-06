<?php

/**
 * Archivo de Rutas de Consola - Comandos Artisan personalizados
 * 
 * Este archivo define comandos Artisan personalizados que se pueden ejecutar
 * desde la línea de comandos. Proporciona una forma rápida de crear comandos
 * simples sin necesidad de crear clases de comando completas.
 * 
 * Funcionalidades implementadas:
 * - Comando 'inspire' para mostrar citas motivacionales
 * - Base para futuros comandos de consola personalizados
 * - Integración con el sistema de comandos Artisan
 * 
 * Características técnicas:
 * - Utiliza Artisan::command() para definición rápida
 * - Acceso a métodos de salida de consola ($this->comment, etc.)
 * - Integración con Laravel Inspiring para citas
 * - Descripción automática del propósito del comando
 * 
 * Casos de uso:
 * - Comandos de utilidad rápidos
 * - Scripts de mantenimiento simples
 * - Herramientas de desarrollo
 * - Comandos de prueba y debugging
 * 
 * Nota: Para comandos complejos, es recomendable crear clases
 * de comando completas en app/Console/Commands/
 * 
 * @package Routes
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Comandos de consola personalizados
|--------------------------------------------------------------------------
*/

// Comando para mostrar citas inspiracionales
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// TODO: Añadir comandos personalizados del CMS aquí
// Ejemplos: limpiar cache, generar sitemap, estadísticas, etc.
