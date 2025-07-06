/**
 * Configuración PostCSS - Procesador de CSS para ZapCMS
 * 
 * Este archivo configura PostCSS como procesador de CSS para el proyecto.
 * PostCSS es una herramienta que transforma CSS con plugins JavaScript,
 * permitiendo usar funcionalidades modernas y optimizaciones automáticas
 * en el CSS final. Integra Tailwind CSS y Autoprefixer.
 * 
 * Funcionalidades configuradas:
 * - Procesamiento de Tailwind CSS con todas sus utilidades
 * - Autoprefixing automático para compatibilidad cross-browser
 * - Transformación de CSS moderno a compatible
 * - Optimización y minificación en builds de producción
 * - Integración con Vite para desarrollo y build
 * 
 * Características técnicas:
 * - Configuración ES modules para compatibilidad moderna
 * - Plugins ordenados según dependencias de procesamiento
 * - Integración transparente con herramientas de build
 * - Soporte para CSS variables y funciones modernas
 * - Optimización automática en entornos de producción
 * 
 * Plugins configurados:
 * 
 * 1. tailwindcss: 
 *    - Procesa todas las directivas de Tailwind (@tailwind, @apply, etc.)
 *    - Genera clases de utilidad basadas en configuración
 *    - Purga CSS no utilizado en builds de producción
 *    - Inyecta estilos base, componentes y utilidades
 * 
 * 2. autoprefixer:
 *    - Añade prefijos de vendor automáticamente (-webkit-, -moz-, etc.)
 *    - Basado en datos de Can I Use para compatibilidad
 *    - Elimina prefijos innecesarios para targets específicos
 *    - Garantiza compatibilidad cross-browser sin trabajo manual
 * 
 * Flujo de procesamiento:
 * 1. PostCSS lee archivos CSS fuente
 * 2. Tailwind procesa directivas y genera utilidades
 * 3. Autoprefixer añade prefijos necesarios
 * 4. CSS final optimizado y compatible
 * 
 * Integración con build tools:
 * - Vite: Procesamiento automático durante desarrollo y build
 * - Laravel Mix: Alternativa para proyectos legacy
 * - Webpack: Compatible con configuraciones personalizadas
 * - CLI tools: Procesamiento directo desde línea de comandos
 * 
 * Casos de uso:
 * - Desarrollo con Tailwind CSS y utilidades modernas
 * - Compatibilidad automática con navegadores legacy
 * - Builds optimizados para producción
 * - Workflow moderno de desarrollo CSS
 * - Transformación de CSS sin configuración manual
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

export default {
    plugins: {
        // Procesador de Tailwind CSS - debe ir primero
        tailwindcss: {},
        
        // Autoprefixer para compatibilidad cross-browser - debe ir después
        autoprefixer: {},
    },
};
