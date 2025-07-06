<?php

/**
 * Archivo de Traducciones de la API - Español
 * 
 * Este archivo contiene todas las traducciones en español para la API
 * del CMS ZapCMS. Incluye textos para la documentación de la API,
 * gestión de tokens, registros de actividad, mensajes de error y
 * todas las funcionalidades relacionadas con la API REST del sistema.
 * 
 * Funcionalidades cubiertas:
 * - Documentación completa de la API REST
 * - Gestión de tokens de autenticación
 * - Registros y logs de actividad de la API
 * - Mensajes de estado y códigos de respuesta
 * - Herramientas de exploración y testing
 * - Configuración de límites de tasa
 * - Manejo de errores y excepciones
 * - Métricas y analíticas de uso
 * - Configuración de seguridad
 * - Integración con SDKs y bibliotecas
 * 
 * Características técnicas:
 * - Estructura organizada por secciones funcionales
 * - Terminología técnica precisa en español
 * - Mensajes de error contextuales
 * - Documentación de endpoints y métodos
 * - Códigos de estado HTTP localizados
 * - Textos para interfaz de administración
 * - Etiquetas de formularios y campos
 * 
 * Secciones principales:
 * - Títulos y secciones generales de la API
 * - Acciones y botones de la interfaz
 * - Campos y etiquetas de formularios
 * - Mensajes de error y validación
 * - Estados y códigos de respuesta
 * - Configuración y administración
 * - Métricas y reportes de uso
 * - Documentación técnica
 * 
 * Terminología especializada:
 * - API: Interfaz de Programación de Aplicaciones
 * - Endpoint: Punto de acceso de la API
 * - Token: Token de autenticación
 * - Rate Limit: Límite de tasa de solicitudes
 * - SDK: Kit de Desarrollo de Software
 * - CRUD: Crear, Leer, Actualizar, Eliminar
 * - REST: Transferencia de Estado Representacional
 * 
 * Casos de uso:
 * - Documentación de API completamente en español
 * - Interfaz de administración de tokens localizada
 * - Mensajes de error comprensibles para desarrolladores
 * - Herramientas de debugging y monitoreo
 * - Configuración de seguridad y límites
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Títulos y Secciones Generales de la API
    |--------------------------------------------------------------------------
    */
    'api_documentation' => 'Documentación de la API',                          // Título documentación principal
    'api_explorer' => 'Explorador de API',                                     // Herramienta explorador
    'api_status' => 'Estado de la API',                                        // Panel estado API
    'logs_title' => 'Registros de Llamadas API',                              // Título logs
    'activity_log' => 'Registro de Actividad',                                // Log de actividad
    'request_history' => 'Historial de Solicitudes',                          // Historial requests
    'tokens_title' => 'Tokens de API',                                        // Título tokens
    'management' => 'Gestión de API',                                          // Gestión general
    'rate_limits' => 'Límites de Tasa',                                       // Límites de velocidad
    'rate_limit' => 'Límite de Tasa',                                          // Límite individual
    'rate_limit_remaining' => 'Límite Restante',                              // Límite restante
    'rate_limit_reset' => 'Reinicio del Límite',                              // Reset del límite
    'authentication' => 'Autenticación',                                       // Sección autenticación
    'authorization' => 'Autorización',                                         // Sección autorización
    'endpoints' => 'Endpoints',                                                // Puntos de acceso
    'endpoint' => 'Endpoint',                                                  // Punto de acceso individual
    'response_codes' => 'Códigos de Respuesta',                               // Códigos HTTP
    'error_handling' => 'Manejo de Errores',                                  // Gestión errores
    'versioning' => 'Control de Versiones',                                   // Versionado API
    'sdk' => 'SDK',                                                            // Kit desarrollo
    'libraries' => 'Bibliotecas',                                             // Librerías cliente
    'examples' => 'Ejemplos',                                                  // Ejemplos código
    'tutorials' => 'Tutoriales',                                              // Tutoriales uso
    'faq' => 'Preguntas Frecuentes',                                          // FAQ
    'support' => 'Soporte',                                                   // Soporte técnico
    'documentation' => 'Documentación',                                       // Documentación general
    'status' => 'Estado',                                                     // Estado general
    'uptime' => 'Tiempo de Actividad',                                        // Uptime
    'uptime_percentage' => 'Porcentaje de Tiempo Activo',                     // Porcentaje uptime
    'response_time' => 'Tiempo de Respuesta',                                 // Tiempo respuesta
    'response_time_avg' => 'Tiempo de Respuesta Promedio',                    // Tiempo promedio
    'health_check' => 'Verificación de Estado',                               // Health check
    'health_status' => 'Estado de Salud',                                     // Estado salud
    'maintenance' => 'Mantenimiento',                                         // Mantenimiento
    'maintenance_window' => 'Ventana de Mantenimiento',                       // Ventana mantenimiento
    'announcements' => 'Anuncios',                                            // Anuncios sistema
    'security' => 'Seguridad',                                                // Seguridad API
    'compliance' => 'Cumplimiento',                                           // Cumplimiento normativo
    'gdpr' => 'RGPD',                                                          // GDPR/RGPD
    'pricing' => 'Precios',                                                    // Precios API
    'dashboard' => 'Panel de Control',                                        // Dashboard
    'settings' => 'Configuración',                                            // Configuración
    'profile' => 'Perfil',                                                    // Perfil usuario
    'account' => 'Cuenta',                                                    // Cuenta usuario
    'billing' => 'Facturación',                                               // Facturación
    'subscription' => 'Suscripción',                                          // Suscripción
    'usage' => 'Uso',                                                         // Uso API
    'usage_metrics' => 'Métricas de Uso',                                     // Métricas uso
    'limits' => 'Límites',                                                    // Límites generales
    'quotas' => 'Cuotas',                                                     // Cuotas asignadas
    'performance' => 'Rendimiento',                                           // Rendimiento
    'performance_metrics' => 'Métricas de Rendimiento',                       // Métricas rendimiento
    'reliability' => 'Confiabilidad',                                         // Confiabilidad
    'availability' => 'Disponibilidad',                                       // Disponibilidad
    'monitoring' => 'Monitoreo',                                              // Monitoreo
    'analytics' => 'Análisis',                                                // Análisis datos
    'reporting' => 'Informes',                                                // Informes
    'api_management' => 'Gestión de API',                                     // Gestión API
    'api_gateway' => 'Puerta de enlace de API',                              // API Gateway
    'api_design' => 'Diseño de API',                                          // Diseño API
    'api_development' => 'Desarrollo de API',                                 // Desarrollo API
    'api_testing' => 'Pruebas de API',                                        // Testing API
    'api_security' => 'Seguridad de API',                                     // Seguridad API
    'api_governance' => 'Gobierno de API',                                    // Gobierno API
    'api_lifecycle' => 'Ciclo de vida de la API',                            // Ciclo vida API
    'api_versioning' => 'Control de versiones de API',                       // Versionado API
    'api_integration' => 'Integración de API',                               // Integración API
    'api_orchestration' => 'Orquestación de API',                            // Orquestación API
    'api_analytics' => 'Análisis de API',                                     // Análisis API
    
    // Campos y etiquetas mejorados para formularios y interfaces
    'method' => 'Método',                                                      // Método HTTP
    'http_method' => 'Método HTTP',                                            // Método HTTP específico
    'status_code' => 'Código de Estado',                                      // Código estado HTTP
    'response_code' => 'Código de Respuesta',                                 // Código respuesta
    'timestamp' => 'Marca de Tiempo',                                         // Timestamp
    'path' => 'Ruta',                                                         // Ruta URL
    'endpoint' => 'Endpoint',                                                 // Endpoint API
    'status' => 'Estado',                                                     // Estado general
    'user_id' => 'ID de Usuario',                                            // ID usuario
    'username' => 'Nombre de Usuario',                                        // Username
    'email' => 'Correo Electrónico',                                         // Email
    'ip' => 'Dirección IP',                                                   // Dirección IP
    'user_agent' => 'Agente de Usuario',                                      // User Agent
    'date_from' => 'Fecha desde',                                            // Fecha inicio
    'date_to' => 'Fecha hasta',                                              // Fecha fin
    'time_range' => 'Rango de Tiempo',                                        // Rango temporal
    'duration' => 'Duración',                                                 // Duración
    'request_size' => 'Tamaño de la Solicitud',                              // Tamaño request
    'response_size' => 'Tamaño de la Respuesta',                             // Tamaño response
    'headers' => 'Encabezados',                                               // Headers HTTP
    'query_parameters' => 'Parámetros de Consulta',                          // Query params
    'request_body' => 'Cuerpo de la Solicitud',                              // Request body
    'response_body' => 'Cuerpo de la Respuesta',                             // Response body
    'api_key' => 'Clave API',                                                // API key
    'api_secret' => 'Secreto API',                                           // API secret
    'client_id' => 'ID de Cliente',                                          // Client ID
    'client_secret' => 'Secreto del Cliente',                                // Client secret
    'scopes' => 'Ámbitos',                                                   // Scopes
    'expires_at' => 'Expira el',                                             // Fecha expiración
    'created_at' => 'Creado el',                                             // Fecha creación
    'updated_at' => 'Actualizado el',                                        // Fecha actualización
    
    /*
    |--------------------------------------------------------------------------
    | Acciones y Botones de la Interfaz
    |--------------------------------------------------------------------------
    */
    'actions' => 'Acciones',                                                  // Acciones generales
    'action' => 'Acción',                                                     // Acción individual
    'add' => 'Agregar',                                                       // Agregar elemento
    'edit' => 'Editar',                                                       // Editar elemento
    'update' => 'Actualizar',                                                 // Actualizar elemento
    'delete' => 'Eliminar',                                                   // Eliminar elemento
    'remove' => 'Quitar',                                                     // Quitar elemento
    'view' => 'Ver',                                                          // Ver elemento
    'show' => 'Mostrar',                                                      // Mostrar elemento
    'hide' => 'Ocultar',                                                      // Ocultar elemento
    'browse' => 'Examinar',                                                   // Examinar
    'upload' => 'Subir',                                                      // Subir archivo
    'download' => 'Descargar',                                                // Descargar archivo
    'preview' => 'Vista Previa',                                              // Vista previa
    'print' => 'Imprimir',                                                    // Imprimir
    'save' => 'Guardar',                                                      // Guardar
    'save_changes' => 'Guardar Cambios',                                      // Guardar cambios
    'cancel' => 'Cancelar',                                                   // Cancelar
    'discard' => 'Descartar',                                                 // Descartar
    'confirm' => 'Confirmar',                                                 // Confirmar
    'continue' => 'Continuar',                                                // Continuar
    'back' => 'Atrás',                                                        // Atrás
    'next' => 'Siguiente',                                                    // Siguiente
    'previous' => 'Anterior',                                                 // Anterior
    'first' => 'Primero',                                                     // Primero
    'last' => 'Último',                                                       // Último
    'more' => 'Más',                                                          // Más
    'less' => 'Menos',                                                        // Menos
    'expand' => 'Expandir',                                                   // Expandir
    'collapse' => 'Contraer',                                                 // Contraer
    'enable' => 'Habilitar',                                                  // Habilitar
    'disable' => 'Deshabilitar',                                              // Deshabilitar
    'activate' => 'Activar',                                                  // Activar
    'deactivate' => 'Desactivar',                                             // Desactivar
    'approve' => 'Aprobar',                                                   // Aprobar
    'reject' => 'Rechazar',                                                   // Rechazar
    'publish' => 'Publicar',                                                  // Publicar
    'unpublish' => 'Despublicar',                                             // Despublicar
    'archive' => 'Archivar',                                                  // Archivar
    'unarchive' => 'Desarchivar',                                             // Desarchivar
    'restore' => 'Restaurar',                                                 // Restaurar
    'force_delete' => 'Eliminar Permanentemente',                             // Eliminar permanente
    'refresh' => 'Actualizar',                                                // Actualizar/Refresh
    'reload' => 'Recargar',                                                   // Recargar
    'reset' => 'Restablecer',                                                 // Restablecer
    'search' => 'Buscar',                                                     // Buscar
    'filter' => 'Filtrar',                                                    // Filtrar
    'sort' => 'Ordenar',                                                      // Ordenar
    'clear' => 'Limpiar',                                                     // Limpiar
    'select' => 'Seleccionar',                                                // Seleccionar
    'deselect' => 'Deseleccionar',                                            // Deseleccionar
    'select_all' => 'Seleccionar Todo',                                       // Seleccionar todo
    'deselect_all' => 'Deseleccionar Todo',                                   // Deseleccionar todo
    'select_none' => 'No Seleccionar Nada',                                   // No seleccionar
    'selected' => 'Seleccionado',                                             // Seleccionado
    'unselected' => 'No Seleccionado',                                        // No seleccionado
    'choose' => 'Elegir',                                                     // Elegir
    'choose_file' => 'Elegir Archivo',                                        // Elegir archivo
    'export' => 'Exportar',                                                   // Exportar
    'import' => 'Importar',                                                   // Importar
    'sync' => 'Sincronizar',                                                  // Sincronizar
    'generate' => 'Generar',                                                  // Generar
    'generate_report' => 'Generar Informe',                                   // Generar informe
    'send' => 'Enviar',                                                       // Enviar
    'submit' => 'Enviar',                                                     // Submit
    'close' => 'Cerrar',                                                      // Cerrar
    'exit' => 'Salir',                                                        // Salir
    'done' => 'Hecho',                                                        // Hecho
    'finish' => 'Finalizar',                                                  // Finalizar
    'complete' => 'Completar',                                                // Completar
    'abort' => 'Abortar',                                                     // Abortar
    'proceed' => 'Proceder',                                                  // Proceder
    'skip' => 'Omitir',                                                       // Omitir
    'back_to_top' => 'Volver Arriba',                                         // Volver arriba
    'back_to_home' => 'Volver al Inicio',                                     // Volver inicio
    'back_to_dashboard' => 'Volver al Panel',                                 // Volver dashboard
    'back_to_list' => 'Volver a la Lista',                                    // Volver lista
    'no_records' => 'No hay registros que coincidan con los filtros aplicados.', // Sin registros
    'all' => 'Todos',                                                         // Todos
    'loading' => 'Cargando...',                                               // Cargando
    'saving' => 'Guardando...',                                               // Guardando
    
    // Mensajes de API específicos para errores y estados
    'error_fetching_logs' => 'Ha ocurrido un error al obtener los logs de API. Por favor, inténtelo de nuevo.', // Error logs
    'cannot_create_tokens_api_disabled' => 'No se pueden crear tokens mientras la API está desactivada. Active la API primero.',
    'error_creating_token' => 'Ha ocurrido un error al crear el token API. Por favor, inténtelo de nuevo.',
    'token_created' => 'Token API creado correctamente',
    'token_creation_failed' => 'Error al crear el token API',
    'token_updated' => 'Token API actualizado correctamente',
    'token_update_failed' => 'Error al actualizar el token API',
    'token_deleted' => 'Token API eliminado correctamente',
    'token_delete_failed' => 'Error al eliminar el token API',
    'token_revoked' => 'Token API revocado correctamente',
    'token_revoke_failed' => 'Error al revocar el token API',
    'token_info' => 'Este token solo se mostrará una vez. Guárdalo en un lugar seguro.',
    'create_token' => 'Crear nuevo token',
    'edit_token' => 'Editar token',
    'delete_token' => 'Eliminar token',
    'revoke_token' => 'Revocar token',
    'regenerate_token' => 'Regenerar token',
    'copy_token' => 'Copiar token',
    'token_copied' => 'Token copiado al portapapeles',
    'token_not_copied' => 'No se pudo copiar el token',
    'token_name' => 'Nombre del token',
    'token_description' => 'Descripción del token',
    'token_value' => 'Valor del token',
    'token_expiration' => 'Expiración del token',
    'token_never_expires' => 'Nunca expira',
    'token_expires_in' => 'Expira en',
    'token_created_at' => 'Creado el',
    'token_updated_at' => 'Actualizado el',
    'token_last_used' => 'Último uso',
    'never_used' => 'Nunca usado',
    'permissions' => 'Permisos',
    'read' => 'Lectura',
    'write' => 'Escritura',
    'delete' => 'Eliminación',
    'admin' => 'Administración',
    'api_enabled' => 'API habilitada',
    'api_disabled' => 'API deshabilitada',
    'enable_api' => 'Habilitar API',
    'disable_api' => 'Deshabilitar API',
    'api_status_updated' => 'Estado de la API actualizado correctamente',
    'settings_updated' => 'Configuración de la API actualizada correctamente',
    'api_status_update_failed' => 'Error al actualizar el estado de la API',
    
    // Mensajes de validación
    'validation_required' => 'El campo :attribute es obligatorio.',
    'validation_string' => 'El campo :attribute debe ser una cadena de texto.',
    'validation_max' => 'El campo :attribute no debe ser mayor que :max caracteres.',
    'validation_min' => 'El campo :attribute debe tener al menos :min caracteres.',
    'validation_email' => 'El campo :attribute debe ser una dirección de correo electrónico válida.',
    'validation_url' => 'El campo :attribute debe ser una URL válida.',
    'validation_ip' => 'El campo :attribute debe ser una dirección IP válida.',
    'validation_json' => 'El campo :attribute debe ser una cadena JSON válida.',
    'validation_date' => 'El campo :attribute debe ser una fecha válida.',
    'validation_date_format' => 'El campo :attribute debe tener el formato :format.',
    'validation_before' => 'El campo :attribute debe ser una fecha anterior a :date.',
    'validation_after' => 'El campo :attribute debe ser una fecha posterior a :date.',
    'validation_alpha' => 'El campo :attribute solo puede contener letras.',
    'validation_alpha_dash' => 'El campo :attribute solo puede contener letras, números, guiones y guiones bajos.',
    'validation_alpha_num' => 'El campo :attribute solo puede contener letras y números.',
    'validation_array' => 'El campo :attribute debe ser un arreglo.',
    'validation_boolean' => 'El campo :attribute debe ser verdadero o falso.',
    'validation_confirmed' => 'La confirmación de :attribute no coincide.',
    'validation_different' => 'Los campos :attribute y :other deben ser diferentes.',
    'validation_digits' => 'El campo :attribute debe tener :digits dígitos.',
    'validation_digits_between' => 'El campo :attribute debe tener entre :min y :max dígitos.',
    'validation_filled' => 'El campo :attribute es obligatorio.',
    'validation_exists' => 'El :attribute seleccionado no es válido.',
    'validation_in' => 'El :attribute seleccionado no es válido.',
    'validation_integer' => 'El campo :attribute debe ser un número entero.',
    'validation_numeric' => 'El campo :attribute debe ser un número.',
    'validation_regex' => 'El formato del campo :attribute no es válido.',
    'validation_required_if' => 'El campo :attribute es obligatorio cuando :other es :value.',
    'validation_required_unless' => 'El campo :attribute es obligatorio a menos que :other esté en :values.',
    'validation_required_with' => 'El campo :attribute es obligatorio cuando :values está presente.',
    'validation_required_with_all' => 'El campo :attribute es obligatorio cuando :values están presentes.',
    'validation_required_without' => 'El campo :attribute es obligatorio cuando :values no está presente.',
    'validation_required_without_all' => 'El campo :attribute es obligatorio cuando ninguno de :values están presentes.',
    'validation_same' => 'Los campos :attribute y :other deben coincidir.',
    'validation_size' => 'El campo :attribute debe ser de :size.',
    'validation_timezone' => 'El campo :attribute debe ser una zona horaria válida.',
    'validation_unique' => 'El valor del campo :attribute ya ha sido tomado.',
    'validation_uuid' => 'El campo :attribute debe ser un UUID válido.',
    
    // Mensajes de autenticación
    'auth_failed' => 'Estas credenciales no coinciden con nuestros registros.',
    'auth_throttle' => 'Demasiados intentos de inicio de sesión. Por favor, inténtelo de nuevo en :seconds segundos.',
    'auth_password' => 'La contraseña proporcionada es incorrecta.',
    'auth_password_reset' => 'Tu contraseña ha sido restablecida.',
    'auth_password_reset_sent' => 'Hemos enviado por correo electrónico el enlace para restablecer tu contraseña.',
    'auth_password_reset_token_invalid' => 'Este token de restablecimiento de contraseña no es válido.',
    'auth_user_not_found' => 'No podemos encontrar un usuario con esa dirección de correo electrónico.',
    'auth_verification_link_sent' => 'Se ha enviado un nuevo enlace de verificación a su dirección de correo electrónico.',
    'auth_verify_email' => 'Verifica tu dirección de correo electrónico',
    'auth_verify_email_sent' => 'Se ha enviado un nuevo enlace de verificación a su dirección de correo electrónico.',
    'auth_verify_email_check' => 'Antes de continuar, por favor revise su correo electrónico para verificar su dirección.',
    'auth_verify_email_not_received' => 'Si no ha recibido el correo electrónico',
    'auth_verify_email_another_request' => 'Haga clic aquí para solicitar otro',
    'auth_verify_email_resent' => 'Se ha enviado un nuevo enlace de verificación a su dirección de correo electrónico.',
    'auth_verify_email_verified' => 'Su dirección de correo electrónico ha sido verificada correctamente.',
    'auth_verify_email_already_verified' => 'Su dirección de correo electrónico ya ha sido verificada.',
    'auth_verify_email_invalid' => 'El enlace de verificación no es válido o ha expirado.',
    'auth_verify_email_expired' => 'El enlace de verificación ha expirado. Por favor, solicite un nuevo enlace.',
    'auth_verify_email_success' => '¡Gracias por verificar su dirección de correo electrónico!',
    'auth_verify_email_thanks' => 'Gracias por registrarte. Por favor, verifica tu dirección de correo electrónico haciendo clic en el enlace que te hemos enviado.',
    'auth_verify_email_click_button' => 'Por favor, haga clic en el botón de abajo para verificar su dirección de correo electrónico.',
    'auth_verify_email_action' => 'Verificar dirección de correo electrónico',
    'auth_verify_email_no_action_required' => 'Si no creó una cuenta, no es necesario realizar ninguna otra acción.',
    'auth_verify_email_trouble' => 'Si tiene problemas para hacer clic en el botón "Verificar dirección de correo electrónico", copie y pegue la siguiente URL en su navegador web:',
    'auth_verify_email_regards' => 'Saludos',
    'auth_verify_email_team' => 'El equipo de :app_name',
    'auth_verify_email_footer' => '© :year :app_name. Todos los derechos reservados.',
    
    /*
    |--------------------------------------------------------------------------
    | API Tokens Management
    |--------------------------------------------------------------------------
    */
    // API Settings
    'settings' => [
        'general_configuration' => 'Configuración General de la API',
        'enable_globally' => 'Habilitar API Globalmente',
        'enable_globally_description' => 'Activa o desactiva el acceso a todos los endpoints de la API REST.',
        'status' => 'Estado',
        'enabled' => 'ACTIVADA',
        'disabled' => 'DESACTIVADA',
        'activate' => 'Activar',
        'deactivate' => 'Desactivar',
        'save_changes' => 'Guardar Cambios',
    ],
    
    'tokens' => [
        'management' => 'Gestión de Tokens API',
        'manage_tokens' => 'Gestionar Tokens de API',
        'manage_tokens_description' => 'Crea y administra tokens de acceso para la API REST',
        'view_documentation' => 'Ver Documentación API',
        'how_to_use' => 'Cómo utilizar los tokens',
        'include_token' => 'Incluye el token en tus peticiones HTTP usando el siguiente encabezado:',
        'authorization_header' => 'Authorization: Bearer :token',
        'curl_example' => 'Ejemplo de petición con cURL:',
        'created_successfully' => '¡Token Creado Correctamente!',
        'save_token_warning' => 'Guarda este token en un lugar seguro. No podrás volver a verlo.',
        'create_new' => 'Crear Nuevo Token',
        'token_name' => 'Nombre del Token',
        'create_button' => 'Crear Token',
        'revoke' => 'Revocar',
        'revoke_confirmation' => '¿Estás seguro de que deseas revocar este token? Esta acción no se puede deshacer.',
        'revoke_tooltip' => 'Revocar este token',
        'no_tokens_title' => 'No hay tokens de API',
        'no_tokens_description' => 'No se han generado tokens de API para tu usuario todavía.',
        'columns' => [
            'name' => 'Nombre',
            'abilities' => 'Habilidades',
            'created' => 'Creado',
            'last_used' => 'Último Uso',
            'actions' => 'Acciones',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | API Logs
    |--------------------------------------------------------------------------
    */
    'logs' => [
        'title' => 'Registros de la API',
        'description' => 'Registros detallados de las peticiones a la API',
        'filter' => 'Filtro',
        'clear_filters' => 'Limpiar filtros',
        'apply_filters' => 'Aplicar filtros',
        'columns' => [
            'id' => 'ID',
            'method' => 'Método',
            'endpoint' => 'Endpoint',
            'status_code' => 'Código de estado',
            'ip_address' => 'Dirección IP',
            'user_agent' => 'Agente de usuario',
            'requested_at' => 'Solicitado el',
            'duration' => 'Duración (ms)',
            'actions' => 'Acciones',
        ],
        'filters' => [
            'date_range' => 'Rango de fechas',
            'methods' => 'Métodos',
            'status_codes' => 'Códigos de estado',
            'users' => 'Usuarios',
        ],
        'no_logs_found' => 'No se encontraron registros que coincidan con los filtros seleccionados.',
        'show_details' => 'Mostrar detalles',
        'hide_details' => 'Ocultar detalles',
        'request_details' => 'Detalles de la solicitud',
        'response_details' => 'Detalles de la respuesta',
        'request_headers' => 'Cabeceras de la solicitud',
        'response_headers' => 'Cabeceras de la respuesta',
        'request_body' => 'Cuerpo de la solicitud',
        'response_body' => 'Cuerpo de la respuesta',
        'no_request_body' => 'No hay cuerpo en la solicitud',
        'no_response_body' => 'No hay cuerpo en la respuesta',
        'view_raw' => 'Ver en formato crudo',
        'view_parsed' => 'Ver en formato analizado',
        'copy_to_clipboard' => 'Copiar al portapapeles',
        'copied' => '¡Copiado!',
        'filter_placeholder' => 'Filtrar registros...',
        'select_method' => 'Seleccionar método',
        'select_status' => 'Seleccionar código de estado',
        'select_user' => 'Seleccionar usuario',
        'all_methods' => 'Todos los métodos',
        'all_statuses' => 'Todos los estados',
        'all_users' => 'Todos los usuarios',
        'today' => 'Hoy',
        'yesterday' => 'Ayer',
        'last_7_days' => 'Últimos 7 días',
        'last_30_days' => 'Últimos 30 días',
        'this_month' => 'Este mes',
        'last_month' => 'Mes pasado',
        'custom_range' => 'Rango personalizado',
        'start_date' => 'Fecha de inicio',
        'end_date' => 'Fecha de fin',
        'loading' => 'Cargando...',
        'error_loading_logs' => 'Error al cargar los registros. Por favor, inténtalo de nuevo.',
        'no_logs_available' => 'No hay registros disponibles',
    ]
];
