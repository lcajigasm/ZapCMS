<?php

/**
 * Migración CreateCacheTable - Sistema de cache de Laravel
 * 
 * Esta migración crea las tablas necesarias para el sistema de cache
 * de Laravel cuando se utiliza el driver 'database'. Proporciona
 * almacenamiento persistente para datos en cache y un sistema de
 * bloqueos para operaciones concurrentes.
 * 
 * Tablas creadas:
 * - cache: Almacena los datos en cache con claves y valores
 * - cache_locks: Gestiona bloqueos para operaciones atómicas
 * 
 * Características implementadas:
 * - Almacenamiento de cache con expiración automática
 * - Sistema de bloqueos para prevenir condiciones de carrera
 * - Claves primarias optimizadas para búsquedas rápidas
 * - Soporte para valores de gran tamaño (mediumText)
 * - Gestión automática de expiración por timestamp
 * 
 * Casos de uso:
 * - Cache de consultas de base de datos costosas
 * - Almacenamiento temporal de resultados de API
 * - Cache de vistas y fragmentos HTML
 * - Almacenamiento de configuraciones frecuentes
 * - Cache de datos de sesión y autenticación
 * - Optimización de rendimiento general
 * 
 * Ventajas del cache en base de datos:
 * - Persistencia entre reinicios del servidor
 * - Compartido entre múltiples instancias de la aplicación
 * - Fácil limpieza y gestión desde SQL
 * - Integración nativa con Laravel
 * - Soporte para transacciones y bloqueos
 * 
 * @package Database\Migrations
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración creando las tablas de cache.
     * 
     * Crea las tablas 'cache' y 'cache_locks' necesarias para
     * el funcionamiento del sistema de cache de Laravel cuando
     * se utiliza el driver de base de datos.
     * 
     * @return void
     */
    public function up(): void
    {
        // Tabla principal de cache para almacenar datos
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary(); // Clave única del cache
            $table->mediumText('value'); // Valor serializado del cache
            $table->integer('expiration'); // Timestamp de expiración Unix
        });

        // Tabla de bloqueos para operaciones concurrentes
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary(); // Clave del bloqueo
            $table->string('owner'); // Identificador del propietario del bloqueo
            $table->integer('expiration'); // Timestamp de expiración del bloqueo
        });
    }

    /**
     * Revierte la migración eliminando las tablas de cache.
     * 
     * Elimina las tablas 'cache' y 'cache_locks', revirtiendo
     * completamente el sistema de cache de base de datos.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
