/**
 * Configuración Vite - Build tool y servidor de desarrollo para assets
 * 
 * Este archivo configura Vite como herramienta de build para el proyecto Laravel,
 * reemplazando Laravel Mix con una solución más moderna y rápida. Vite proporciona
 * hot module replacement (HMR), builds optimizados y mejor experiencia de desarrollo.
 * 
 * Funcionalidades configuradas:
 * - Compilación de CSS con Tailwind CSS
 * - Bundling de JavaScript moderno
 * - Hot Module Replacement para desarrollo
 * - Optimización automática para producción
 * - Integración nativa con Laravel
 * 
 * Características técnicas:
 * - Plugin oficial de Laravel para Vite
 * - Auto-refresh del navegador en cambios
 * - Soporte para ES modules nativos
 * - Tree-shaking automático
 * - Minificación y optimización de assets
 * - Source maps para debugging
 * 
 * Assets procesados:
 * - resources/css/app.css: Estilos principales con Tailwind
 * - resources/js/app.js: JavaScript de la aplicación
 * 
 * Comandos disponibles:
 * - npm run dev: Servidor de desarrollo con HMR
 * - npm run build: Build optimizado para producción
 * - npm run preview: Preview del build de producción
 * 
 * Casos de uso:
 * - Desarrollo con recarga automática
 * - Compilación de assets para producción
 * - Optimización de CSS y JavaScript
 * - Integración con workflow de Laravel
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // Assets de entrada que Vite debe procesar
            input: [
                'resources/css/app.css',    // Estilos principales con Tailwind CSS
                'resources/js/app.js'       // JavaScript de la aplicación
            ],
            // Habilitar auto-refresh del navegador en cambios de archivos
            refresh: true,
        }),
    ],
});
