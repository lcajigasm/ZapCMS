<?php

/**
 * Migración AddPreferredLocaleToUsersTable - Sistema de internacionalización por usuario
 * 
 * Esta migración añade el campo preferred_locale a la tabla de usuarios para
 * implementar un sistema de internacionalización personalizado. Permite que
 * cada usuario configure su idioma preferido independientemente de la
 * configuración global de la aplicación.
 * 
 * Campo añadido:
 * - preferred_locale: Código ISO 639-1 del idioma preferido del usuario
 * 
 * Características implementadas:
 * - Código de idioma de 2 caracteres según estándar ISO 639-1
 * - Campo nullable para usuarios que usan idioma por defecto
 * - Posicionado después del campo password para organización lógica
 * - Base para sistema de localización personalizada
 * 
 * Idiomas soportados (ejemplos):
 * - 'es': Español
 * - 'en': Inglés
 * - 'fr': Francés
 * - 'de': Alemán
 * - 'it': Italiano
 * - 'pt': Portugués
 * 
 * Casos de uso:
 * - Personalización de idioma por usuario registrado
 * - Interfaz multiidioma adaptativa
 * - Emails en idioma preferido del usuario
 * - Notificaciones localizadas
 * - Contenido dinámico según preferencias
 * - Experiencia de usuario personalizada
 * 
 * Integración con sistemas:
 * - Middleware de detección de idioma
 * - Sistema de traducciones de Laravel
 * - Configuración automática de locale
 * - Fallback a idioma por defecto si es null
 * - Validación de códigos de idioma soportados
 * 
 * Flujo de funcionamiento:
 * 1. Usuario selecciona idioma en configuración de perfil
 * 2. Se almacena código ISO en preferred_locale
 * 3. Middleware detecta preferencia en cada request
 * 4. Se configura App::setLocale() automáticamente
 * 5. Toda la interfaz se muestra en idioma preferido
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
     * Ejecuta la migración añadiendo el campo preferred_locale.
     * 
     * Añade el campo preferred_locale a la tabla users para permitir
     * que cada usuario configure su idioma preferido. El campo es
     * nullable para mantener compatibilidad con usuarios existentes.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Campo para idioma preferido del usuario (código ISO 639-1)
            // Nullable para usuarios que usan idioma por defecto
            $table->string('preferred_locale', 2)->nullable()->after('password');
        });
    }

    /**
     * Revierte la migración eliminando el campo preferred_locale.
     * 
     * Elimina el campo preferred_locale de la tabla users,
     * revirtiendo completamente el sistema de idioma personalizado.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('preferred_locale');
        });
    }
};
