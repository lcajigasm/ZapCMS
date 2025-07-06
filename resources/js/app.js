/* ============================================================================
 * Archivo Principal de JavaScript - ZapCMS
 * ============================================================================
 *
 * Este archivo es el punto de entrada principal para todo el JavaScript del
 * ZapCMS. Se encarga de inicializar Alpine.js y configurar las dependencias
 * necesarias para la funcionalidad interactiva de la aplicación.
 *
 * Funcionalidades principales:
 * - Inicialización de Alpine.js para reactividad frontend
 * - Configuración de dependencias JavaScript globales
 * - Punto de entrada para módulos y componentes
 * - Configuración del entorno JavaScript de la aplicación
 *
 * Características técnicas:
 * - Utiliza ES6 modules para importaciones
 * - Alpine.js como framework de reactividad
 * - Configuración global de librerías
 * - Inicialización automática de componentes
 * - Compatibilidad con Vite para build process
 *
 * Dependencias incluidas:
 * - Alpine.js: Framework reactivo ligero para interactividad
 * - Bootstrap.js: Configuración de librerías base (Axios, etc.)
 *
 * Flujo de inicialización:
 * 1. Importación del archivo bootstrap.js
 * 2. Importación de Alpine.js
 * 3. Exposición de Alpine en el objeto window global
 * 4. Inicialización de Alpine.js
 *
 * Alpine.js características:
 * - Framework reactivo de ~15KB
 * - Sintaxis similar a Vue.js
 * - Perfecto para añadir interactividad a HTML
 * - No requiere build step para funcionar
 * - Ideal para aplicaciones Laravel con Blade
 *
 * Casos de uso:
 * - Componentes interactivos en el panel admin
 * - Menús desplegables y navegación dinámica
 * - Formularios con validación en tiempo real
 * - Modales y overlays
 * - Componentes de dashboard y métricas
 * - Funcionalidades AJAX sin jQuery
 *
 * Configuración de build:
 * - Procesado por Vite durante npm run build
 * - Minificado y optimizado para producción
 * - Tree-shaking automático de dependencias no utilizadas
 * - Hot reload durante desarrollo
 *
 * @author Luis Cajigas
 * @version 1.0
 * @framework Alpine.js
 * @bundler Vite
 * @compatibility Modern browsers with ES6 support
 * ============================================================================
 */

// Importar configuración base y dependencias globales
import './bootstrap';
import './dropdown-fix';

// Importar Alpine.js para reactividad frontend
import Alpine from 'alpinejs';

// Exponer Alpine.js globalmente para uso en templates Blade
window.Alpine = Alpine;

// Registrar un atributo global para x-cloak que funcione antes de que Alpine inicialice
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[x-cloak]').forEach(el => {
        el.style.display = 'none';
    });
});

// Inicializar Alpine.js y activar la reactividad
Alpine.start();
