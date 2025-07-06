<?php

/**
 * Archivo de Traducciones del Panel de Administración - Español
 * 
 * Este archivo contiene todas las traducciones en español para el panel
 * de administración del CMS ZapCMS. Incluye textos para la gestión de
 * contenido, usuarios, configuraciones y todas las funcionalidades
 * administrativas del sistema.
 * 
 * Funcionalidades cubiertas:
 * - Gestión de posts y artículos del blog
 * - Administración de categorías y etiquetas
 * - Gestión de páginas estáticas del sitio
 * - Administración de usuarios y roles
 * - Panel de control SEO y optimización
 * - Métricas y analíticas de visitas
 * - Gestión de comentarios y moderación
 * - Configuración de API y tokens
 * - Sistema de traducciones multiidioma
 * - Configuración general del sistema
 * 
 * Características técnicas:
 * - Estructura anidada para organización lógica
 * - Claves descriptivas para fácil mantenimiento
 * - Textos contextuales para mejor UX
 * - Mensajes de confirmación y validación
 * - Etiquetas de formularios y botones
 * - Títulos de secciones y páginas
 * - Mensajes de estado y notificaciones
 * 
 * Secciones principales:
 * - common: Elementos comunes (botones, acciones básicas)
 * - posts: Gestión de artículos y contenido del blog
 * - categories: Administración de categorías de contenido
 * - tags: Gestión de etiquetas para clasificación
 * - pages: Administración de páginas estáticas
 * - users: Gestión de usuarios y permisos
 * - seo: Panel de control SEO y optimización
 * - metrics: Métricas y analíticas de visitas
 * - comments: Sistema de comentarios y moderación
 * - api: Gestión de API y documentación
 * - translations: Sistema de traducciones
 * - settings: Configuración general del sistema
 * 
 * Convenciones de nomenclatura:
 * - Claves en snake_case para consistencia
 * - Agrupación lógica por funcionalidad
 * - Sufijos descriptivos (_title, _help, _placeholder)
 * - Prefijos para acciones (confirm_, new_, edit_)
 * 
 * Casos de uso:
 * - Interfaz de administración completamente en español
 * - Mensajes de usuario contextuales y claros
 * - Formularios y validaciones localizadas
 * - Documentación de API en español
 * - Configuración multiidioma del sistema
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Elementos comunes utilizados en todo el panel de administración
    'common' => [
        'save' => 'Guardar',                                                    // Botón guardar genérico
        'cancel' => 'Cancelar',                                                 // Botón cancelar genérico
        'edit' => 'Editar',                                                     // Acción editar genérica
        'delete' => 'Eliminar',                                                 // Acción eliminar genérica
        'create' => 'Crear',                                                    // Acción crear genérica
        'update' => 'Actualizar',                                               // Acción actualizar genérica
        'view' => 'Ver',                                                        // Acción ver genérica
        'back' => 'Volver'                                                      // Navegación volver genérica
    ],
    
    // Gestión de posts y artículos del blog
    'posts' => [
        'index' => [
            'title' => 'Artículos',                                            // Título de la página de listado
            'new_post' => 'Añadir artículo',                                   // Botón crear nuevo artículo
            'search' => 'Buscar',                                              // Placeholder de búsqueda
            'status' => 'Estado',                                              // Filtro por estado
            'all' => 'Todos',                                                  // Opción mostrar todos
            'published' => 'Publicado',                                        // Estado publicado
            'draft' => 'Borrador',                                             // Estado borrador
            'filter' => 'Filtrar',                                             // Botón aplicar filtros
            'reset' => 'Limpiar',                                              // Botón limpiar filtros
            'view' => 'Ver',                                                   // Acción ver artículo
            'edit' => 'Editar',                                                // Acción editar artículo
            'delete' => 'Eliminar',                                            // Acción eliminar artículo
            'confirm_delete' => '¿Estás seguro que deseas eliminar esta entrada?', // Confirmación de eliminación
            'date_format' => 'd/m/Y',                                          // Formato de fecha español
            'columns' => [
                'title' => 'Título',                                          // Columna título
                'author' => 'Autor',                                          // Columna autor
                'category' => 'Categoría',                                    // Columna categoría
                'status' => 'Estado',                                         // Columna estado
                'date' => 'Fecha',                                            // Columna fecha
                'actions' => 'Acciones',                                      // Columna acciones
            ],
            'not_published' => 'No publicado',                               // Texto para posts sin fecha de publicación
        ],
        'status' => [
            'published' => 'Publicado',                                        // Estado publicado
            'draft' => 'Borrador',                                             // Estado borrador
        ],
        'actions' => [
            'edit' => 'Editar',                                                // Acción editar
            'delete' => 'Eliminar',                                            // Acción eliminar
        ],
        'confirm' => [
            'delete' => '¿Estás seguro que deseas eliminar esta entrada?',     // Confirmación eliminación
        ],
    ],
    
    // Administración de categorías de contenido
    'categories' => [
        'index' => [
            'title' => 'Gestión de categorías',                               // Título página categorías
            'new_category' => 'Nueva categoría',                              // Botón nueva categoría
            'search_placeholder' => 'Buscar por nombre o slug...',            // Placeholder búsqueda
            'columns' => [
                'name' => 'Nombre',                                           // Columna nombre
                'slug' => 'Slug',                                             // Columna slug
                'posts' => 'Entradas',                                        // Columna número de posts
                'actions' => 'Acciones',                                      // Columna acciones
            ],
            'actions' => [
                'view' => 'Ver',                                              // Acción ver categoría
                'edit' => 'Editar',                                           // Acción editar categoría
                'delete' => 'Eliminar',                                       // Acción eliminar categoría
            ],
            'confirm_delete' => '¿Estás seguro que deseas eliminar esta categoría?', // Confirmación eliminación
        ],
        'create' => [
            'title' => 'Nueva categoría',                                     // Título crear categoría
            'name' => 'Nombre',                                               // Campo nombre
            'slug' => 'Slug',                                                 // Campo slug
            'slug_help' => 'El slug se utiliza en la URL y debe ser único.',  // Ayuda campo slug
            'cancel' => 'Cancelar',                                           // Botón cancelar
            'save' => 'Guardar',                                              // Botón guardar
        ],
        'edit' => [
            'title' => 'Editar categoría',                                    // Título editar categoría
            'name' => 'Nombre',                                               // Campo nombre
            'slug' => 'Slug',                                                 // Campo slug
            'slug_help' => 'El slug se utiliza en la URL y debe ser único.',  // Ayuda campo slug
            'cancel' => 'Cancelar',                                           // Botón cancelar
            'update' => 'Actualizar',                                         // Botón actualizar
        ],
    ],
    
    // Gestión de etiquetas para clasificación
    'tags' => [
        'index' => [
            'title' => 'Gestión de etiquetas',                               // Título página etiquetas
            'new_tag' => 'Nueva etiqueta',                                    // Botón nueva etiqueta
            'search_placeholder' => 'Buscar por nombre o slug...',           // Placeholder búsqueda
            'columns' => [
                'name' => 'Nombre',                                          // Columna nombre
                'slug' => 'Slug',                                            // Columna slug
                'posts' => 'Entradas',                                       // Columna número de posts
                'actions' => 'Acciones',                                     // Columna acciones
            ],
            'actions' => [
                'view' => 'Ver',                                             // Acción ver etiqueta
                'edit' => 'Editar',                                          // Acción editar etiqueta
                'delete' => 'Eliminar',                                      // Acción eliminar etiqueta
            ],
            'confirm_delete' => '¿Estás seguro que deseas eliminar esta etiqueta?', // Confirmación eliminación
        ],
        'create' => [
            'title' => 'Nueva etiqueta',                                     // Título crear etiqueta
            'name' => 'Nombre',                                              // Campo nombre
            'slug' => 'Slug',                                                // Campo slug
            'slug_help' => 'El slug se utiliza en la URL y debe ser único.', // Ayuda campo slug
            'cancel' => 'Cancelar',                                          // Botón cancelar
            'save' => 'Guardar',                                             // Botón guardar
        ],
        'edit' => [
            'title' => 'Editar etiqueta',                                    // Título editar etiqueta
            'name' => 'Nombre',                                              // Campo nombre
            'slug' => 'Slug',                                                // Campo slug
            'slug_help' => 'El slug se utiliza en la URL y debe ser único.', // Ayuda campo slug
            'cancel' => 'Cancelar',                                          // Botón cancelar
            'update' => 'Actualizar',                                        // Botón actualizar
        ],
    ],
    
    // Administración de páginas estáticas del sitio
    'pages' => [
        'index' => [
            'title' => 'Gestionar páginas',                                  // Título página páginas
            'new_page' => 'Crear página',                                    // Botón crear página
            'search_placeholder' => 'Buscar por título, slug o contenido...', // Placeholder búsqueda
            'no_pages' => 'No se encontraron páginas',                       // Mensaje sin resultados
            'columns' => [
                'title' => 'Título',                                         // Columna título
                'slug' => 'Slug',                                            // Columna slug
                'author' => 'Autor',                                         // Columna autor
                'updated' => 'Actualizado',                                  // Columna fecha actualización
                'actions' => 'Acciones'                                      // Columna acciones
            ],
            'actions' => [
                'view' => 'Ver',                                             // Acción ver página
                'edit' => 'Editar',                                          // Acción editar página
                'delete' => 'Eliminar',                                      // Acción eliminar página
                'set_homepage' => 'Inicio'                                   // Acción establecer como inicio
            ],
            'confirm_delete' => '¿Estás seguro que deseas eliminar esta página?' // Confirmación eliminación
        ],
        'create' => [
            'title' => 'Crear nueva página',                                 // Título crear página
            'general_info' => 'Información general',                         // Sección información general
            'page_title' => 'Título de la página',                          // Campo título página
            'content' => 'Contenido',                                        // Campo contenido
            'seo_section' => 'SEO y metadatos',                             // Sección SEO
            'meta_title' => 'Meta título',                                   // Campo meta título
            'meta_description' => 'Meta descripción',                       // Campo meta descripción
            'cancel' => 'Cancelar',                                          // Botón cancelar
            'save' => 'Guardar página'                                       // Botón guardar página
        ],
        'edit' => [
            'title' => 'Editar página',                                      // Título editar página
            'general_info' => 'Información general',                         // Sección información general
            'page_title' => 'Título de la página',                          // Campo título página
            'content' => 'Contenido',                                        // Campo contenido
            'seo_section' => 'SEO y metadatos',                             // Sección SEO
            'meta_title' => 'Meta título',                                   // Campo meta título
            'meta_description' => 'Meta descripción',                       // Campo meta descripción
            'cancel' => 'Cancelar',                                          // Botón cancelar
            'update' => 'Actualizar página'                                  // Botón actualizar página
        ],
    ],
    
    // Gestión de usuarios y permisos del sistema
    'users' => [
        'index' => [
            'title' => 'Gestión de usuarios',                               // Título página usuarios
            'new_user' => 'Crear usuario',                                   // Botón crear usuario
            'search_placeholder' => 'Buscar usuarios...',                   // Placeholder búsqueda
            'columns' => [
                'id' => 'ID',                                                // Columna ID
                'name' => 'Nombre',                                          // Columna nombre
                'email' => 'Correo electrónico',                            // Columna email
                'role' => 'Rol',                                             // Columna rol
                'verified' => 'Verificado',                                  // Columna verificación
                'registered' => 'Registrado',                               // Columna fecha registro
                'actions' => 'Acciones'                                     // Columna acciones
            ],
            'roles' => [
                'admin' => 'Administrador',                                  // Rol administrador
                'editor' => 'Editor',                                        // Rol editor
                'user' => 'Usuario',                                         // Rol usuario
                'guest' => 'Invitado'                                        // Rol invitado
            ],
            'verification' => [
                'verified' => 'Verificado',                                  // Estado verificado
                'not_verified' => 'No verificado'                           // Estado no verificado
            ],
            'actions' => [
                'edit' => 'Editar',                                          // Acción editar usuario
                'delete' => 'Eliminar',                                      // Acción eliminar usuario
                'view' => 'Ver'                                              // Acción ver usuario
            ],
            'confirm_delete' => '¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.' // Confirmación eliminación
        ],
        'create' => [
            'title' => 'Crear usuario',                                      // Título crear usuario
            'name' => 'Nombre',                                              // Campo nombre
            'email' => 'Correo electrónico',                                // Campo email
            'password' => 'Contraseña',                                     // Campo contraseña
            'password_confirmation' => 'Confirmar contraseña',                // Campo confirmar contraseña
            'role' => 'Rol',                                                 // Campo rol
            'save' => 'Guardar usuario',                                     // Botón guardar usuario
            'cancel' => 'Cancelar'                                           // Botón cancelar
        ],
        'edit' => [
            'title' => 'Editar usuario',                                      // Título editar usuario
            'name' => 'Nombre',                                              // Campo nombre
            'email' => 'Correo electrónico',                                // Campo email
            'password' => 'Contraseña (dejar en blanco para mantener)',        // Campo contraseña (dejar en blanco para mantener)
            'password_confirmation' => 'Confirmar contraseña',                // Campo confirmar contraseña
            'role' => 'Rol',                                                 // Campo rol
            'update' => 'Actualizar usuario',                                 // Botón actualizar usuario
            'cancel' => 'Cancelar'                                           // Botón cancelar
        ],
        'show' => [
            'title' => 'Detalles del usuario',                                // Título página detalles usuario
            'back' => 'Volver a la lista',                                    // Botón volver a la lista
            'edit' => 'Editar este usuario',                                  // Acción editar este usuario
            'profile' => 'Perfil',                                            // Sección perfil
            'activity' => 'Actividad',                                        // Sección actividad
            'permissions' => 'Permisos',                                      // Sección permisos
            'sessions' => 'Sesiones',                                        // Sección sesiones
            'api_tokens' => 'Tokens API'                                      // Sección tokens API
        ]
    ],
    
    // Gestión de registros de API y monitoreo
    'api_logs' => [
        'index' => [
            'title' => 'Registros de API',                                    // Título página registros API
            'description' => 'Revisa y filtra las llamadas a la API del sistema', // Descripción página
            'search_placeholder' => 'Buscar en los registros de API...',     // Placeholder búsqueda
            'filters' => 'Filtros',                                          // Sección filtros
            'apply_filters' => 'Aplicar filtros',                           // Botón aplicar filtros
            'reset_filters' => 'Restablecer filtros',                       // Botón restablecer filtros
            'method' => 'Método',                                            // Filtro método HTTP
            'all_methods' => 'Todos los métodos',                           // Opción todos los métodos
            'status_code' => 'Código de estado',                            // Filtro código de estado
            'all_statuses' => 'Todos los estados',                          // Opción todos los estados
            'user' => 'Usuario',                                             // Filtro usuario
            'all_users' => 'Todos los usuarios',                            // Opción todos los usuarios
            'ip' => 'Dirección IP',                                          // Filtro dirección IP
            'endpoint' => 'Endpoint',                                        // Filtro endpoint
            'date_range' => 'Rango de fechas',                              // Filtro rango de fechas
            'columns' => [
                'id' => 'ID',                                                // Columna ID
                'method' => 'Método',                                        // Columna método HTTP
                'endpoint' => 'Endpoint',                                    // Columna endpoint
                'status' => 'Estado',                                        // Columna código de estado
                'user' => 'Usuario',                                         // Columna usuario
                'ip' => 'IP',                                                // Columna dirección IP
                'date' => 'Fecha',                                           // Columna fecha
                'actions' => 'Acciones'                                     // Columna acciones
            ],
            'view_details' => 'Ver detalles',                               // Acción ver detalles
            'no_logs' => 'No se encontraron registros',                     // Mensaje sin registros
            'export' => 'Exportar',                                         // Botón exportar
            'export_csv' => 'Exportar a CSV',                               // Opción exportar CSV
            'export_json' => 'Exportar a JSON',                             // Opción exportar JSON
            'purge_logs' => 'Purgar registros',                             // Botón purgar registros
            'confirm_purge' => '¿Estás seguro de que deseas eliminar todos los registros? Esta acción no se puede deshacer.' // Confirmación purga
        ],
        'show' => [
            'title' => 'Detalles del registro de API',                      // Título página detalles
            'back' => 'Volver a la lista',                                   // Botón volver
            'info' => 'Información básica',                                  // Sección información básica
            'request' => 'Solicitud',                                        // Sección solicitud
            'response' => 'Respuesta',                                       // Sección respuesta
            'headers' => 'Cabeceras',                                        // Sección cabeceras
            'body' => 'Cuerpo',                                              // Sección cuerpo
            'general' => [
                'id' => 'ID del registro',                                   // Campo ID del registro
                'method' => 'Método HTTP',                                   // Campo método HTTP
                'url' => 'URL',                                              // Campo URL
                'endpoint' => 'Endpoint',                                    // Campo endpoint
                'status' => 'Código de estado',                             // Campo código de estado
                'ip' => 'Dirección IP',                                      // Campo dirección IP
                'user_agent' => 'Agente de usuario',                        // Campo agente de usuario
                'user' => 'Usuario',                                         // Campo usuario
                'date' => 'Fecha y hora',                                    // Campo fecha y hora
                'duration' => 'Duración',                                    // Campo duración
                'milliseconds' => 'ms'                                       // Unidad milisegundos
            ]
        ]
    ],
    
    // Sistema de traducciones multiidioma
    'translations' => [
        'index' => [
            'title' => 'Gestión de traducciones',                             // Título página traducciones
            'columns' => [
                'file' => 'Archivo',                                          // Columna archivo
                'description' => 'Descripción',                               // Columna descripción
                'actions' => 'Acciones',                                      // Columna acciones
            ],
            'no_languages' => 'No se encontraron archivos de idioma en el directorio `lang`.', // Mensaje sin idiomas
            'ensure_publish' => 'Asegúrese de haber ejecutado `php artisan lang:publish`.', // Instrucción publish
            'no_files' => 'No hay archivos de traducción para este idioma.',  // Mensaje sin archivos
            'english' => 'Inglés',                                            // Idioma inglés
            'spanish' => 'Español',                                           // Idioma español
        ],
        'edit' => [
            'title' => 'Editar traducciones: :file',                         // Título editar traducciones
            'save' => 'Guardar traducciones',                                 // Botón guardar traducciones
            'cancel' => 'Cancelar',                                           // Botón cancelar
            'key' => 'Clave',                                                 // Campo clave
            'value' => 'Valor',                                               // Campo valor
            'add_translation' => 'Añadir traducción',                        // Botón añadir traducción
            'remove' => 'Eliminar',                                           // Botón eliminar
            'successfully_updated' => 'Traducciones actualizadas correctamente', // Mensaje éxito
        ],
    ],
    
    // Panel de control SEO y optimización
    'seo' => [
        // Página principal SEO
        'index' => [
            'title' => 'Panel de Control SEO',                                // Título panel SEO
            'total_posts' => 'Total de entradas',                             // Métrica total posts
            'published_posts' => 'Entradas publicadas',                       // Métrica posts publicados
            'seo_issues' => 'Problemas SEO',                                  // Métrica problemas SEO
            'sitemap' => 'Sitemap',                                           // Sección sitemap
            'last_generation' => 'Última generación',                         // Fecha última generación
            'never' => 'Nunca',                                               // Estado nunca generado
            'generate' => 'Generar',                                          // Botón generar
            'seo_tools' => 'Herramientas SEO',                               // Sección herramientas
            'sitemap_xml' => 'Sitemap XML',                                   // Herramienta sitemap
            'view_current_sitemap' => 'Ver el sitemap actual del sitio',     // Acción ver sitemap
            'robots_txt' => 'Robots.txt',                                     // Herramienta robots.txt
            'view_robots_file' => 'Ver el archivo robots.txt del sitio',     // Acción ver robots.txt
            'link_verification' => 'Verificación de enlaces',                // Herramienta verificación
            'broken_links_analysis' => 'Análisis de enlaces rotos en el sitio', // Descripción verificación
            'posts_with_seo_issues' => 'Entradas con problemas SEO',         // Sección problemas
            'title_column' => 'Título',                                       // Columna título
            'issues_column' => 'Problemas',                                   // Columna problemas
            'status_column' => 'Estado',                                      // Columna estado
            'actions_column' => 'Acciones',                                   // Columna acciones
            'published_status' => 'Publicado',                                // Estado publicado
            'draft_status' => 'Borrador',                                     // Estado borrador
            'analyze' => 'Analizar',                                          // Acción analizar
            'edit' => 'Editar',                                               // Acción editar
            'view' => 'Ver',                                                  // Acción ver
            'no_seo_issues' => '¡Excelente! No se encontraron problemas SEO en las entradas.', // Mensaje sin problemas
        ],
        'analyze' => [
            'title' => 'Análisis SEO',
            'edit_post' => 'Editar entrada',
            'back' => 'Volver',
            'serp_preview' => 'Vista previa SERP',
            'seo_metadata' => 'Metadatos SEO',
            'meta_title' => 'Título meta (para SEO)',
            'meta_title_recommendation' => 'Recomendado: 50-60 caracteres. Actual:',
            'meta_description' => 'Descripción meta',
            'meta_description_recommendation' => 'Recomendado: 120-160 caracteres. Actual:',
            'canonical_url' => 'URL canónica (opcional)',
            'canonical_url_help' => 'Define una URL canónica para evitar contenido duplicado. Déjala en blanco para usar la URL actual.',
            'save_changes' => 'Guardar cambios',
            'urls_title' => 'URL',
            'current_url' => 'URL actual',
            'previous_urls' => 'URL anteriores',
            'with_auto_redirect' => '(con redirección automática)',
            'content_analysis' => 'Análisis de contenido',
        ],
        'broken_links' => [
            'title' => 'Verificador de enlaces',
            'link_analysis' => 'Análisis de enlaces',
            'verified_links' => 'Se verificaron :checked enlaces de un total de :total URLs en el sitio.',
            'back_to_seo' => 'Volver al panel SEO',
            'found_broken_links' => '¡Se encontraron :count enlaces rotos!',
            'review_list' => 'Revise la lista a continuación para corregir los problemas.',
            'columns' => [
                'url' => 'URL',
                'status' => 'Estado',
                'message' => 'Mensaje',
                'actions' => 'Acciones',
            ],
            'verify' => 'Verificar',
            'success_title' => '¡Excelente! No se encontraron enlaces rotos.',
            'success_message' => 'Todos los enlaces analizados en su sitio funcionan correctamente.',
            'check_again' => 'Volver a verificar',
        ],
        // Mensajes del controlador
        'messages' => [
            'seo_updated' => 'La información SEO ha sido actualizada correctamente.',
            'sitemap_generated' => 'Sitemap generado correctamente:',
            'sitemap_not_exists' => 'El archivo sitemap.xml no existe. Por favor, genérelo primero.',
            'no_meta_description' => 'Sin meta description',
            'meta_description_too_short' => 'Meta description demasiado corta (:count caracteres)',
            'title_too_short' => 'Título demasiado corto (:count caracteres)',
            'title_too_long' => 'Título demasiado largo (:count caracteres)',
        ],
    ],
    'metrics' => [
        'index' => [
            'title' => 'Métricas de visitas',
            'start_date' => 'Fecha de inicio',
            'end_date' => 'Fecha de fin',
            'filter' => 'Filtrar',
            'export_csv' => 'Exportar CSV',
            'total_visits' => 'Total de visitas',
            'unique_visits' => 'Visitas únicas',
            'average_visit_time' => 'Tiempo medio de visita',
            'device_distribution' => 'Distribución por dispositivos',
            'desktop' => 'Escritorio',
            'mobile' => 'Móvil',
            'tablet' => 'Tableta',
            'top_pages' => 'Páginas más visitadas',
            'page_title' => 'Título de página',
            'visits' => 'Visitas',
            'average_time' => 'Tiempo medio',
            'actions' => 'Acciones',
            'view_details' => 'Ver detalles',
            'no_data_available' => 'No hay datos disponibles',
            'top_urls' => 'URL más visitadas',
            'url' => 'URL',
            'average_time_lower' => 'Tiempo medio',
            'top_posts' => 'Entradas más visitadas',
            'post' => 'Entrada',
        ],
        'details' => [
            'title' => 'Estadísticas de entrada',
            'page_visits_title' => 'Detalles de visitas a URL',
            'back_to_metrics' => 'Volver a métricas',
            'back_to_metrics_lower' => 'Volver a métricas',
            'url_information' => 'Información de URL',
            'full_url' => 'URL completa:',
            'visit_statistics' => 'Estadísticas de visitas',
            'date_time_lower' => 'Fecha y hora',
            'duration' => 'Duración',
            'post_information' => 'Información de la entrada',
            'title_label' => 'Título:',
            'author_label' => 'Autor:',
            'category_label' => 'Categoría:',
            'published_date_label' => 'Fecha de publicación:',
            'unknown' => 'Desconocido',
            'no_category' => 'Sin categoría',
            'not_published' => 'No publicado',
            'total_visits' => 'Total de visitas',
            'unique_visits' => 'Visitas únicas', 
            'average_visit_time' => 'Tiempo medio de visita',
            'browsers' => 'Navegadores',
            'operating_systems' => 'Sistemas operativos',
            'devices' => 'Dispositivos',
            'visit_history' => 'Historial de visitas',
            'date_time' => 'Fecha y hora',
            'ip' => 'IP',
            'browser' => 'Navegador',
            'device' => 'Dispositivo',
            'time' => 'Tiempo',
            'actions' => 'Acciones',
            'view_details' => 'Ver detalles',
            'no_visits_recorded' => 'No hay visitas registradas para esta entrada.',
        ],
    ],
    'profile' => [
        'title' => 'Perfil',
        'information' => [
            'title' => 'Información del perfil',
            'description' => 'Actualiza la información de tu perfil y dirección de correo electrónico.',
            'name' => 'Nombre',
            'email' => 'Correo electrónico',
            'language' => 'Idioma',
            'saved' => 'Guardado.',
            'email_unverified' => 'Tu dirección de correo electrónico no está verificada.',
            'resend_verification' => 'Haz clic aquí para reenviar el correo de verificación.',
            'verification_sent' => 'Se ha enviado un nuevo enlace de verificación a tu dirección de correo electrónico.'
        ],
        'password' => [
            'title' => 'Actualizar contraseña',
            'description' => 'Asegúrate de que tu cuenta esté usando una contraseña larga y aleatoria para mantenerla segura.',
            'current' => 'Contraseña actual',
            'new' => 'Nueva contraseña',
            'confirm' => 'Confirmar contraseña'
        ],
        'two_factor' => [
            'title' => 'Autenticación de dos factores',
            'description' => 'Añade seguridad adicional a tu cuenta utilizando la autenticación de dos factores.',
            'enabled' => 'Has activado la autenticación de dos factores.',
            'disabled' => 'No has activado la autenticación de dos factores. Una vez activada, tendrás que ingresar un código de seguridad además de tu contraseña al iniciar sesión.',
            'disable' => 'Desactivar 2FA',
            'setup' => 'Configurar 2FA',
            'diagnostic' => 'Diagnóstico 2FA'
        ],
        'delete_account' => [
            'title' => 'Eliminar cuenta',
            'description' => 'Una vez que tu cuenta sea eliminada, todos sus recursos y datos serán permanentemente borrados. Antes de eliminar tu cuenta, por favor descarga cualquier dato o información que desees conservar.',
            'confirmation_title' => '¿Estás seguro de que deseas eliminar tu cuenta?',
            'confirmation_description' => 'Una vez que tu cuenta sea eliminada, todos sus recursos y datos serán permanentemente borrados. Por favor, ingresa tu contraseña para confirmar que deseas eliminar permanentemente tu cuenta.',
            'password' => 'Contraseña',
            'button' => 'Eliminar cuenta'
        ],
        'avatar' => [
            'title' => 'Foto de perfil',
            'description' => 'Sube una imagen que te represente. Esta aparecerá en tu perfil y comentarios.',
            'current' => 'Imagen actual',
            'upload' => 'Subir nueva imagen',
            'remove' => 'Eliminar imagen',
            'requirements' => 'La imagen debe ser JPG, PNG, GIF o WebP, máximo 2MB y entre 50x50 y 2000x2000 píxeles.',
            'drag_drop' => 'Arrastra una imagen aquí o haz clic para seleccionar',
            'change_image' => 'Cambiar imagen',
            'updated_success' => 'Avatar actualizado correctamente.',
            'deleted_success' => 'Avatar eliminado correctamente.',
            'upload_error' => 'Error al subir el avatar. Inténtalo de nuevo.',
            'delete_error' => 'Error al eliminar el avatar. Inténtalo de nuevo.',
            'invalid_type' => 'Tipo de archivo no válido. Solo se permiten imágenes JPG, PNG, GIF y WebP.',
            'invalid_extension' => 'Extensión de archivo no válida.',
            'corrupted_image' => 'La imagen está corrupta o no es válida.',
            'confirm_remove' => '¿Estás seguro de que deseas eliminar tu imagen de perfil?'
        ]
    ],

    /**
     * Traducciones para la gestión de base de datos
     * 
     * Sección específica para todas las cadenas de texto relacionadas con
     * operaciones críticas de base de datos como migraciones y seeding.
     * Incluye mensajes de confirmación, errores y estados de operación.
     */
    'database' => [
        // Títulos y navegación
        'title' => 'Gestión de base de datos',                                 // Título principal de la sección
        'migrate_fresh_title' => 'Recrear base de datos',                     // Título de migración completa
        'migration_status_title' => 'Estado de migraciones',                  // Título estado migraciones
        'back_to_dashboard' => 'Volver al panel de control',                          // Enlace navegación dashboard

        // Botones y acciones
        'migrate_fresh_button' => 'Recrear BD con datos',                     // Botón principal migración
        'check_status_button' => 'Ver estado de migraciones',                    // Botón consultar estado
        'confirm_migrate' => 'Confirmar migración',                           // Botón confirmación modal
        'cancel' => 'Cancelar',                                               // Botón cancelar modal

        // Mensajes de advertencia y confirmación
        'warning_title' => '⚠️ OPERACIÓN DESTRUCTIVA',                        // Título advertencia modal
        'warning_message' => '¿Estás seguro de que deseas recrear completamente la base de datos?', // Mensaje advertencia principal
        'warning_details' => [
            'Esta acción eliminará TODOS los datos existentes',               // Detalle 1 advertencia
            'Se recrearán todas las tablas desde cero',                       // Detalle 2 advertencia
            'Se ejecutarán los seeders para poblar con datos de prueba',      // Detalle 3 advertencia
            'Esta operación NO se puede deshacer',                            // Detalle 4 advertencia
            'Solo disponible en entornos de desarrollo/staging'               // Detalle 5 advertencia
        ],
        'type_confirm' => 'Escribe "CONFIRMAR" para proceder:',               // Instrucción campo confirmación
        'confirm_placeholder' => 'Escribe CONFIRMAR aquí',                    // Placeholder campo confirmación

        // Estados de operación
        'operation_in_progress' => 'Procesando...',                           // Estado durante ejecución
        'operation_success' => '✅ Operación completada',                     // Estado éxito
        'operation_error' => '❌ Error en operación',                         // Estado error
        'loading_status' => 'Consultando estado...',                          // Estado cargando

        // Mensajes de resultado
        'success_title' => 'Base de datos recreada exitosamente',             // Título éxito
        'success_message' => 'La base de datos ha sido recreada con datos de prueba.', // Mensaje éxito
        'execution_time' => 'Tiempo de ejecución: :time segundos',            // Tiempo ejecución
        'error_title' => 'Error al ejecutar la operación',                    // Título error
        'error_message' => 'Ha ocurrido un error durante la migración.',      // Mensaje error genérico
        'permission_error' => 'No tienes permisos para ejecutar esta operación.', // Error permisos
        'production_error' => 'Esta operación no está permitida en producción.', // Error entorno producción
        'network_error' => 'Error de conexión. Inténtalo de nuevo.',          // Error red/conexión

        // Información y ayuda
        'description' => 'Herramientas para gestión avanzada de la base de datos del sistema.', // Descripción sección
        'migrate_fresh_description' => 'Elimina todas las tablas y las recrea con datos de prueba.', // Descripción migración
        'migration_status_description' => 'Consulta el estado actual de todas las migraciones.', // Descripción estado
        'environment_notice' => 'Entorno actual: :env',                       // Aviso entorno actual
        'dev_only_notice' => 'Estas operaciones solo están disponibles en entornos de desarrollo.', // Aviso solo desarrollo

        // Detalles técnicos
        'technical_details' => 'Detalles técnicos',                           // Sección detalles técnicos
        'command_executed' => 'Comando ejecutado: php artisan migrate:fresh --seed', // Comando ejecutado
        'output_title' => 'Salida del comando:',                              // Título salida comando
        'exit_code' => 'Código de salida: :code',                             // Código salida
        'logs_notice' => 'Revisa los registros del sistema para más información.',  // Aviso logs

        // Validaciones
        'validation' => [
            'confirm_required' => 'Debes escribir "CONFIRMAR" para proceder.', // Error validación confirmación
            'confirm_exact' => 'Debes escribir exactamente "CONFIRMAR".',      // Error texto exacto
        ],

        // Botones adicionales
        'view_logs' => 'Ver registros del sistema',                                // Botón ver logs
        'refresh_status' => 'Actualizar estado',                              // Botón actualizar
        'close' => 'Cerrar',                                                  // Botón cerrar modal
    ],
];
