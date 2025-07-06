<?php

/**
 * Archivo de Traducciones del Dashboard - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para el panel
 * de control (dashboard) del ZapCMS. Incluye textos para la página
 * principal de administración, métricas del sistema, estadísticas de
 * contenido y elementos de navegación del dashboard.
 * 
 * Funcionalidades cubiertas:
 * - Página principal del panel de administración
 * - Métricas y estadísticas del sistema
 * - Información de estado del servidor
 * - Resumen de contenido (posts, páginas, usuarios)
 * - Entradas recientes y actividad
 * - Integración con Laravel Pulse para monitoreo
 * - Mensajes de bienvenida y orientación
 * 
 * Características técnicas:
 * - Widgets de información resumida
 * - Métricas en tiempo real del sistema
 * - Estadísticas dinámicas de contenido
 * - Enlaces a herramientas de monitoreo
 * - Tablas de contenido reciente
 * - Indicadores de estado y rendimiento
 * 
 * Secciones principales:
 * - Títulos generales y mensajes del dashboard
 * - Métricas del sistema y servidor
 * - Estadísticas de contenido
 * - Listado de entradas recientes
 * - Estados de contenido y acciones
 * 
 * Elementos de interfaz:
 * - Widgets de estadísticas
 * - Tablas de datos resumidos
 * - Enlaces a secciones detalladas
 * - Indicadores de estado
 * - Botones de acción rápida
 * 
 * Casos de uso:
 * - Resumen de estado del sistema
 * - Acceso rápido a funciones principales
 * - Monitoreo de actividad y rendimiento
 * - Gestión de contenido reciente
 * - Navegación eficiente del panel admin
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // General titles
    'dashboard_title' => 'Dashboard',                                           // Título principal del dashboard
    'welcome_message' => 'Welcome to your Dashboard',                          // Mensaje de bienvenida
    'system_metrics' => 'System Metrics',                                      // Título sección métricas
    'metrics_description' => 'Monitor system performance and analyze real-time metrics with Laravel Pulse.', // Descripción métricas
    'server_status' => 'Server Status',                                        // Título estado servidor
    'requests' => 'Requests',                                                  // Métrica peticiones HTTP
    'users' => 'Active Users',                                                 // Métrica usuarios activos
    'view_pulse_stats' => 'View Server Stats (Pulse)',                        // Enlace estadísticas Pulse
    
    // Statistics
    'total_users' => 'Total Users',                                            // Estadística total usuarios
    'total_pages' => 'Total Pages',                                            // Estadística total páginas
    'total_posts' => 'Total Posts',                                            // Estadística total posts
    'your_posts' => 'Your Posts',                                              // Estadística posts del usuario
    
    // Recent posts
    'recent_posts' => 'Recent Posts',                                          // Título sección posts recientes
    'no_recent_posts' => 'No recent posts to display.',                       // Mensaje sin posts recientes
    'title' => 'Title',                                                        // Columna título post
    'status' => 'Status',                                                      // Columna estado post
    'published_at' => 'Published At',                                          // Columna fecha publicación
    'actions' => 'Actions',                                                    // Columna acciones disponibles
    'published' => 'Published',                                                // Estado post publicado
    'draft' => 'Draft',                                                        // Estado post borrador
    'edit' => 'Edit',                                                          // Acción editar post
    'view' => 'View',                                                          // Acción ver post
];