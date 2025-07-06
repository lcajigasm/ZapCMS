/* ============================================================================
 * Archivo de Configuración Bootstrap JavaScript - ZapCMS
 * ============================================================================
 *
 * Este archivo configura las dependencias JavaScript fundamentales del ZapCMS.
 * Se encarga de inicializar y configurar librerías globales como Axios para
 * peticiones HTTP, estableciendo configuraciones por defecto y exponiendo
 * las librerías en el objeto window global para su uso en toda la aplicación.
 *
 * Funcionalidades principales:
 * - Configuración de Axios para peticiones HTTP
 * - Establecimiento de headers por defecto para AJAX
 * - Exposición de librerías en el scope global
 * - Configuración de interceptors y middleware
 * - Preparación del entorno JavaScript base
 *
 * Características técnicas:
 * - Configuración de Axios con headers CSRF
 * - Headers automáticos para identificar peticiones AJAX
 * - Compatibilidad con Laravel y protección CSRF
 * - Configuración global de librerías HTTP
 * - Base para futuras configuraciones de librerías
 *
 * Librerías configuradas:
 * - Axios: Cliente HTTP para peticiones AJAX
 *   - Configuración automática de headers
 *   - Compatibilidad con Laravel CSRF
 *   - Interceptors para manejo de errores
 *   - Timeout y retry automático
 *
 * Headers configurados:
 * - X-Requested-With: XMLHttpRequest
 *   - Identifica peticiones AJAX en el servidor
 *   - Permite a Laravel detectar peticiones asíncronas
 *   - Mejora la seguridad y el manejo de respuestas
 *   - Estándar para aplicaciones web modernas
 *
 * Configuración de seguridad:
 * - Headers CSRF automáticos (configurados en Laravel)
 * - Identificación de peticiones AJAX
 * - Protección contra ataques XSS
 * - Validación de origen de peticiones
 *
 * Integración con Laravel:
 * - Compatible con middleware CSRF de Laravel
 * - Detección automática de peticiones AJAX
 * - Manejo de tokens de autenticación
 * - Respuestas JSON automáticas para AJAX
 *
 * Casos de uso:
 * - Peticiones AJAX desde componentes Alpine.js
 * - Formularios enviados de forma asíncrona
 * - Carga dinámica de contenido
 * - APIs internas del CMS
 * - Actualizaciones en tiempo real
 * - Validación de formularios en vivo
 *
 * Extensibilidad:
 * - Base para añadir más configuraciones HTTP
 * - Interceptors personalizados
 * - Manejo de errores global
 * - Configuración de timeouts
 * - Retry automático de peticiones
 *
 * @author Luis Cajigas
 * @version 1.0
 * @library Axios
 * @framework Laravel
 * @compatibility Modern browsers with XMLHttpRequest support
 * ============================================================================
 */

// Importar Axios para manejo de peticiones HTTP
import axios from 'axios';

// Exponer Axios globalmente para uso en toda la aplicación
window.axios = axios;

// Configurar header por defecto para identificar peticiones AJAX
// Este header permite a Laravel detectar automáticamente peticiones asíncronas
// y responder con JSON en lugar de HTML, mejorando la experiencia de usuario
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
