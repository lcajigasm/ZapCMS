<?php

/**
 * Configuración de Sesiones - CMS-TFG
 * 
 * Este archivo configura el sistema de sesiones del CMS para mantener el estado
 * del usuario entre requests HTTP. Las sesiones son fundamentales para la
 * autenticación, carrito de compras, preferencias del usuario y cualquier
 * dato que necesite persistir durante la navegación.
 * 
 * Drivers de sesión soportados:
 * - File: Almacenamiento en archivos del servidor
 * - Cookie: Almacenamiento encriptado en cookies del cliente
 * - Database: Almacenamiento persistente en base de datos
 * - Memcached: Almacenamiento distribuido en memoria
 * - Redis: Almacenamiento de alto rendimiento con Redis
 * - DynamoDB: Almacenamiento en la nube de Amazon
 * - Array: Almacenamiento en memoria para testing
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Encriptación automática de datos de sesión
 * - Configuración de cookies seguras con SameSite
 * - Regeneración automática de IDs para seguridad
 * - Limpieza automática de sesiones expiradas
 * - Soporte para múltiples dominios y subdominios
 * 
 * Variables de entorno utilizadas:
 * - SESSION_DRIVER: Driver por defecto (database)
 * - SESSION_LIFETIME: Duración de sesión en minutos
 * - SESSION_DOMAIN: Dominio para cookies de sesión
 * - SESSION_SECURE_COOKIE: Cookies solo por HTTPS
 * - SESSION_SAME_SITE: Política SameSite para cookies
 * 
 * Casos de uso en el CMS:
 * - Autenticación y autorización de usuarios
 * - Carrito de compras y preferencias temporales
 * - Datos de formularios multi-paso
 * - Configuraciones temporales del usuario
 * - Mensajes flash y notificaciones
 * - Estado de navegación y filtros aplicados
 * - Datos de sesión para APIs y SPAs
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Driver de Sesión por Defecto
    |--------------------------------------------------------------------------
    |
    | Esta opción determina el driver de sesión por defecto que será utilizado
    | para las requests entrantes. Laravel soporta una variedad de drivers de
    | almacenamiento para persistir datos de sesión. Se proporcionan configuraciones
    | para cada uno de los drivers soportados.
    | 
    | Por defecto se utiliza 'database' para persistencia y escalabilidad,
    | pero 'redis' es recomendado para mejor rendimiento en producción.
    |
    | Soportados: "file", "cookie", "database", "apc",
    |            "memcached", "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Duración de Vida de la Sesión
    |--------------------------------------------------------------------------
    |
    | Aquí puedes especificar el número de minutos que deseas que la sesión
    | sea permitida permanecer inactiva antes de que expire. Si los quieres
    | que expiren inmediatamente al cerrar el navegador, establece esa opción.
    | 
    | Para el CMS se recomienda un balance entre seguridad y usabilidad.
    | 120 minutos (2 horas) es un buen compromiso para la mayoría de casos.
    |
    */

    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Encriptación de Sesión
    |--------------------------------------------------------------------------
    |
    | Esta opción te permite especificar fácilmente que todos tus datos de sesión
    | deben ser encriptados antes de ser almacenados. Toda la encriptación será
    | ejecutada automáticamente por Laravel y puedes usar la sesión normalmente.
    | 
    | La encriptación es altamente recomendada para datos sensibles del CMS.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Ubicación de Archivos de Sesión
    |--------------------------------------------------------------------------
    |
    | Al usar el driver de sesión "file", necesitamos una ubicación donde los
    | archivos de sesión puedan ser almacenados. Se ha establecido un valor por
    | defecto pero puedes especificar una ubicación diferente si es necesario.
    | 
    | Esta ubicación debe ser escribible por el servidor web.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Conexión de Base de Datos de Sesión
    |--------------------------------------------------------------------------
    |
    | Al usar los drivers de sesión "database" o "redis", puedes especificar una
    | conexión que debe ser utilizada para gestionar estas sesiones. Esto debe
    | corresponder a una conexión en tus opciones de configuración de base de datos.
    | 
    | Para el CMS se recomienda usar una conexión dedicada para sesiones
    | si se espera alto tráfico.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tabla de Base de Datos de Sesión
    |--------------------------------------------------------------------------
    |
    | Al usar el driver de sesión "database", puedes especificar la tabla que
    | debe ser utilizada para gestionar las sesiones. Por supuesto, se proporciona
    | un valor por defecto sensato, pero puedes cambiarlo según sea necesario.
    | 
    | La tabla debe tener las columnas apropiadas para almacenar datos de sesión.
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Almacén de Cache de Sesión
    |--------------------------------------------------------------------------
    |
    | Mientras usas uno de los backends de sesión basados en cache del framework,
    | puedes listar un almacén de cache que debe ser utilizado para estas sesiones.
    | Este valor debe coincidir con uno de los "almacenes" de cache configurados.
    | 
    | Afecta a los drivers: "apc", "dynamodb", "memcached", "redis"
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Lotería de Limpieza de Sesión
    |--------------------------------------------------------------------------
    |
    | Algunos drivers de sesión deben limpiar manualmente su ubicación de almacenamiento
    | para deshacerse de sesiones antiguas del almacenamiento. Aquí están las posibilidades
    | de que esto suceda en una request dada. Por defecto, las probabilidades son 2 de 100.
    | 
    | Ajusta según el tráfico esperado del CMS.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Nombre de Cookie de Sesión
    |--------------------------------------------------------------------------
    |
    | Aquí puedes cambiar el nombre de la sesión que será utilizada por el
    | framework. Típicamente, no necesitarás cambiar este valor ya que hacer
    | esto no otorga un beneficio de seguridad significativo para tu aplicación.
    | 
    | Se genera automáticamente basado en el nombre de la aplicación.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Ruta de Cookie de Sesión
    |--------------------------------------------------------------------------
    |
    | La ruta de cookie de sesión determina la ruta para la cual la cookie será
    | considerada disponible. Típicamente, esta será la ruta raíz de tu aplicación,
    | pero eres libre de cambiar esto cuando sea necesario para tu aplicación.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    /*
    |--------------------------------------------------------------------------
    | Dominio de Cookie de Sesión
    |--------------------------------------------------------------------------
    |
    | Aquí puedes cambiar el dominio de la cookie utilizada para identificar una
    | sesión en tu aplicación. Esto determinará qué dominios la cookie está
    | disponible en tu aplicación. Se ha establecido un valor por defecto sensato.
    | 
    | Para subdominios del CMS, usa '.tudominio.com' para compartir sesiones.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Cookies Solo HTTPS
    |--------------------------------------------------------------------------
    |
    | Al establecer esta opción en true, las cookies de sesión solo serán enviadas
    | de vuelta al servidor si el navegador tiene una conexión HTTPS. Esto mantendrá
    | la cookie de ser enviada cuando no puede ser hecha de forma segura.
    | 
    | Debe ser true en producción para seguridad del CMS.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Solo HTTP
    |--------------------------------------------------------------------------
    |
    | Al establecer esta opción en true, las cookies de sesión solo serán accesibles
    | a través del protocolo HTTP y no serán accesibles a lenguajes de scripting
    | como JavaScript. Esta opción puede ayudar a reducir ataques XSS.
    | 
    | Recomendado como true para seguridad del CMS.
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Cookies Same-Site
    |--------------------------------------------------------------------------
    |
    | Esta opción determina cómo tus cookies se comportan cuando se hacen requests
    | cross-site y puede ser utilizada para mitigar ataques CSRF. El valor por
    | defecto no debería requerir cambios, pero puedes modificarlo si es necesario.
    | 
    | Soportados: "lax", "strict", "none", null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Particionado
    |--------------------------------------------------------------------------
    |
    | Al establecer esta opción en true, la cookie tendrá el atributo Partitioned
    | y será almacenada en una jar de cookies particionada. Esto es típicamente
    | requerido cuando la cookie se establece en un contexto de terceros.
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
