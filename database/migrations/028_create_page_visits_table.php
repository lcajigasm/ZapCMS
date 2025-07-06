<?php

/**
 * Migración CreatePageVisitsTable - Sistema de analytics y tracking de visitas
 * 
 * Esta migración crea la tabla para registrar y analizar todas las visitas
 * a páginas del CMS. Implementa un sistema completo de analytics que captura
 * información detallada sobre visitantes, dispositivos, ubicación geográfica
 * y comportamiento de navegación para análisis de tráfico y optimización.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - url: URL completa visitada
 * - route_name: Nombre de la ruta Laravel (nullable)
 * - visitable: Relación polimórfica con Post, Page u otros modelos
 * - ip_address: IP del visitante para geolocalización
 * - user_agent: String completo del user agent
 * - referer_url: URL de referencia (de dónde vino el visitante)
 * - duration_seconds: Tiempo de permanencia en la página
 * - device_data: Datos detallados del dispositivo en JSON
 * - browser: Navegador detectado
 * - browser_version: Versión del navegador
 * - operating_system: Sistema operativo detectado
 * - device_type: Tipo de dispositivo (mobile, tablet, desktop)
 * - screen_width/height: Resolución de pantalla
 * - country/city: Ubicación geográfica del visitante
 * - user_id: Usuario autenticado (nullable para visitantes anónimos)
 * - is_unique: Flag para identificar visitas únicas
 * - visited_at: Timestamp exacto de la visita
 * - timestamps: created_at y updated_at automáticos
 * 
 * Características implementadas:
 * - Tracking completo de visitas con detalles técnicos
 * - Relaciones polimórficas para flexibilidad
 * - Detección automática de dispositivos y navegadores
 * - Geolocalización por IP
 * - Tracking de tiempo de permanencia
 * - Análisis de fuentes de tráfico (referer)
 * - Soporte para usuarios autenticados y anónimos
 * - Índices optimizados para consultas de analytics
 * 
 * Casos de uso:
 * - Analytics de tráfico web
 * - Análisis de comportamiento de usuarios
 * - Optimización de contenido por dispositivo
 * - Estudios de geolocalización de audiencia
 * - Análisis de fuentes de tráfico
 * - Métricas de engagement (tiempo en página)
 * - Identificación de contenido popular
 * - Optimización de experiencia móvil
 * 
 * Índices para optimización:
 * - url: Para análisis por página específica
 * - route_name: Para agrupación por rutas
 * - browser: Para estadísticas de navegadores
 * - operating_system: Para análisis de SO
 * - device_type: Para métricas móvil vs desktop
 * - country: Para análisis geográfico
 * 
 * Integración con sistemas:
 * - Middleware de tracking de visitas
 * - Sistema de geolocalización por IP
 * - Detección de dispositivos y navegadores
 * - Dashboards de analytics
 * - Reportes de tráfico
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
     * Ejecuta la migración creando la tabla de visitas de páginas.
     * 
     * Crea la tabla 'page_visits' con todos los campos necesarios para
     * un sistema completo de analytics web. Incluye campos para tracking
     * detallado de dispositivos, geolocalización y comportamiento.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            
            // Información de la página visitada
            $table->string('url')->index(); // URL completa visitada
            $table->string('route_name')->nullable()->index(); // Nombre de ruta Laravel
            $table->nullableMorphs('visitable'); // Relación polimórfica (Post, Page, etc.)
            
            // Información del visitante
            $table->ipAddress('ip_address'); // IP para geolocalización
            $table->string('user_agent')->nullable(); // User agent completo
            $table->string('referer_url')->nullable(); // URL de referencia
            $table->unsignedInteger('duration_seconds')->default(0); // Tiempo en página
            
            // Datos detallados del dispositivo
            $table->json('device_data')->nullable(); // Datos técnicos en JSON
            $table->string('browser')->nullable()->index(); // Navegador detectado
            $table->string('browser_version')->nullable(); // Versión del navegador
            $table->string('operating_system')->nullable()->index(); // SO detectado
            $table->string('device_type')->nullable()->index(); // mobile, tablet, desktop
            $table->unsignedInteger('screen_width')->nullable(); // Ancho de pantalla
            $table->unsignedInteger('screen_height')->nullable(); // Alto de pantalla
            
            // Información geográfica
            $table->string('country')->nullable()->index(); // País del visitante
            $table->string('city')->nullable(); // Ciudad del visitante
            
            // Información de usuario
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Usuario autenticado
            $table->boolean('is_unique')->default(true); // Flag de visita única
            
            // Timestamps
            $table->timestamp('visited_at'); // Momento exacto de la visita
            $table->timestamps(); // created_at y updated_at automáticos
        });
    }

    /**
     * Revierte la migración eliminando la tabla de visitas.
     * 
     * Elimina la tabla 'page_visits' completamente, revirtiendo
     * todos los cambios realizados en el método up().
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
