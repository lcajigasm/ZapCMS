<?php

/**
 * Archivo de Traducciones del Dashboard - Español
 * 
 * Este archivo contiene todas las traducciones en español para el panel
 * de control (dashboard) del CMS ZapCMS. Incluye textos para la página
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
 * - Estadísticas de contenido dinámicas
 * - Enlaces a herramientas de monitoreo
 * - Tablas de contenido reciente
 * - Indicadores de estado y rendimiento
 * 
 * Secciones principales:
 * - Títulos y mensajes generales del dashboard
 * - Métricas del sistema y servidor
 * - Estadísticas de contenido
 * - Listado de entradas recientes
 * - Estados y acciones de contenido
 * 
 * Elementos de interfaz:
 * - Widgets de estadísticas
 * - Tablas de datos resumidos
 * - Enlaces a secciones detalladas
 * - Indicadores de estado
 * - Botones de acción rápida
 * 
 * Casos de uso:
 * - Vista general del estado del sistema
 * - Acceso rápido a funciones principales
 * - Monitoreo de actividad y rendimiento
 * - Gestión de contenido reciente
 * - Navegación eficiente del panel de administración
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Títulos generales
    'dashboard_title' => 'Panel de control',                                    // Título principal del dashboard
    'welcome_message' => 'Bienvenido a tu panel de control',                   // Mensaje de bienvenida
    'today_date' => ':date',                                                    // Placeholder fecha actual
    'system_metrics' => 'Métricas del sistema',                                // Título sección métricas
    'metrics_description' => 'Monitoriza el rendimiento del sistema y analiza métricas en tiempo real con Laravel Pulse.', // Descripción métricas
    'server_status' => 'Estado del servidor',                                  // Título estado servidor
    'requests' => 'Solicitudes',                                               // Métrica solicitudes HTTP
    'users' => 'Usuarios activos',                                             // Métrica usuarios activos
    'view_pulse_stats' => 'Ver estadísticas del servidor (Pulse)',            // Enlace estadísticas Pulse
    'view_server_stats' => 'Ver estadísticas del servidor (Pulse)',           // Enlace alternativo Pulse
    
    // Estadísticas
    'total_users' => 'Total usuarios',                                         // Estadística total usuarios
    'total_pages' => 'Total páginas',                                          // Estadística total páginas
    'total_posts' => 'Total entradas',                                         // Estadística total posts
    'your_posts' => 'Tus entradas',                                            // Estadística posts del usuario
    
    // Entradas recientes
    'recent_posts' => 'Entradas recientes',                                    // Título sección posts recientes
    'no_recent_posts' => 'No hay entradas recientes para mostrar.',           // Mensaje sin posts recientes
    'title' => 'Título',                                                       // Columna título post
    'status' => 'Estado',                                                      // Columna estado post
    'published_at' => 'Fecha de publicación',                                 // Columna fecha publicación
    'actions' => 'Acciones',                                                   // Columna acciones disponibles
    'published' => 'Publicado',                                                // Estado post publicado
    'draft' => 'Borrador',                                                     // Estado post borrador
    'edit' => 'Editar',                                                        // Acción editar post
    'view' => 'Ver',                                                           // Acción ver post
];