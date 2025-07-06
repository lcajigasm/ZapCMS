<?php

/**
 * Archivo de Traducciones del Dashboard de Pulse - Español
 * 
 * Este archivo contiene todas las traducciones en español para el
 * dashboard de Laravel Pulse en el CMS ZapCMS. Incluye textos para
 * métricas del servidor, monitoreo de rendimiento, estadísticas de
 * aplicación y todas las funcionalidades de observabilidad del sistema.
 * 
 * Funcionalidades cubiertas:
 * - Métricas de rendimiento del servidor
 * - Monitoreo de aplicación en tiempo real
 * - Estadísticas de colas y trabajos
 * - Métricas de caché y memoria
 * - Estados de salud del sistema
 * - Períodos de tiempo para análisis
 * - Indicadores de rendimiento clave (KPIs)
 * 
 * Características técnicas:
 * - Integración completa con Laravel Pulse
 * - Métricas en tiempo real del sistema
 * - Indicadores de estado visual
 * - Períodos de tiempo configurables
 * - Monitoreo de recursos del servidor
 * - Análisis de rendimiento de aplicación
 * 
 * Secciones principales:
 * - Títulos y encabezados de secciones
 * - Acciones de navegación y control
 * - Métricas de rendimiento y recursos
 * - Estados de salud del sistema
 * - Controles de tiempo y filtros
 * 
 * Métricas monitoreadas:
 * - Solicitudes HTTP por segundo
 * - Tiempo de respuesta promedio
 * - Uso de memoria y CPU
 * - Métricas de colas y trabajos
 * - Estadísticas de caché
 * - Usuarios activos del sistema
 * 
 * Casos de uso:
 * - Monitoreo de rendimiento en tiempo real
 * - Diagnóstico de problemas de rendimiento
 * - Análisis de carga del servidor
 * - Optimización de recursos del sistema
 * - Alertas de estado crítico
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Títulos y encabezados
    'dashboard' => 'Panel de Control',                                          // Título principal del dashboard
    'server_metrics' => 'Métricas del Servidor',                               // Sección métricas servidor
    'application_metrics' => 'Métricas de la Aplicación',                      // Sección métricas aplicación
    'performance_metrics' => 'Métricas de Rendimiento',                        // Sección métricas rendimiento
    'queue_metrics' => 'Métricas de Colas',                                    // Sección métricas colas trabajo
    'cache_metrics' => 'Métricas de Caché',                                    // Sección métricas caché sistema
    
    // Acciones
    'view_pulse_stats' => 'Ver Estadísticas del Servidor (Pulse)',            // Enlace estadísticas Pulse
    'refresh' => 'Actualizar',                                                 // Botón actualizar datos
    'view_details' => 'Ver Detalles',                                          // Enlace ver detalles métrica
    'time_period' => 'Período de Tiempo',                                      // Selector período temporal
    
    // Métricas
    'requests_per_second' => 'Solicitudes por Segundo',                        // Métrica RPS
    'average_response_time' => 'Tiempo de Respuesta Promedio',                 // Métrica tiempo respuesta
    'memory_usage' => 'Uso de Memoria',                                        // Métrica memoria RAM
    'cpu_usage' => 'Uso de CPU',                                               // Métrica procesador
    'disk_usage' => 'Uso de Disco',                                            // Métrica almacenamiento
    'active_users' => 'Usuarios Activos',                                      // Métrica usuarios conectados
    'failed_jobs' => 'Trabajos Fallidos',                                      // Métrica trabajos con error
    'queue_length' => 'Longitud de la Cola',                                   // Métrica tamaño cola trabajos
    'cache_hits' => 'Aciertos de Caché',                                       // Métrica hits caché
    'cache_misses' => 'Fallos de Caché',                                       // Métrica misses caché
    
    // Estados
    'status' => 'Estado',                                                      // Etiqueta estado sistema
    'healthy' => 'Saludable',                                                  // Estado sistema saludable
    'warning' => 'Advertencia',                                                // Estado advertencia sistema
    'critical' => 'Crítico',                                                   // Estado crítico sistema
    'unknown' => 'Desconocido',                                                // Estado desconocido sistema
    
    // Tiempo
    'last_minute' => 'Último Minuto',                                          // Período último minuto
    'last_5_minutes' => 'Últimos 5 Minutos',                                   // Período últimos 5 minutos
    'last_15_minutes' => 'Últimos 15 Minutos',                                 // Período últimos 15 minutos
    'last_hour' => 'Última Hora',                                              // Período última hora
    'last_24_hours' => 'Últimas 24 Horas',                                     // Período últimas 24 horas
    'custom_range' => 'Rango Personalizado',                                   // Período personalizado usuario
]; 