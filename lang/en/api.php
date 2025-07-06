<?php

/**
 * Archivo de Traducciones de API - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para el sistema
 * de API del ZapCMS. Incluye textos para documentación de API, gestión
 * de tokens, logs de actividad, mensajes de error y todas las funcionalidades
 * relacionadas con el sistema REST API.
 * 
 * Funcionalidades cubiertas:
 * - Documentación completa de REST API
 * - Gestión de tokens de autenticación
 * - Logs de actividad de API y monitoreo
 * - Mensajes de estado y códigos de respuesta
 * - Herramientas de exploración y testing
 * - Configuración de límites de velocidad
 * - Manejo de errores y excepciones
 * - Métricas de uso y analíticas
 * - Configuración de seguridad
 * - Integración de SDK y librerías
 * 
 * Características técnicas:
 * - Estructura organizada por secciones funcionales
 * - Terminología técnica precisa en inglés
 * - Mensajes de error contextuales
 * - Documentación de endpoints y métodos
 * - Códigos de estado HTTP localizados
 * - Textos de interfaz de administración
 * - Etiquetas y campos de formularios
 * 
 * Secciones principales:
 * - Títulos generales y secciones de API
 * - Acciones de interfaz y botones
 * - Campos de formularios y etiquetas
 * - Mensajes de error y validación
 * - Códigos de estado y respuestas
 * - Configuración y administración
 * - Métricas de uso y reportes
 * - Documentación técnica
 * 
 * Terminología especializada:
 * - API: Application Programming Interface
 * - Endpoint: Punto de acceso de API
 * - Token: Token de autenticación
 * - Rate Limit: Limitación de velocidad de peticiones
 * - SDK: Software Development Kit
 * - CRUD: Create, Read, Update, Delete
 * - REST: Representational State Transfer
 * 
 * Casos de uso:
 * - Documentación completa de API en inglés
 * - Interfaz de administración de tokens localizada
 * - Mensajes de error comprensibles para desarrolladores
 * - Herramientas de debugging y monitoreo
 * - Configuración de seguridad y límites
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Titles and general sections
    'logs_title' => 'API Call Logs',                                           // Título principal de logs de API
    'activity_log' => 'API Activity Log',                                      // Sección de log de actividad
    'request_history' => 'API Request History',                                // Sección de historial de peticiones
    'tokens_title' => 'API Tokens',                                            // Título de gestión de tokens
    'management' => 'API Management',                                          // Gestión general de API
    
    // Fields and labels
    'method' => 'Method',                                                       // Campo de método HTTP
    'status_code' => 'Status Code',                                            // Campo de código de estado HTTP
    'timestamp' => 'Timestamp',                                                // Campo de marca de tiempo
    'path' => 'Path',                                                          // Campo de ruta URL
    'endpoint' => 'Endpoint',                                                  // Campo de endpoint de API
    'status' => 'Status',                                                      // Campo de estado general
    'user_id' => 'User',                                                       // Campo de ID de usuario
    'ip' => 'IP Address',                                                      // Campo de dirección IP
    'date_from' => 'Date from',                                                // Filtro de fecha de inicio
    'date_to' => 'Date to',                                                    // Filtro de fecha de fin
    
    // Messages and actions
    'no_records' => 'No API log records match the applied filters.',           // Mensaje de sin registros
    'all' => 'All',                                                            // Opción mostrar todo
    'filter' => 'Filter',                                                      // Botón de filtrar
    'clear' => 'Clear',                                                        // Botón de limpiar filtros
    'error_fetching_logs' => 'An error occurred while fetching API logs. Please try again.', // Error al obtener logs
    'cannot_create_tokens_api_disabled' => 'Cannot create tokens while the API is disabled. Enable the API first.', // Error API deshabilitada
    'error_creating_token' => 'An error occurred while creating the API token. Please try again.', // Error creación de token
    'token_created' => 'API token created successfully',                       // Éxito creación de token
    'token_revoked' => 'API token revoked successfully',                       // Éxito revocación de token
    'settings_updated' => 'API settings updated successfully',                 // Éxito actualización configuración
    'filter_logs' => 'Filter logs',                                            // Acción filtrar logs
    'token_info' => 'This token will only be shown once. Store it in a secure location.', // Advertencia seguridad token
    'create_token' => 'Create new token',                                      // Botón crear token
    'user' => 'User',                                                          // Campo usuario
    'token_name' => 'Token name',                                              // Campo nombre de token
    'permissions' => 'Permissions',                                            // Campo permisos
    'read' => 'Read',                                                          // Permiso de lectura
    'write' => 'Write',                                                        // Permiso de escritura
    'delete' => 'Delete',                                                      // Permiso de eliminación
    'admin' => 'Admin',                                                        // Permiso de administrador
    'api_enabled' => 'API enabled',                                            // Estado API habilitada
    'api_disabled' => 'API disabled',                                          // Estado API deshabilitada
    'revoke_token' => 'Revoke token',                                          // Acción revocar token
    'token_created_at' => 'Created at',                                        // Fecha de creación de token
    'token_last_used' => 'Last used',                                          // Último uso de token
    'never_used' => 'Never used',                                              // Estado token nunca usado
];
