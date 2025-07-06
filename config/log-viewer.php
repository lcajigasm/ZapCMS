<?php

/**
 * Configuración del Visualizador de Logs - CMS-TFG
 * 
 * Este archivo define la configuración completa del OPcodes Log Viewer,
 * una herramienta web interactiva para visualizar y gestionar los logs
 * del sistema Laravel. Permite acceso seguro y organizado a todos los
 * archivos de log del CMS.
 * 
 * Funcionalidades principales:
 * - Visualización web de logs de Laravel en tiempo real
 * - Navegación por archivos y carpetas de logs
 * - Búsqueda y filtrado avanzado de entradas
 * - Descarga de archivos de log individuales
 * - Limpieza de cache de logs para optimización
 * - Soporte para logs de múltiples hosts remotos
 * 
 * Características de seguridad:
 * - Acceso restringido solo a administradores autenticados
 * - Middleware de autorización en múltiples capas
 * - Protección CSRF en formularios y acciones
 * - Validación de permisos en cada petición
 * - URLs protegidas bajo ruta administrativa
 * 
 * Configuraciones técnicas:
 * - Integración con sistema de middleware del CMS
 * - Cache optimizado para navegación rápida
 * - Soporte para diferentes formatos de fecha/hora
 * - Configuración de zona horaria personalizable
 * - Filtros de stack traces para mejor legibilidad
 * 
 * Variables de entorno utilizadas:
 * - LOG_VIEWER_ENABLED: Habilitar/deshabilitar el visor (true por defecto)
 * - LOG_VIEWER_API_ONLY: Modo solo API sin interfaz web (false por defecto)
 * - LOG_VIEWER_CACHE_DRIVER: Driver de cache personalizado
 * - LOG_VIEWER_API_STATEFUL_DOMAINS: Dominios para API stateful
 * 
 * Casos de uso:
 * - Monitoreo de errores y eventos del sistema
 * - Debugging y resolución de problemas
 * - Auditoría de actividad del sistema
 * - Análisis de rendimiento y comportamiento
 * - Gestión de logs en entornos de producción
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 * @since 1.0.0
 * @requires opcodesio/log-viewer ^3.17
 */

use Opcodes\LogViewer\Enums\FolderSortingMethod;
use Opcodes\LogViewer\Enums\SortingOrder;
use Opcodes\LogViewer\Enums\Theme;

return [

    /*
    |--------------------------------------------------------------------------
    | Estado del Visualizador de Logs
    |--------------------------------------------------------------------------
    |
    | Controla si el Log Viewer está habilitado y accesible a través del navegador.
    | Cuando está deshabilitado, ninguna ruta del log viewer será accesible.
    | Útil para deshabilitar temporalmente en entornos específicos sin
    | desinstalar el paquete completo.
    |
    */

    'enabled' => env('LOG_VIEWER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Modo Solo API
    |--------------------------------------------------------------------------
    |
    | Cuando está habilitado, solo las rutas de API estarán disponibles,
    | sin interfaz web. Útil para integraciones personalizadas o cuando
    | se quiere construir una interfaz propia consumiendo solo la API.
    |
    */

    'api_only' => env('LOG_VIEWER_API_ONLY', false),

    /*
    |--------------------------------------------------------------------------
    | Requerir Autenticación en Producción
    |--------------------------------------------------------------------------
    |
    | Fuerza la autenticación cuando la aplicación está en modo producción.
    | Proporciona una capa adicional de seguridad asegurando que los logs
    | nunca sean accesibles públicamente en entornos de producción.
    |
    */

    'require_auth_in_production' => true,

    /*
    |--------------------------------------------------------------------------
    | Dominio del Visualizador de Logs
    |--------------------------------------------------------------------------
    |
    | Especifica el dominio donde el Log Viewer estará activo. Si se deja
    | vacío, estará disponible en todos los dominios. Útil para restringir
    | el acceso a subdominios específicos o entornos de administración.
    |
    */

    'route_domain' => null,

    /*
    |--------------------------------------------------------------------------
    | Ruta del Visualizador de Logs
    |--------------------------------------------------------------------------
    |
    | Define la URL bajo la cual estará disponible el Log Viewer.
    | Por defecto está configurado en 'admin/logs' para mantener
    | consistencia con la estructura administrativa del CMS.
    |
    */

    'route_path' => 'admin/logs',

    /*
    |--------------------------------------------------------------------------
    | URL de Regreso al Sistema
    |--------------------------------------------------------------------------
    |
    | Cuando se configura, muestra un enlace para regresar fácilmente a esta URL
    | desde el Log Viewer. Establecido como null lo oculta completamente.
    | Configurado para regresar al panel de administración del CMS.
    |
    */

    'back_to_system_url' => '/admin',

    /*
    |--------------------------------------------------------------------------
    | Etiqueta del Enlace de Regreso
    |--------------------------------------------------------------------------
    |
    | Texto que se muestra en el botón de regreso al sistema.
    | Personalizado para el idioma español del CMS.
    |
    */

    'back_to_system_label' => 'Volver al Panel de Administración',

    /*
    |--------------------------------------------------------------------------
    | Zona Horaria del Visualizador
    |--------------------------------------------------------------------------
    |
    | Zona horaria en la cual mostrar las fechas en la interfaz.
    | Por defecto utiliza la zona horaria de la aplicación definida
    | en config/app.php (Europe/Madrid para este CMS).
    |
    */

    'timezone' => null,

    /*
    |--------------------------------------------------------------------------
    | Formato de Fecha y Hora
    |--------------------------------------------------------------------------
    |
    | Formato utilizado para mostrar timestamps en la interfaz de usuario.
    | Sigue el formato estándar Y-m-d H:i:s para consistencia con
    | el resto del sistema del CMS.
    |
    */

    'datetime_format' => 'Y-m-d H:i:s',

    /*
    |--------------------------------------------------------------------------
    | Middleware de Rutas del Log Viewer
    |--------------------------------------------------------------------------
    |
    | Middleware opcional a utilizar al cargar la página inicial del Log Viewer.
    | Configurado con seguridad en capas: web (sesiones/CSRF), auth (autenticación)
    | y admin (autorización de administrador) para máxima protección.
    |
    */

    'middleware' => [
        'web',          // Proporciona sesiones, CSRF y cookies
        'auth',         // Requiere usuario autenticado
        'admin',        // Requiere permisos de administrador
    ],

    /*
    |--------------------------------------------------------------------------
    | Middleware de API del Log Viewer
    |--------------------------------------------------------------------------
    |
    | Middleware opcional para cada petición de API. La misma API también
    | es utilizada desde la interfaz de usuario del Log Viewer.
    | Misma configuración de seguridad que las rutas principales.
    |
    */

    'api_middleware' => [
        'web',          // Proporciona sesiones y CSRF
        'auth',         // Requiere usuario autenticado  
        'admin',        // Requiere permisos de administrador
    ],

    /*
    |--------------------------------------------------------------------------
    | Dominios Stateful de la API
    |--------------------------------------------------------------------------
    |
    | Dominios que deben ser tratados como "stateful" para la API.
    | Configurado a través de variable de entorno como lista separada por comas.
    | Útil para integraciones con subdominios del CMS.
    |
    */

    'api_stateful_domains' => env('LOG_VIEWER_API_STATEFUL_DOMAINS') ? explode(',', env('LOG_VIEWER_API_STATEFUL_DOMAINS')) : null,

    /*
    |--------------------------------------------------------------------------
    | Hosts Remotos del Log Viewer
    |--------------------------------------------------------------------------
    |
    | El Log Viewer soporta visualizar logs de Laravel desde hosts remotos.
    | Los hosts remotos deben estar ejecutando Log Viewer también. 
    | Útil para monitorear múltiples instancias del CMS desde un panel central.
    |
    */

    'hosts' => [
        
        /*
         * Configuración del Host Local
         * 
         * Representa la instancia actual del CMS. El nombre se genera
         * dinámicamente basado en la variable de entorno APP_ENV.
         */
        'local' => [
            'name' => ucfirst(env('APP_ENV', 'local')),
        ],

        /*
         * Ejemplo de Configuración para Host de Staging
         * 
         * Descomentarla y configurar para conectar con instancia de staging.
         * Incluye autenticación HTTP básica y verificación de certificados SSL.
         */
        // 'staging' => [
        //     'name' => 'Staging',
        //     'host' => 'https://staging.example.com/log-viewer',
        //     'auth' => [      // Autenticación HTTP Basic
        //         'username' => 'username',
        //         'password' => 'password',
        //     ],
        //     'verify_server_certificate' => true,
        // ],

        /*
         * Ejemplo de Configuración para Host de Producción
         * 
         * Descomentarla para conectar con instancia de producción.
         * Utiliza autenticación Bearer token y headers personalizados.
         */
        // 'production' => [
        //     'name' => 'Production',
        //     'host' => 'https://example.com/log-viewer',
        //     'auth' => [      // Autenticación Bearer token
        //         'token' => env('LOG_VIEWER_PRODUCTION_TOKEN'),
        //     ],
        //     'headers' => [
        //         'X-Foo' => 'Bar',
        //     ],
        //     'verify_server_certificate' => true,
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Patrones de Archivos a Incluir
    |--------------------------------------------------------------------------
    |
    | Especifica qué archivos de log debe buscar y mostrar el Log Viewer.
    | Incluye logs estándar de Laravel y logs de servicios del sistema
    | comúnmente utilizados en desarrollo y producción.
    |
    */

    'include_files' => [
        '*.log',                    // Todos los archivos .log
        '**/*.log',                 // Archivos .log en subdirectorios

        /*
         * Logs de Servicios del Sistema
         * 
         * Se pueden incluir rutas a otros tipos de logs como apache, nginx, etc.
         * El formato clave => valor permite renombrar y agrupar múltiples
         * rutas en una carpeta en la interfaz de usuario.
         */
        '/var/log/httpd/*' => 'Apache',
        '/var/log/nginx/*' => 'Nginx',

        /*
         * Logs de macOS con Apple Silicon
         * 
         * Rutas comunes para logs de servicios en sistemas macOS
         * con procesadores Apple Silicon y Homebrew.
         */
        '/opt/homebrew/var/log/nginx/*',
        '/opt/homebrew/var/log/httpd/*',
        '/opt/homebrew/var/log/php-fpm.log',
        '/opt/homebrew/var/log/postgres*log',
        '/opt/homebrew/var/log/redis*log',
        '/opt/homebrew/var/log/supervisor*log',

        /*
         * Rutas Absolutas Personalizadas
         * 
         * Descomenta y configura rutas absolutas adicionales según necesites.
         * Útil para logs personalizados del CMS o servicios específicos.
         */
        // '/absolute/paths/supported',
    ],

    /*
    |--------------------------------------------------------------------------
    | Patrones de Archivos a Excluir
    |--------------------------------------------------------------------------
    |
    | Archivos que deben ser excluidos del Log Viewer.
    | Esta configuración tiene precedencia sobre los archivos incluidos.
    | Útil para ocultar logs sensibles o temporales.
    |
    */

    'exclude_files' => [
        /*
         * Ejemplos de Archivos a Excluir
         * 
         * Descomenta y configura según necesites excluir archivos específicos.
         * Útil para logs con información sensible o archivos temporales.
         */
        // 'my_secret.log'
        // 'temp_*.log'
        // 'debug_*.log'
    ],

    /*
    |--------------------------------------------------------------------------
    | Ocultar Archivos Desconocidos
    |--------------------------------------------------------------------------
    |
    | Las opciones de incluir/excluir arriba pueden capturar archivos que no
    | son logs soportados por Log Viewer. En ese caso, puedes ocultarlos
    | de la interfaz y llamadas API estableciendo esto en true.
    |
    */

    'hide_unknown_files' => true,

    /*
    |--------------------------------------------------------------------------
    | Filtros de Stack Trace Cortos
    |--------------------------------------------------------------------------
    |
    | Las líneas que contengan cualquiera de estas cadenas serán excluidas
    | del log completo cuando la función de "Stack Traces Cortos" esté habilitada
    | en la interfaz de usuario. Mejora la legibilidad filtrando código de framework.
    |
    */

    'shorter_stack_trace_excludes' => [
        '/vendor/symfony/',                 // Framework Symfony
        '/vendor/laravel/framework/',       // Framework Laravel
        '/vendor/barryvdh/laravel-debugbar/', // Laravel Debugbar
    ],

    /*
    |--------------------------------------------------------------------------
    | Driver de Cache
    |--------------------------------------------------------------------------
    |
    | Driver de cache a utilizar para almacenar los índices de logs.
    | Los índices se usan para acelerar la navegación de logs.
    | Por defecto utiliza el driver de cache de la aplicación.
    |
    */

    'cache_driver' => env('LOG_VIEWER_CACHE_DRIVER', null),

    /*
    |--------------------------------------------------------------------------
    | Prefijo de Clave de Cache
    |--------------------------------------------------------------------------
    |
    | Log Viewer prefija todas las claves de cache creadas con este valor.
    | Si por alguna razón quieres cambiar este prefijo, puedes hacerlo aquí.
    | El formato de las claves de cache del Log Viewer es:
    | {prefijo}:{versión}:{resto-de-la-clave}
    |
    */

    'cache_key_prefix' => 'lv',

    /*
    |--------------------------------------------------------------------------
    | Tamaño de Chunk para Escaneo Perezoso
    |--------------------------------------------------------------------------
    |
    | El tamaño en MB de archivos a escanear antes de actualizar la barra
    | de progreso al buscar en todos los archivos. Optimiza el rendimiento
    | en sistemas con muchos logs grandes.
    |
    */

    'lazy_scan_chunk_size_in_mb' => 50,

    /*
    |--------------------------------------------------------------------------
    | Extraer Contexto Limpio
    |--------------------------------------------------------------------------
    |
    | Cuando está habilitado, remueve información de contexto extra
    | de las entradas de log para una visualización más limpia.
    | Mejora la legibilidad en logs con mucho contexto.
    |
    */

    'strip_extracted_context' => true,

    /*
    |--------------------------------------------------------------------------
    | Opciones de Resultados por Página
    |--------------------------------------------------------------------------
    |
    | Define las opciones disponibles para el número de resultados por página
    | en la interfaz de usuario. Los usuarios pueden seleccionar entre estas
    | opciones para personalizar su experiencia de visualización.
    |
    */

    'per_page_options' => [10, 25, 50, 100, 250, 500],

    /*
    |--------------------------------------------------------------------------
    | Configuraciones Predeterminadas del Log Viewer
    |--------------------------------------------------------------------------
    |
    | Estas configuraciones determinan el comportamiento predeterminado del
    | Log Viewer. Muchas de estas pueden persistirse para el usuario en el
    | localStorage del navegador si la opción 'use_local_storage' está en true.
    |
    */

    'defaults' => [

        /*
         * Uso de Almacenamiento Local del Navegador
         * 
         * Si está habilitado, las preferencias del usuario guardadas en
         * localStorage del navegador tendrán precedencia sobre los valores
         * predeterminados de abajo.
         */
        'use_local_storage' => true,

        /*
         * Método de Ordenamiento de Carpetas
         * 
         * Método para ordenar las carpetas de logs. Opciones disponibles:
         * - Alphabetical: Orden alfabético
         * - ModifiedTime: Por fecha de modificación (recomendado)
         */
        'folder_sorting_method' => FolderSortingMethod::ModifiedTime,

        /*
         * Orden de Carpetas
         * 
         * Orden para mostrar las carpetas. Opciones:
         * - Ascending: Ascendente (A-Z, más antiguo primero)
         * - Descending: Descendente (Z-A, más nuevo primero)
         */
        'folder_sorting_order' => SortingOrder::Descending,

        /*
         * Orden de Logs
         * 
         * Orden para mostrar los logs dentro de cada carpeta.
         * Descendente muestra los logs más recientes primero.
         */
        'log_sorting_order' => SortingOrder::Descending,

        /*
         * Resultados por Página
         * 
         * Número predeterminado de resultados por página.
         * Debe ser uno de los valores en 'per_page_options' arriba.
         */
        'per_page' => 25,

        /*
         * Tema de Color
         * 
         * Esquema de colores predeterminado para el Log Viewer.
         * Opciones disponibles:
         * - System: Se adapta al tema del sistema operativo
         * - Light: Tema claro
         * - Dark: Tema oscuro
         */
        'theme' => Theme::System,

        /*
         * Stack Traces Cortos por Defecto
         * 
         * Si habilitar la opción "Stack Traces Cortos" por defecto.
         * Mejora la legibilidad filtrando rutas de vendor.
         */
        'shorter_stack_traces' => false,

    ],

    /*
    |--------------------------------------------------------------------------
    | Prefijo de Carpeta Raíz
    |--------------------------------------------------------------------------
    |
    | El prefijo para archivos de log dentro de la carpeta 'storage/logs' de Laravel.
    | Log Viewer no muestra la ruta completa a estos archivos en la interfaz,
    | sino solo el nombre del archivo con este prefijo.
    |
    */

    'root_folder_prefix' => 'root',

];
