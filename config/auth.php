<?php

/**
 * Configuración de Autenticación - CMS-TFG
 * 
 * Este archivo configura el sistema de autenticación del CMS, incluyendo
 * guards, providers, configuraciones de restablecimiento de contraseñas
 * y timeouts de confirmación. Define cómo los usuarios se autentican
 * y autorizan en el sistema.
 * 
 * Componentes de autenticación:
 * - Guards: Definen cómo se autentican los usuarios para cada request
 * - Providers: Definen cómo se recuperan los usuarios del almacenamiento
 * - Passwords: Configuración para restablecimiento de contraseñas
 * - Timeouts: Configuración de expiración de confirmaciones
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Soporte para múltiples guards simultáneos
 * - Providers flexibles (Eloquent/Database)
 * - Tokens seguros para restablecimiento de contraseñas
 * - Rate limiting para prevenir ataques de fuerza bruta
 * - Timeouts configurables para operaciones sensibles
 * 
 * Variables de entorno utilizadas:
 * - AUTH_GUARD: Guard por defecto (web)
 * - AUTH_PASSWORD_BROKER: Broker de contraseñas por defecto
 * - AUTH_MODEL: Modelo de usuario personalizado
 * - AUTH_PASSWORD_RESET_TOKEN_TABLE: Tabla de tokens de reset
 * - AUTH_PASSWORD_TIMEOUT: Timeout de confirmación de contraseña
 * 
 * Casos de uso en el CMS:
 * - Login y logout de usuarios y administradores
 * - Registro de nuevos usuarios
 * - Restablecimiento de contraseñas olvidadas
 * - Verificación de email de usuarios
 * - Autenticación de API con tokens
 * - Confirmación de contraseña para operaciones sensibles
 * - Gestión de sesiones de usuario
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Valores Predeterminados de Autenticación
    |--------------------------------------------------------------------------
    |
    | Esta opción define el "guard" de autenticación predeterminado y el
    | "broker" de restablecimiento de contraseña para tu aplicación. Puedes cambiar
    | estos valores según sea necesario, pero son un punto de partida perfecto para la mayoría de aplicaciones.
    | 
    | El guard 'web' utiliza sesiones para mantener el estado de autenticación,
    | ideal para aplicaciones web tradicionales del CMS.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards de Autenticación
    |--------------------------------------------------------------------------
    |
    | A continuación, puedes definir cada guard de autenticación para tu aplicación.
    | Por supuesto, se ha definido una excelente configuración predeterminada
    | que utiliza el almacenamiento de sesión junto con el proveedor de usuario Eloquent.
    |
    | Todos los guards de autenticación tienen un proveedor de usuarios, que define cómo
    | se recuperan realmente los usuarios de tu base de datos u otro sistema de almacenamiento
    | utilizado por la aplicación. Típicamente, se utiliza Eloquent.
    | 
    | El guard 'web' es el principal para el CMS, manejando autenticación
    | basada en sesiones para usuarios y administradores.
    |
    | Soportados: "session"
    |
    */

    'guards' => [
        /*
         * Guard Web
         * 
         * Guard principal para autenticación web del CMS.
         * Utiliza sesiones para mantener el estado de autenticación
         * entre requests. Ideal para interfaces web tradicionales.
         */
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de Usuarios
    |--------------------------------------------------------------------------
    |
    | Todos los guards de autenticación tienen un proveedor de usuarios, que define cómo
    | se recuperan realmente los usuarios de tu base de datos u otro sistema de almacenamiento
    | utilizado por la aplicación. Típicamente, se utiliza Eloquent.
    |
    | Si tienes múltiples tablas o modelos de usuario, puedes configurar múltiples
    | proveedores para representar el modelo / tabla. Estos proveedores pueden entonces
    | ser asignados a cualquier guard de autenticación adicional que hayas definido.
    | 
    | El provider 'users' utiliza el modelo User de Eloquent para recuperar
    | usuarios del CMS con todas sus relaciones y métodos personalizados.
    |
    | Soportados: "database", "eloquent"
    |
    */

    'providers' => [
        /*
         * Provider de Usuarios
         * 
         * Provider principal que utiliza el modelo User de Eloquent.
         * Proporciona acceso completo a métodos del modelo, relaciones
         * y funcionalidades avanzadas del CMS como roles y permisos.
         */
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        /*
         * Provider de Base de Datos (Alternativo)
         * 
         * Provider alternativo que accede directamente a la tabla de usuarios.
         * Más simple pero sin acceso a métodos del modelo. Útil para
         * casos específicos donde se necesita máximo rendimiento.
         */
        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Restablecimiento de Contraseñas
    |--------------------------------------------------------------------------
    |
    | Estas opciones de configuración especifican el comportamiento de la funcionalidad
    | de restablecimiento de contraseña de Laravel, incluyendo la tabla utilizada para
    | el almacenamiento de tokens y el proveedor de usuarios que se invoca para recuperar usuarios.
    |
    | El tiempo de caducidad es el número de minutos que cada token de restablecimiento
    | será considerado válido. Esta característica de seguridad mantiene los tokens con
    | una vida corta para que tengan menos tiempo de ser adivinados. Puedes cambiarlo según sea necesario.
    |
    | La configuración de limitación es el número de segundos que un usuario debe esperar antes
    | de generar más tokens de restablecimiento de contraseña. Esto evita que el usuario
    | genere rápidamente una gran cantidad de tokens de restablecimiento de contraseña.
    | 
    | Para el CMS se configuran timeouts seguros y rate limiting para prevenir abusos.
    |
    */

    'passwords' => [
        /*
         * Configuración de Restablecimiento para Usuarios
         * 
         * Configuración principal para el restablecimiento de contraseñas
         * de usuarios del CMS. Incluye expiración de tokens y rate limiting
         * para prevenir ataques de fuerza bruta.
         */
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60, // Tokens expiran en 60 minutos
            'throttle' => 60, // Rate limit: 1 intento por minuto
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tiempo de Espera para Confirmación de Contraseña
    |--------------------------------------------------------------------------
    |
    | Aquí puedes definir la cantidad de segundos antes de que expire una ventana
    | de confirmación de contraseña y se solicite a los usuarios que vuelvan a
    | introducir su contraseña a través de la pantalla de confirmación. Por defecto,
    | el tiempo de espera dura tres horas.
    | 
    | Para el CMS se establece un timeout de 3 horas (10800 segundos) que
    | balancea seguridad y usabilidad para operaciones administrativas.
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
