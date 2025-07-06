{{--
/**
 * Vista robots.blade.php - Plantilla para robots.txt dinámico
 * 
 * Esta vista genera el archivo robots.txt de forma dinámica según el entorno
 * y configuración del CMS. Controla el acceso de bots de motores de búsqueda
 * a diferentes secciones del sitio, protegiendo áreas administrativas y
 * proporcionando la ubicación del sitemap para indexación SEO.
 * 
 * Funcionalidades implementadas:
 * - Generación dinámica según entorno (desarrollo/producción)
 * - Protección de rutas administrativas y de autenticación
 * - Configuración flexible de permisos por sección
 * - Referencia automática al sitemap para SEO
 * - Control granular de acceso para bots
 * - Soporte para múltiples configuraciones de entorno
 * 
 * Variables utilizadas:
 * - $disallowAll: Bloquea todo el sitio (entorno desarrollo)
 * - $disallowAdmin: Bloquea solo área administrativa
 * - $sitemap: URL completa del sitemap XML
 * 
 * Rutas protegidas:
 * - /admin/: Panel de administración
 * - /login: Página de inicio de sesión
 * - /register: Página de registro
 * - /password/: Rutas de restablecimiento de contraseña
 * 
 * Casos de uso:
 * - SEO: Guiar indexación de motores de búsqueda
 * - Seguridad: Proteger rutas sensibles
 * - Desarrollo: Bloquear indexación en entornos de prueba
 * - Producción: Permitir indexación controlada
 * 
 * @package Resources\Views
 * @author Luis Cajigas
 * @version 1.0
 */
--}}
User-agent: *
@if($disallowAll)
{{-- Bloquear todo el sitio (entorno desarrollo) --}}
Disallow: /
@else
{{-- Configuración para producción: bloquear solo rutas sensibles --}}
Disallow: /admin/
Disallow: /login
Disallow: /register
Disallow: /password/
@if($disallowAdmin)
{{-- Protección adicional del área administrativa --}}
Disallow: /admin/
@endif
{{-- Permitir indexación del resto del sitio --}}
Allow: /
@endif

{{-- Referencia al sitemap para indexación SEO --}}
Sitemap: {{ $sitemap }}
