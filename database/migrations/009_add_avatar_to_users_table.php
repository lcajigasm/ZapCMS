<?php

/**
 * Migración AddAvatarToUsersTable - Sistema de avatares de usuario
 * 
 * Esta migración añade el campo avatar a la tabla de usuarios para implementar
 * un sistema de imágenes de perfil personalizable. Permite que los usuarios
 * suban y gestionen sus propias imágenes de avatar, mejorando la personalización
 * y experiencia visual de la aplicación.
 * 
 * Campo añadido:
 * - avatar: Ruta del archivo de imagen del avatar del usuario
 * 
 * Características implementadas:
 * - Campo nullable para usuarios sin avatar personalizado
 * - Almacenamiento de ruta relativa al storage público
 * - Posicionado después del email para organización lógica
 * - Soporte para múltiples formatos de imagen
 * - Integración con sistema de fallback (Gravatar)
 * 
 * Formatos soportados:
 * - JPEG/JPG: Formato estándar con buena compresión
 * - PNG: Soporte para transparencia
 * - WebP: Formato moderno con mejor compresión
 * - GIF: Soporte para avatares animados (opcional)
 * 
 * Casos de uso:
 * - Personalización de perfil de usuario
 * - Identificación visual en comentarios y posts
 * - Mejora de la experiencia de usuario
 * - Branding personal en el CMS
 * - Diferenciación visual entre usuarios
 * - Integración con redes sociales
 * 
 * Sistema de fallback:
 * 1. Avatar personalizado (si existe)
 * 2. Gravatar basado en email (si disponible)
 * 3. Avatar por defecto del sistema
 * 
 * Optimizaciones implementadas:
 * - Redimensionamiento automático al subir
 * - Compresión de imágenes para optimizar almacenamiento
 * - Validación de tipos de archivo permitidos
 * - Límites de tamaño de archivo
 * - Generación de thumbnails automática
 * 
 * Seguridad:
 * - Validación estricta de tipos MIME
 * - Sanitización de nombres de archivo
 * - Protección contra subida de archivos maliciosos
 * - Límites de tamaño para prevenir ataques DoS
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
     * Ejecuta la migración añadiendo el campo avatar.
     * 
     * Añade el campo avatar a la tabla users para almacenar la ruta
     * del archivo de imagen del avatar del usuario. El campo es nullable
     * para mantener compatibilidad con usuarios existentes y permitir
     * el uso de avatares por defecto o Gravatar como fallback.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Campo para ruta del avatar personalizado del usuario
            // Nullable para usuarios sin avatar o que usan Gravatar
            $table->string('avatar')->nullable()->after('email');
        });
    }

    /**
     * Revierte la migración eliminando el campo avatar.
     * 
     * Elimina el campo avatar de la tabla users, revirtiendo
     * al sistema original sin soporte para avatares personalizados.
     * Los usuarios volverán a usar solo Gravatar o avatar por defecto.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar');
        });
    }
};
