<?php

/**
 * Archivo de Traducciones de Navegación - Español
 * 
 * Este archivo contiene todas las traducciones en español para los
 * elementos de navegación del CMS ZapCMS. Incluye textos para menús,
 * barras de navegación, elementos desplegables y todas las opciones
 * de navegación del panel de administración y sitio web.
 * 
 * Funcionalidades cubiertas:
 * - Navegación principal del panel de administración
 * - Menús desplegables organizados por secciones
 * - Elementos de navegación de contenido (posts, páginas, comentarios)
 * - Navegación de API y herramientas técnicas
 * - Sección de administración y configuración
 * - Perfil de usuario y configuraciones personales
 * - Etiquetas comunes y acciones frecuentes
 * - Estados y elementos de interfaz
 * 
 * Características técnicas:
 * - Estructura jerárquica para menús multinivel
 * - Textos concisos y descriptivos para navegación
 * - Agrupación lógica por funcionalidades
 * - Elementos comunes reutilizables
 * - Soporte para diferentes contextos de navegación
 * - Etiquetas de estado y acciones
 * 
 * Secciones principales:
 * - Elementos principales: Dashboard, contenido, API, administración
 * - Contenido: Páginas, posts, comentarios, categorías, etiquetas
 * - API: Configuración, tokens, logs, documentación, seguridad
 * - Administración: Usuarios, traducciones, configuración, SEO
 * - Perfil: Configuración personal, seguridad, notificaciones
 * - Etiquetas comunes: Acciones, estados, navegación básica
 * 
 * Casos de uso:
 * - Navegación intuitiva del panel de administración
 * - Menús contextuales y desplegables
 * - Breadcrumbs y rutas de navegación
 * - Botones y enlaces de acción
 * - Estados y feedback visual
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Elementos principales de navegación del panel
    'dashboard' => 'Panel de control',                                          // Página principal del admin
    'panel' => 'Panel',                                                         // Referencia corta al panel
    'content' => 'Contenido',                                                   // Sección gestión de contenido
    'api' => 'API',                                                             // Sección API y desarrollo (nombre propio/sigla)
    'api_management' => 'Gestión de API',                                       // Gestión completa de API
    'administration' => 'Administración',                                       // Sección administración sistema
    
    // Elementos desplegables de la sección Contenido
    'pages' => 'Páginas',                                                       // Gestión páginas estáticas
    'posts' => 'Entradas',                                                      // Gestión posts del blog
    'comments' => 'Comentarios',                                                // Moderación comentarios
    'categories' => 'Categorías',                                               // Gestión categorías contenido
    'tags' => 'Etiquetas',                                                      // Gestión etiquetas clasificación
    
    // Elementos desplegables de la sección API
    'api_settings' => 'Ajustes de API',                                         // Configuración general API
    'api_tokens' => 'Tokens de API',                                            // Gestión tokens autenticación
    'api_logs' => 'Registros de API',                                           // Logs actividad API
    'system_logs' => 'Logs del sistema',                                        // Logs generales del sistema
    'api_documentation' => 'Documentación de API',                              // Documentación técnica
    'api_status' => 'Estado de la API',                                         // Monitor estado API
    'api_configuration' => 'Configuración de API',                              // Configuración avanzada
    'api_gateway' => 'Puerta de enlace de API',                                 // Gateway y proxy
    'api_endpoints' => 'Endpoints de API',                                      // Gestión endpoints
    'api_versioning' => 'Control de versiones',                                 // Versionado API
    'api_security' => 'Seguridad de API',                                       // Configuración seguridad
    'api_analytics' => 'Análisis de API',                                       // Métricas y análisis
    'api_testing' => 'Pruebas de API',                                          // Herramientas testing
    'api_integration' => 'Integración de API',                                  // Integraciones externas
    'api_governance' => 'Gobierno de API',                                      // Políticas y gobierno
    
    // Elementos desplegables de la sección Administración
    'users' => 'Usuarios',                                                      // Gestión usuarios sistema
    'translations' => 'Traducciones',                                           // Sistema multiidioma
    'settings' => 'Configuración',                                              // Configuración general
    'roles' => 'Roles',                                                         // Gestión roles usuario
    'permissions' => 'Permisos',                                                // Gestión permisos acceso
    'logs' => 'Registros',                                                      // Logs sistema general
    'backups' => 'Copias de seguridad',                                         // Sistema backup
    'system' => 'Sistema',                                                      // Configuración sistema
    'monitoring' => 'Monitoreo',                                                // Monitoreo rendimiento
    'maintenance' => 'Mantenimiento',                                           // Herramientas mantenimiento
    'seo' => 'SEO',                                                             // Panel control SEO (sigla)
    'metrics' => 'Métricas de visitas',                                         // Analíticas visitas
    
    // Perfil de usuario y configuraciones personales
    'profile' => 'Perfil',                                                      // Perfil usuario actual
    'profile_settings' => 'Ajustes de perfil',                                  // Configuración perfil
    'account_settings' => 'Configuración de cuenta',                            // Configuración cuenta
    'security' => 'Seguridad',                                                  // Configuración seguridad
    'notifications' => 'Notificaciones',                                        // Gestión notificaciones
    'billing' => 'Facturación',                                                 // Información facturación
    'logout' => 'Cerrar sesión',                                                // Acción cerrar sesión
    
    // Etiquetas comunes y acciones frecuentes
    'back_to_site' => 'Volver al sitio',                                        // Enlace volver sitio público
    'search' => 'Buscar',                                                       // Función búsqueda
    'view_all' => 'Ver todo',                                                   // Mostrar todos elementos
    'more' => 'Más',                                                            // Mostrar más opciones
    'less' => 'Menos',                                                          // Mostrar menos opciones
    'loading' => 'Cargando...',                                                 // Estado carga
    'save' => 'Guardar',                                                        // Acción guardar
    'cancel' => 'Cancelar',                                                     // Acción cancelar
    'delete' => 'Eliminar',                                                     // Acción eliminar
    'edit' => 'Editar',                                                         // Acción editar
    'view' => 'Ver',                                                            // Acción ver
    'create' => 'Crear',                                                        // Acción crear
    'new' => 'Nuevo',                                                           // Crear nuevo elemento
    'actions' => 'Acciones',                                                    // Columna acciones
    'status' => 'Estado',                                                       // Estado elemento
    'type' => 'Tipo',                                                           // Tipo elemento
    'date' => 'Fecha',                                                          // Campo fecha
    'time' => 'Hora',                                                           // Campo hora
    'filter' => 'Filtrar',                                                      // Acción filtrar
    'clear_filters' => 'Limpiar filtros',                                       // Limpiar filtros aplicados
    'apply' => 'Aplicar',                                                       // Aplicar cambios
    'reset' => 'Restablecer',                                                   // Restablecer valores
    'close' => 'Cerrar',                                                        // Cerrar modal/ventana
    'back' => 'Atrás',                                                          // Navegación atrás
    'next' => 'Siguiente',                                                      // Navegación siguiente
    'previous' => 'Anterior',                                                   // Navegación anterior
    'first' => 'Primero',                                                       // Ir al primero
    'last' => 'Último',                                                         // Ir al último
    'show' => 'Mostrar',                                                        // Mostrar elemento
    'hide' => 'Ocultar',                                                        // Ocultar elemento
    'expand' => 'Expandir',                                                     // Expandir sección
    'collapse' => 'Contraer',                                                   // Contraer sección
    'enable' => 'Habilitar',                                                    // Habilitar función
    'disable' => 'Deshabilitar',                                                // Deshabilitar función
    'active' => 'Activo',                                                       // Estado activo
    'inactive' => 'Inactivo',                                                   // Estado inactivo
    'yes' => 'Sí',                                                              // Confirmación positiva
    'no' => 'No',                                                               // Confirmación negativa
    'on' => 'Encendido',                                                        // Estado encendido
    'off' => 'Apagado',                                                         // Estado apagado
    'success' => 'Éxito',                                                       // Mensaje éxito
    'error' => 'Error',                                                         // Mensaje error
    'warning' => 'Advertencia',                                                 // Mensaje advertencia
    'info' => 'Información',                                                    // Mensaje información
    'help' => 'Ayuda',                                                          // Enlace ayuda
    'support' => 'Soporte',                                                     // Enlace soporte
    'documentation' => 'Documentación',                                         // Enlace documentación
    'version' => 'Versión',                                                     // Información versión
    'copyright' => 'Derechos de autor',                                         // Información copyright
    'all_rights_reserved' => 'Todos los derechos reservados',                  // Texto derechos reservados
];
