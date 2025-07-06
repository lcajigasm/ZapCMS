<?php

/**
 * Migración CreatePulseTables - Sistema de monitoreo Laravel Pulse
 * 
 * Esta migración crea las tablas necesarias para Laravel Pulse, un sistema
 * de monitoreo en tiempo real que captura métricas de rendimiento de la
 * aplicación. Pulse proporciona insights sobre consultas lentas, trabajos,
 * excepciones, uso de cache y recursos del servidor.
 * 
 * Tablas creadas:
 * - pulse_values: Almacena valores de métricas agregadas y configuraciones
 * - pulse_entries: Registra eventos individuales para análisis detallado
 * - pulse_aggregates: Contiene datos agregados por períodos de tiempo
 * 
 * Características implementadas:
 * - Almacenamiento optimizado con hashes MD5 para claves
 * - Índices específicos para consultas de rendimiento
 * - Soporte multi-base de datos (MySQL, PostgreSQL, SQLite)
 * - Agregación automática de métricas por períodos
 * - Limpieza automática de datos antiguos
 * - Integridad de datos con claves únicas
 * 
 * Tipos de métricas capturadas:
 * - Consultas SQL lentas con detalles de ejecución
 * - Trabajos de cola y su rendimiento
 * - Excepciones y errores del sistema
 * - Interacciones con cache (hits/misses)
 * - Requests HTTP salientes lentos
 * - Métricas de servidor (CPU, memoria, disco)
 * - Estadísticas por usuario
 * 
 * Optimizaciones implementadas:
 * - Hashes MD5 para claves largas (mejor rendimiento)
 * - Índices compuestos para consultas complejas
 * - Campos virtuales/calculados según base de datos
 * - Agregación por buckets de tiempo
 * - Limpieza automática por timestamp
 * 
 * Casos de uso:
 * - Monitoreo de rendimiento en producción
 * - Identificación de cuellos de botella
 * - Análisis de patrones de uso
 * - Debugging de problemas de performance
 * - Alertas de problemas en tiempo real
 * - Optimización de consultas y cache
 * 
 * @package Database\Migrations
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Pulse\Support\PulseMigration;

return new class extends PulseMigration
{
    /**
     * Ejecuta la migración creando las tablas de Laravel Pulse.
     * 
     * Crea las tres tablas principales del sistema Pulse con optimizaciones
     * específicas para cada base de datos. Solo ejecuta si Pulse está
     * habilitado en la configuración.
     * 
     * @return void
     */
    public function up(): void
    {
        // Verificar si Pulse debe ejecutarse según configuración
        if (! $this->shouldRun()) {
            return;
        }

        // Tabla para valores de métricas y configuraciones
        Schema::create('pulse_values', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->unsignedInteger('timestamp'); // Timestamp Unix para ordenación temporal
            $table->string('type'); // Tipo de métrica (cache, exception, etc.)
            $table->mediumText('key'); // Clave de la métrica (puede ser larga)
            
            // Hash MD5 de la clave para optimización según base de datos
            match ($this->driver()) {
                'mariadb', 'mysql' => $table->char('key_hash', 16)->charset('binary')->virtualAs('unhex(md5(`key`))'),
                'pgsql' => $table->uuid('key_hash')->storedAs('md5("key")::uuid'),
                'sqlite' => $table->string('key_hash'),
            };
            
            $table->mediumText('value'); // Valor de la métrica (JSON, texto, etc.)

            // Índices para optimización de consultas
            $table->index('timestamp'); // Para limpieza de datos antiguos
            $table->index('type'); // Para búsquedas rápidas y purga por tipo
            $table->unique(['type', 'key_hash']); // Para integridad y upserts
        });

        // Tabla para eventos individuales y análisis detallado
        Schema::create('pulse_entries', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->unsignedInteger('timestamp'); // Timestamp Unix del evento
            $table->string('type'); // Tipo de evento registrado
            $table->mediumText('key'); // Clave identificadora del evento
            
            // Hash MD5 optimizado según base de datos
            match ($this->driver()) {
                'mariadb', 'mysql' => $table->char('key_hash', 16)->charset('binary')->virtualAs('unhex(md5(`key`))'),
                'pgsql' => $table->uuid('key_hash')->storedAs('md5("key")::uuid'),
                'sqlite' => $table->string('key_hash'),
            };
            
            $table->bigInteger('value')->nullable(); // Valor numérico del evento

            // Índices para consultas de análisis
            $table->index('timestamp'); // Para limpieza temporal
            $table->index('type'); // Para purga por tipo
            $table->index('key_hash'); // Para mapeo de eventos
            $table->index(['timestamp', 'type', 'key_hash', 'value']); // Para consultas agregadas
        });

        // Tabla para datos agregados por períodos de tiempo
        Schema::create('pulse_aggregates', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->unsignedInteger('bucket'); // Bucket de tiempo para agregación
            $table->unsignedMediumInteger('period'); // Período de agregación (minutos)
            $table->string('type'); // Tipo de métrica agregada
            $table->mediumText('key'); // Clave de la métrica
            
            // Hash MD5 para optimización
            match ($this->driver()) {
                'mariadb', 'mysql' => $table->char('key_hash', 16)->charset('binary')->virtualAs('unhex(md5(`key`))'),
                'pgsql' => $table->uuid('key_hash')->storedAs('md5("key")::uuid'),
                'sqlite' => $table->string('key_hash'),
            };
            
            $table->string('aggregate'); // Tipo de agregación (avg, sum, count, etc.)
            $table->decimal('value', 20, 2); // Valor agregado con precisión decimal
            $table->unsignedInteger('count')->nullable(); // Contador para promedios

            // Índices para agregación y consultas
            $table->unique(['bucket', 'period', 'type', 'aggregate', 'key_hash']); // Forzar "on duplicate update"
            $table->index(['period', 'bucket']); // Para limpieza por período
            $table->index('type'); // Para purga por tipo
            $table->index(['period', 'type', 'aggregate', 'bucket']); // Para consultas agregadas
        });
    }

    /**
     * Revierte la migración eliminando las tablas de Pulse.
     * 
     * Elimina todas las tablas creadas por Pulse, revirtiendo
     * completamente el sistema de monitoreo.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('pulse_values');
        Schema::dropIfExists('pulse_entries');
        Schema::dropIfExists('pulse_aggregates');
    }
};
