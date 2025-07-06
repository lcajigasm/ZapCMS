/**
 * Configuración Tailwind CSS - Framework de utilidades CSS para ZapCMS
 * 
 * Este archivo configura Tailwind CSS como framework de utilidades para el proyecto.
 * Tailwind proporciona clases de utilidad de bajo nivel para construir diseños
 * personalizados rápidamente sin salir del HTML. La configuración incluye modo
 * oscuro, rutas de contenido, extensiones de tema y plugins.
 * 
 * Funcionalidades configuradas:
 * - Modo oscuro basado en clases CSS (class-based dark mode)
 * - Escaneo de archivos para purgar CSS no utilizado
 * - Extensión de tema con tipografías personalizadas
 * - Plugin de formularios para estilos consistentes
 * - Optimización automática para builds de producción
 * 
 * Características técnicas:
 * - Purging automático de CSS no utilizado para builds optimizados
 * - Soporte para modo oscuro con toggle manual
 * - Integración con Laravel Blade templates
 * - Tipografía Figtree como fuente principal
 * - Plugin @tailwindcss/forms para estilos de formularios
 * - Compatible con Vite para desarrollo y producción
 * 
 * Archivos escaneados:
 * - Laravel Pagination views: Para estilos de paginación
 * - Framework compiled views: Vistas compiladas de Laravel
 * - Blade templates: Todas las plantillas del proyecto
 * 
 * Modo oscuro:
 * - Estrategia 'class': Requiere clase 'dark' en elemento padre
 * - Toggle manual por JavaScript o configuración de usuario
 * - No depende de preferencias del sistema automáticamente
 * 
 * Extensiones de tema:
 * - Familia de fuentes: Figtree como sans-serif principal
 * - Hereda configuración por defecto de Tailwind
 * - Mantiene escalas de espaciado y colores estándar
 * 
 * Plugins incluidos:
 * - @tailwindcss/forms: Estilos base para elementos de formulario
 * - Normalización de inputs, selects, textareas, etc.
 * - Estilos consistentes entre navegadores
 * 
 * Casos de uso:
 * - Desarrollo rápido de interfaces con clases de utilidad
 * - Diseño responsive automático con prefijos
 * - Modo oscuro para mejor experiencia de usuario
 * - Estilos consistentes en formularios y componentes
 * - Builds optimizados con CSS minimal en producción
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Habilitar modo oscuro basado en clases CSS
    darkMode: 'class',
    
    // Archivos a escanear para extraer clases utilizadas
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    // Configuración y extensiones del tema
    theme: {
        extend: {
            fontFamily: {
                // Usar Figtree como fuente principal sans-serif
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    // Plugins adicionales para funcionalidades específicas
    plugins: [
        forms,    // Plugin para estilos base de formularios
    ],
};
