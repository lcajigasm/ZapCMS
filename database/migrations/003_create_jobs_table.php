<?php

/**
 * Migración CreateJobsTable - Sistema de colas de trabajo de Laravel
 * 
 * Esta migración crea las tablas necesarias para el sistema de colas (queues)
 * de Laravel cuando se utiliza el driver 'database'. Permite procesar tareas
 * de forma asíncrona, gestionar trabajos en lotes y manejar fallos de manera
 * robusta para mejorar el rendimiento y la experiencia del usuario.
 * 
 * Tablas creadas:
 * - jobs: Cola principal de trabajos pendientes y en proceso
 * - job_batches: Gestión de trabajos agrupados en lotes
 * - failed_jobs: Registro de trabajos que fallaron para análisis y reintento
 * 
 * Características implementadas:
 * - Procesamiento asíncrono de tareas pesadas
 * - Sistema de reintentos automáticos con límites
 * - Gestión de trabajos en lotes con seguimiento de progreso
 * - Registro detallado de fallos para debugging
 * - Múltiples colas para priorización de tareas
 * - Reserva de trabajos para prevenir procesamiento duplicado
 * 
 * Casos de uso:
 * - Envío de emails masivos sin bloquear la interfaz
 * - Procesamiento de imágenes y archivos multimedia
 * - Generación de reportes complejos
 * - Sincronización con APIs externas
 * - Limpieza y mantenimiento de datos
 * - Notificaciones push y en tiempo real
 * - Backup y exportación de datos
 * - Análisis y procesamiento de logs
 * 
 * Ventajas del sistema de colas:
 * - Mejora la respuesta de la aplicación web
 * - Permite escalabilidad horizontal con workers
 * - Gestión robusta de errores y reintentos
 * - Monitoreo y análisis de rendimiento
 * - Procesamiento en segundo plano confiable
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
     * Ejecuta la migración creando las tablas del sistema de colas.
     * 
     * Crea las tablas 'jobs', 'job_batches' y 'failed_jobs' necesarias
     * para el funcionamiento completo del sistema de colas de Laravel
     * con soporte para trabajos individuales, lotes y gestión de errores.
     * 
     * @return void
     */
    public function up(): void
    {
        // Tabla principal de trabajos en cola
        Schema::create('jobs', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('queue')->index(); // Nombre de la cola (default, emails, etc.)
            $table->longText('payload'); // Datos serializados del trabajo
            $table->unsignedTinyInteger('attempts'); // Número de intentos realizados
            $table->unsignedInteger('reserved_at')->nullable(); // Timestamp de reserva del trabajo
            $table->unsignedInteger('available_at'); // Timestamp cuando estará disponible
            $table->unsignedInteger('created_at'); // Timestamp de creación
        });

        // Tabla para gestión de trabajos en lotes
        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary(); // UUID único del lote
            $table->string('name'); // Nombre descriptivo del lote
            $table->integer('total_jobs'); // Total de trabajos en el lote
            $table->integer('pending_jobs'); // Trabajos pendientes de procesar
            $table->integer('failed_jobs'); // Trabajos que fallaron
            $table->longText('failed_job_ids'); // IDs de trabajos fallidos (JSON)
            $table->mediumText('options')->nullable(); // Opciones del lote (JSON)
            $table->integer('cancelled_at')->nullable(); // Timestamp de cancelación
            $table->integer('created_at'); // Timestamp de creación del lote
            $table->integer('finished_at')->nullable(); // Timestamp de finalización
        });

        // Tabla para trabajos que fallaron
        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('uuid')->unique(); // UUID único del trabajo fallido
            $table->text('connection'); // Conexión de cola utilizada
            $table->text('queue'); // Cola donde falló el trabajo
            $table->longText('payload'); // Datos del trabajo que falló
            $table->longText('exception'); // Excepción completa para debugging
            $table->timestamp('failed_at')->useCurrent(); // Timestamp del fallo
        });
    }

    /**
     * Revierte la migración eliminando las tablas del sistema de colas.
     * 
     * Elimina las tablas 'jobs', 'job_batches' y 'failed_jobs',
     * revirtiendo completamente el sistema de colas de base de datos.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
