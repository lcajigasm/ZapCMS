<?php

/**
 * Archivo de Traducciones del Panel de Administración - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para el panel
 * de administración del ZapCMS. Incluye textos para gestión de contenido,
 * administración de usuarios, configuraciones y todas las funcionalidades
 * administrativas del sistema.
 * 
 * Funcionalidades cubiertas:
 * - Gestión de posts y artículos del blog
 * - Administración de categorías y etiquetas
 * - Gestión de páginas estáticas
 * - Administración de usuarios y roles
 * - Panel de control SEO y optimización
 * - Métricas de visitas y analíticas
 * - Gestión y moderación de comentarios
 * - Configuración de API y tokens
 * - Sistema de traducción multiidioma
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
 * - posts: Gestión de artículos del blog y contenido
 * - categories: Administración de categorías de contenido
 * - tags: Gestión de etiquetas para clasificación
 * - seo: Panel de control SEO y optimización
 * - metrics: Métricas de visitas y analíticas
 * 
 * Convenciones de nomenclatura:
 * - Claves en snake_case para consistencia
 * - Agrupación lógica por funcionalidad
 * - Sufijos descriptivos (_title, _help, _placeholder)
 * - Prefijos de acción (confirm_, new_, edit_)
 * 
 * Casos de uso:
 * - Interfaz administrativa completa en inglés
 * - Mensajes contextuales y claros para usuarios
 * - Formularios y validaciones localizadas
 * - Documentación de API en inglés
 * - Configuración de sistema multiidioma
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Gestión de posts y artículos del blog
    'posts' => [
        'index' => [
            'title' => 'Posts',                                                // Título página listado de posts
            'new_post' => 'Add Post',                                          // Botón crear nuevo post
            'search' => 'Search',                                              // Placeholder búsqueda
            'status' => 'Status',                                              // Filtro estado
            'all' => 'All',                                                    // Opción mostrar todos
            'published' => 'Published',                                        // Estado publicado
            'draft' => 'Draft',                                                // Estado borrador
            'filter' => 'Filter',                                              // Botón aplicar filtros
            'reset' => 'Reset',                                                // Botón resetear filtros
            'view' => 'VIEW',                                                  // Acción ver post
            'edit' => 'EDIT',                                                  // Acción editar post
            'delete' => 'DELETE',                                              // Acción eliminar post
            'confirm_delete' => 'Are you sure you want to delete this post?', // Confirmación eliminación
            'date_format' => 'Y-m-d',                                          // Formato fecha inglés
            'columns' => [
                'title' => 'Title',                                           // Columna título
                'author' => 'Author',                                         // Columna autor
                'category' => 'Category',                                     // Columna categoría
                'status' => 'Status',                                         // Columna estado
                'date' => 'Date',                                             // Columna fecha
                'actions' => 'Actions',                                       // Columna acciones
            ],
            'not_published' => 'Not published',                               // Texto para posts sin fecha de publicación
        ],
        'status' => [
            'published' => 'Published',                                        // Estado publicado
            'draft' => 'Draft',                                                // Estado borrador
        ],
        'actions' => [
            'edit' => 'Edit',                                                  // Acción editar
            'delete' => 'Delete',                                              // Acción eliminar
        ],
        'confirm' => [
            'delete' => 'Are you sure you want to delete this post?',         // Confirmación eliminación
        ],
    ],
    
    // Administración de categorías de contenido
    'categories' => [
        'index' => [
            'title' => 'Category Management',                                 // Título página categorías
            'new_category' => 'Create Category',                              // Botón nueva categoría
            'search_placeholder' => 'Search by name or slug...',             // Placeholder búsqueda
            'columns' => [
                'name' => 'Name',                                             // Name column
                'slug' => 'Slug',                                             // Slug column
                'posts' => 'Posts',                                           // Posts count column
                'actions' => 'Actions',                                       // Actions column
            ],
            'actions' => [
                'view' => 'VIEW',                                             // View category action
                'edit' => 'EDIT',                                             // Edit category action
                'delete' => 'DELETE',                                         // Delete category action
            ],
            'confirm_delete' => 'Are you sure you want to delete this category?', // Delete confirmation
        ],
        'create' => [
            'title' => 'New Category',                                        // Create category title
            'name' => 'Name',                                                 // Name field
            'slug' => 'Slug',                                                 // Slug field
            'slug_help' => 'The slug is used in the URL and must be unique.', // Slug help text
            'cancel' => 'Cancel',                                             // Cancel button
            'save' => 'Save',                                                 // Save button
        ],
        'edit' => [
            'title' => 'Edit Category',                                       // Edit category title
            'name' => 'Name',                                                 // Name field
            'slug' => 'Slug',                                                 // Slug field
            'slug_help' => 'The slug is used in the URL and must be unique.', // Slug help text
            'cancel' => 'Cancel',                                             // Cancel button
            'update' => 'Update',                                             // Update button
        ],
    ],
    
    // Tags management for classification
    'tags' => [
        'index' => [
            'title' => 'Tag Management',                                      // Tags page title
            'new_tag' => 'New Tag',                                           // New tag button
            'search_placeholder' => 'Search by name or slug...',             // Search placeholder
            'columns' => [
                'name' => 'Name',                                             // Name column
                'slug' => 'Slug',                                             // Slug column
                'posts' => 'Posts',                                           // Posts count column
                'actions' => 'Actions',                                       // Actions column
            ],
            'actions' => [
                'view' => 'VIEW',                                             // View tag action
                'edit' => 'EDIT',                                             // Edit tag action
                'delete' => 'DELETE',                                         // Delete tag action
            ],
            'confirm_delete' => 'Are you sure you want to delete this tag?', // Delete confirmation
        ],
        'create' => [
            'title' => 'New Tag',                                             // Create tag title
            'name' => 'Name',                                                 // Name field
            'slug' => 'Slug',                                                 // Slug field
            'slug_help' => 'The slug is used in the URL and must be unique.', // Slug help text
            'cancel' => 'Cancel',                                             // Cancel button
            'save' => 'Save',                                                 // Save button
        ],
        'edit' => [
            'title' => 'Edit Tag',                                            // Edit tag title
            'name' => 'Name',                                                 // Name field
            'slug' => 'Slug',                                                 // Slug field
            'slug_help' => 'The slug is used in the URL and must be unique.', // Slug help text
            'cancel' => 'Cancel',                                             // Cancel button
            'update' => 'Update',                                             // Update button
        ],
    ],
    
    // SEO control panel and optimization
    'seo' => [
        // SEO main page
        'index' => [
            'title' => 'SEO Control Panel',                                   // SEO panel title
            'total_posts' => 'Total posts',                                   // Total posts metric
            'published_posts' => 'Published posts',                           // Published posts metric
            'seo_issues' => 'SEO Issues',                                     // SEO issues metric
            'sitemap' => 'Sitemap',                                           // Sitemap section
            'last_generation' => 'Last generation',                           // Last generation date
            'never' => 'Never',                                               // Never generated state
            'generate' => 'Generate',                                         // Generate button
            'seo_tools' => 'SEO Tools',                                       // Tools section
            'sitemap_xml' => 'Sitemap XML',                                   // Sitemap tool
            'view_current_sitemap' => 'View current site sitemap',           // View sitemap action
            'robots_txt' => 'Robots.txt',                                     // Robots.txt tool
            'view_robots_file' => 'View site robots.txt file',               // View robots.txt action
            'link_verification' => 'Link Verification',                       // Link verification tool
            'broken_links_analysis' => 'Broken links analysis on the site',  // Link verification description
            'posts_with_seo_issues' => 'Posts with SEO issues',              // Issues section
            'title_column' => 'Title',                                        // Title column
            'issues_column' => 'Issues',                                      // Issues column
            'status_column' => 'Status',                                      // Status column
            'actions_column' => 'Actions',                                    // Actions column
            'published_status' => 'Published',                                // Published status
            'draft_status' => 'Draft',                                        // Draft status
            'analyze' => 'Analyze',                                           // Analyze action
            'edit' => 'Edit',                                                 // Edit action
            'view' => 'View',                                                 // View action
            'no_seo_issues' => 'Excellent! No SEO issues found in posts.',   // No issues message
        ],
        'analyze' => [
            'title' => 'SEO Analysis',
            'edit_post' => 'Edit Post',
            'back' => 'Back',
            'serp_preview' => 'SERP Preview',
            'seo_metadata' => 'SEO Metadata',
            'meta_title' => 'Meta Title (for SEO)',
            'meta_title_recommendation' => 'Recommended: 50-60 characters. Current:',
            'meta_description' => 'Meta Description',
            'meta_description_recommendation' => 'Recommended: 120-160 characters. Current:',
            'canonical_url' => 'Canonical URL (optional)',
            'canonical_url_help' => 'Define a canonical URL to avoid duplicate content. Leave blank to use the current URL.',
            'save_changes' => 'Save Changes',
            'urls_title' => 'URLs',
            'current_url' => 'Current URL',
            'previous_urls' => 'Previous URLs',
            'with_auto_redirect' => '(with automatic redirection)',
            'content_analysis' => 'Content Analysis',
        ],
        'broken_links' => [
            'title' => 'Link Checker',
            'link_analysis' => 'Link Analysis',
            'verified_links' => ':checked links were verified out of a total of :total URLs on the site.',
            'back_to_seo' => 'Back to SEO Panel',
            'found_broken_links' => 'Found :count broken links!',
            'review_list' => 'Review the list below to fix the issues.',
            'columns' => [
                'url' => 'URL',
                'status' => 'Status',
                'message' => 'Message',
                'actions' => 'Actions',
            ],
            'verify' => 'Verify',
            'success_title' => 'Excellent! No broken links found.',
            'success_message' => 'All links analyzed on your site are working correctly.',
            'check_again' => 'Check Again',
        ],
        // Controller messages
        'messages' => [
            'seo_updated' => 'SEO information has been updated successfully.',
            'sitemap_generated' => 'Sitemap generated successfully:',
            'sitemap_not_exists' => 'The sitemap.xml file does not exist. Please generate it first.',
            'no_meta_description' => 'No meta description',
            'meta_description_too_short' => 'Meta description too short (:count characters)',
            'title_too_short' => 'Title too short (:count characters)',
            'title_too_long' => 'Title too long (:count characters)',
        ],
    ],
    'metrics' => [
        'index' => [
            'title' => 'Visit Metrics',
            'start_date' => 'Start date',
            'end_date' => 'End date',
            'filter' => 'Filter',
            'export_csv' => 'Export CSV',
            'total_visits' => 'Total visits',
            'unique_visits' => 'Unique visits',
            'average_visit_time' => 'Average visit time',
            'device_distribution' => 'Device distribution',
            'desktop' => 'Desktop',
            'mobile' => 'Mobile',
            'tablet' => 'Tablet',
            'top_pages' => 'Most visited pages',
            'page_title' => 'Page title',
            'visits' => 'Visits',
            'average_time' => 'Average Time',
            'actions' => 'Actions',
            'view_details' => 'View details',
            'no_data_available' => 'No data available',
            'top_urls' => 'Most visited URLs',
            'url' => 'URL',
            'average_time_lower' => 'Average time',
            'top_posts' => 'Most visited posts',
            'post' => 'Post',
        ],
        'details' => [
            'title' => 'Post Statistics',
            'page_visits_title' => 'URL Visit Details',
            'back_to_metrics' => 'Back to Metrics',
            'back_to_metrics_lower' => 'Back to metrics',
            'url_information' => 'URL Information',
            'full_url' => 'Full URL:',
            'visit_statistics' => 'Visit statistics',
            'date_time_lower' => 'Date & time',
            'duration' => 'Duration',
            'post_information' => 'Post Information',
            'title_label' => 'Title:',
            'author_label' => 'Author:',
            'category_label' => 'Category:',
            'published_date_label' => 'Published date:',
            'unknown' => 'Unknown',
            'no_category' => 'No category',
            'not_published' => 'Not published',
            'total_visits' => 'Total Visits',
            'unique_visits' => 'Unique Visits',
            'average_visit_time' => 'Average Visit Time',
            'browsers' => 'Browsers',
            'operating_systems' => 'Operating Systems',
            'devices' => 'Devices',
            'visit_history' => 'Visit History',
            'date_time' => 'Date & Time',
            'ip' => 'IP',
            'browser' => 'Browser',
            'device' => 'Device',
            'time' => 'Time',
            'actions' => 'Actions',
            'view_details' => 'View details',
            'no_visits_recorded' => 'No visits recorded for this post.',
        ],
    ],
    'common' => [
        'save' => 'Save',
        'cancel' => 'Cancel',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'create' => 'Create',
        'update' => 'Update',
        'view' => 'View',
        'back' => 'Back'
    ],
    'profile' => [
        'title' => 'Profile',
        'information' => [
            'title' => 'Profile Information',
            'description' => 'Update your account\'s profile information and email address.',
            'name' => 'Name',
            'email' => 'Email',
            'language' => 'Language',
            'saved' => 'Saved.',
            'email_unverified' => 'Your email address is unverified.',
            'resend_verification' => 'Click here to re-send the verification email.',
            'verification_sent' => 'A new verification link has been sent to your email address.'
        ],
        'password' => [
            'title' => 'Update Password',
            'description' => 'Ensure your account is using a long, random password to stay secure.',
            'current' => 'Current Password',
            'new' => 'New Password',
            'confirm' => 'Confirm Password'
        ],
        'two_factor' => [
            'title' => 'Two Factor Authentication',
            'description' => 'Add additional security to your account using two factor authentication.',
            'enabled' => 'You have enabled two factor authentication.',
            'disabled' => 'You have not enabled two factor authentication. When enabled, you will be prompted for a secure, random token during authentication.',
            'disable' => 'Disable 2FA',
            'setup' => 'Setup 2FA',
            'diagnostic' => '2FA Diagnostic'
        ],
        'delete_account' => [
            'title' => 'Delete Account',
            'description' => 'Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.',
            'confirmation_title' => 'Are you sure you want to delete your account?',
            'confirmation_description' => 'Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.',
            'password' => 'Password',
            'button' => 'Delete Account'
        ],
        'avatar' => [
            'title' => 'Profile Picture',
            'description' => 'Upload an image that represents you. This will appear on your profile and comments.',
            'current' => 'Current Image',
            'upload' => 'Upload New Image',
            'remove' => 'Remove Image',
            'requirements' => 'The image must be JPG, PNG, GIF or WebP, maximum 2MB and between 50x50 and 2000x2000 pixels.',
            'drag_drop' => 'Drag an image here or click to select',
            'change_image' => 'Change Image',
            'updated_success' => 'Avatar updated successfully.',
            'deleted_success' => 'Avatar deleted successfully.',
            'upload_error' => 'Error uploading avatar. Please try again.',
            'delete_error' => 'Error deleting avatar. Please try again.',
            'invalid_type' => 'Invalid file type. Only JPG, PNG, GIF and WebP images are allowed.',
            'invalid_extension' => 'Invalid file extension.',
            'corrupted_image' => 'The image is corrupted or invalid.',
            'confirm_remove' => 'Are you sure you want to delete your profile picture?'
        ]
    ],

    /**
     * Database management translations
     * 
     * Specific section for all text strings related to critical database
     * operations such as migrations and seeding. Includes confirmation
     * messages, errors and operation states.
     */
    'database' => [
        // Titles and navigation
        'title' => 'Database Management',                                      // Main section title
        'migrate_fresh_title' => 'Recreate Database',                         // Full migration title
        'migration_status_title' => 'Migration Status',                       // Migration status title
        'back_to_dashboard' => 'Back to Dashboard',                           // Dashboard navigation link

        // Buttons and actions
        'migrate_fresh_button' => 'Recreate DB with Data',                    // Main migration button
        'check_status_button' => 'View Migration Status',                     // Check status button
        'confirm_migrate' => 'Confirm Migration',                             // Modal confirmation button
        'cancel' => 'Cancel',                                                 // Modal cancel button

        // Warning and confirmation messages
        'warning_title' => '⚠️ DESTRUCTIVE OPERATION',                        // Modal warning title
        'warning_message' => 'Are you sure you want to completely recreate the database?', // Main warning message
        'warning_details' => [
            'This action will delete ALL existing data',                      // Warning detail 1
            'All tables will be recreated from scratch',                      // Warning detail 2
            'Seeders will be executed to populate with test data',            // Warning detail 3
            'This operation CANNOT be undone',                                // Warning detail 4
            'Only available in development/staging environments'              // Warning detail 5
        ],
        'type_confirm' => 'Type "CONFIRM" to proceed:',                       // Confirmation field instruction
        'confirm_placeholder' => 'Type CONFIRM here',                         // Confirmation field placeholder

        // Operation states
        'operation_in_progress' => 'Processing...',                           // During execution state
        'operation_success' => '✅ Operation Completed',                      // Success state
        'operation_error' => '❌ Operation Error',                            // Error state
        'loading_status' => 'Checking status...',                             // Loading state

        // Result messages
        'success_title' => 'Database recreated successfully',                 // Success title
        'success_message' => 'The database has been recreated with test data.', // Success message
        'execution_time' => 'Execution time: :time seconds',                  // Execution time
        'error_title' => 'Error executing operation',                         // Error title
        'error_message' => 'An error occurred during migration.',             // Generic error message
        'permission_error' => 'You do not have permission to execute this operation.', // Permission error
        'production_error' => 'This operation is not allowed in production.',  // Production environment error
        'network_error' => 'Connection error. Please try again.',             // Network/connection error

        // Information and help
        'description' => 'Tools for advanced database system management.',    // Section description
        'migrate_fresh_description' => 'Deletes all tables and recreates them with test data.', // Migration description
        'migration_status_description' => 'Check the current status of all migrations.', // Status description
        'environment_notice' => 'Current environment: :env',                  // Current environment notice
        'dev_only_notice' => 'These operations are only available in development environments.', // Development only notice

        // Technical details
        'technical_details' => 'Technical Details',                           // Technical details section
        'command_executed' => 'Command executed: php artisan migrate:fresh --seed', // Executed command
        'output_title' => 'Command output:',                                  // Command output title
        'exit_code' => 'Exit code: :code',                                    // Exit code
        'logs_notice' => 'Check system logs for more information.',           // Logs notice

        // Validations
        'validation' => [
            'confirm_required' => 'You must type "CONFIRM" to proceed.',      // Confirmation validation error
            'confirm_exact' => 'You must type exactly "CONFIRM".',            // Exact text error
        ],

        // Additional buttons
        'view_logs' => 'View System Logs',                                    // View logs button
        'refresh_status' => 'Refresh Status',                                 // Refresh button
        'close' => 'Close',                                                   // Close modal button
    ],
];
