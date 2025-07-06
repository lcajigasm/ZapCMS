<?php

/**
 * Migración CreateSettingsTable - Sistema de configuraciones dinámicas
 * 
 * Esta migración crea la tabla para almacenar configuraciones dinámicas
 * del CMS que pueden ser modificadas desde el panel de administración
 * sin necesidad de editar archivos de configuración o reiniciar la
 * aplicación. Proporciona flexibilidad para ajustes en tiempo real.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - key: Clave única de la configuración (ej: 'api_enabled', 'site_name')
 * - value: Valor de la configuración (texto, JSON, boolean como string)
 * - timestamps: created_at y updated_at para auditoría de cambios
 * 
 * Características implementadas:
 * - Clave única para evitar duplicados
 * - Valor como texto para flexibilidad de tipos
 * - Timestamps para auditoría de cambios
 * - Soporte para valores complejos (JSON)
 * - Configuraciones modificables en tiempo real
 * 
 * Tipos de configuraciones soportadas:
 * - Habilitación/deshabilitación de funcionalidades (api_enabled)
 * - Configuraciones de sitio (site_name, site_description)
 * - Límites y umbrales (max_upload_size, posts_per_page)
 * - Configuraciones de email (smtp_settings)
 * - Configuraciones de cache (cache_duration)
 * - Configuraciones de SEO (meta_defaults)
 * - Configuraciones de seguridad (2fa_required)
 * 
 * Casos de uso:
 * - Habilitar/deshabilitar API sin reiniciar
 * - Configurar límites de subida de archivos
 * - Ajustar configuraciones de email
 * - Modificar configuraciones de SEO
 * - Controlar funcionalidades por feature flags
 * - Configurar integraciones de terceros
 * - Ajustar configuraciones de cache
 * 
 * Ventajas del sistema:
 * - Configuraciones modificables desde admin panel
 * - No requiere reinicio de aplicación
 * - Auditoría de cambios con timestamps
 * - Flexibilidad para nuevas configuraciones
 * - Soporte para valores complejos (JSON)
 * - Fácil backup y restauración
 * 
 * Integración con sistemas:
 * - Panel de administración para edición
 * - Helper functions para acceso rápido
 * - Cache para optimización de consultas
 * - Validación de valores según tipo
 * - Sistema de configuración de Laravel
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
     * Ejecuta la migración creando la tabla de configuraciones.
     * 
     * Crea la tabla 'settings' para almacenar configuraciones dinámicas
     * del CMS que pueden ser modificadas desde el panel de administración.
     * Utiliza un sistema clave-valor flexible para máxima adaptabilidad.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('key')->unique(); // Clave única de configuración (ej: 'api_enabled')
            $table->text('value')->nullable(); // Valor de la configuración (flexible para cualquier tipo)
            $table->timestamps(); // Auditoría: cuándo se creó/modificó la configuración
        });
    }

    /**
     * Revierte la migración eliminando la tabla de configuraciones.
     * 
     * Elimina la tabla 'settings' completamente, revirtiendo
     * todos los cambios realizados en el método up().
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
