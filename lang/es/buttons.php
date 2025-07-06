<?php

/**
 * Archivo de Traducciones de Botones - Español
 * 
 * Este archivo contiene todas las traducciones en español para los botones
 * y elementos de acción del CMS ZapCMS. Incluye textos para botones comunes,
 * acciones específicas de la aplicación, elementos de interfaz de usuario
 * y todas las etiquetas de botones utilizadas en el sistema.
 * 
 * Funcionalidades cubiertas:
 * - Acciones comunes de CRUD (Crear, Leer, Actualizar, Eliminar)
 * - Botones de navegación y control de flujo
 * - Acciones específicas del CMS (publicar, moderar, etc.)
 * - Botones de administración del sistema
 * - Elementos de interfaz de usuario interactivos
 * - Acciones de API y tokens
 * - Operaciones de mantenimiento y administración
 * - Botones de confirmación y cancelación
 * 
 * Características técnicas:
 * - Textos concisos y descriptivos para botones
 * - Terminología consistente en toda la aplicación
 * - Verbos de acción claros y directos
 * - Soporte para diferentes contextos de uso
 * - Compatibilidad con componentes de UI
 * - Accesibilidad y usabilidad mejorada
 * 
 * Categorías de botones:
 * - Acciones comunes: Guardar, editar, eliminar, etc.
 * - Navegación: Volver, siguiente, anterior
 * - Publicación: Publicar, despublicar, programar
 * - Administración: Backup, caché, logs
 * - API: Tokens, claves, autenticación
 * - Filtros: Aplicar, limpiar, buscar
 * - Confirmación: Aceptar, rechazar, confirmar
 * 
 * Convenciones de nomenclatura:
 * - Verbos en infinitivo para acciones
 * - Textos cortos y descriptivos
 * - Consistencia con patrones de UI
 * - Claridad sobre la acción a realizar
 * 
 * Casos de uso:
 * - Interfaz de usuario completamente en español
 * - Botones contextuales y descriptivos
 * - Acciones administrativas claras
 * - Navegación intuitiva para usuarios
 * - Confirmaciones y validaciones comprensibles
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Acciones comunes
    'save' => 'Guardar',                                                       // Acción guardar genérica
    'save_changes' => 'Guardar cambios',                                       // Guardar modificaciones
    'update' => 'Actualizar',                                                  // Acción actualizar
    'cancel' => 'Cancelar',                                                    // Cancelar operación
    'edit' => 'Editar',                                                        // Acción editar
    'delete' => 'Eliminar',                                                    // Acción eliminar
    'create' => 'Crear',                                                       // Acción crear
    'send' => 'Enviar',                                                        // Enviar formulario
    'submit' => 'Enviar',                                                      // Enviar datos
    'view' => 'Ver',                                                           // Ver elemento
    'close' => 'Cerrar',                                                       // Cerrar modal/ventana
    'search' => 'Buscar',                                                      // Acción buscar
    'apply' => 'Aplicar',                                                      // Aplicar cambios
    'reset' => 'Restablecer',                                                  // Restablecer valores
    'confirm' => 'Confirmar',                                                  // Confirmar acción
    'filter' => 'Filtrar',                                                     // Aplicar filtros
    'clear' => 'Limpiar',                                                      // Limpiar campos
    'add' => 'Añadir',                                                         // Añadir elemento
    'remove' => 'Quitar',                                                      // Quitar elemento
    'back' => 'Volver',                                                        // Navegación atrás
    'next' => 'Siguiente',                                                     // Navegación siguiente
    'previous' => 'Anterior',                                                  // Navegación anterior
    'accept' => 'Aceptar',                                                     // Aceptar propuesta
    'reject' => 'Rechazar',                                                    // Rechazar propuesta
    'publish' => 'Publicar',                                                   // Publicar contenido
    'unpublish' => 'Despublicar',                                              // Despublicar contenido
    'approve' => 'Aprobar',                                                    // Aprobar elemento
    'deny' => 'Denegar',                                                       // Denegar solicitud
    'activate' => 'Activar',                                                   // Activar función
    'deactivate' => 'Desactivar',                                              // Desactivar función
    'enable' => 'Habilitar',                                                   // Habilitar opción
    'disable' => 'Deshabilitar',                                               // Deshabilitar opción
    'export' => 'Exportar',                                                    // Exportar datos
    'import' => 'Importar',                                                    // Importar datos
    'download' => 'Descargar',                                                 // Descargar archivo
    'upload' => 'Subir',                                                       // Subir archivo
    'preview' => 'Vista previa',                                               // Vista previa contenido
    'refresh' => 'Actualizar',                                                 // Refrescar página/datos
    
    // Acciones específicas de la aplicación
    'create_user' => 'Crear usuario',                                          // Crear nuevo usuario
    'delete_account' => 'Eliminar cuenta',                                     // Eliminar cuenta usuario
    'create_new_page' => 'Crear nueva página',                                // Crear página nueva
    'create_new_post' => 'Crear nueva entrada',                               // Crear entrada blog
    'set_as_homepage' => 'Página de inicio',                                  // Establecer como inicio
    'log_out' => 'Cerrar sesión',                                             // Cerrar sesión usuario
    'back_to_index' => 'Volver al índice',                                    // Volver al listado
    'create_page' => 'Crear página',                                          // Crear página
    'update_page' => 'Actualizar página',                                     // Actualizar página
    'add_comment' => 'Añadir comentario',                                     // Añadir comentario
    'save_draft' => 'Guardar borrador',                                       // Guardar como borrador
    'publish_now' => 'Publicar ahora',                                        // Publicar inmediatamente
    'schedule_publication' => 'Programar publicación',                        // Programar publicación
    'apply_filter' => 'Aplicar filtro',                                       // Aplicar filtro búsqueda
    'clear_filter' => 'Limpiar filtro',                                       // Limpiar filtros
    'view_details' => 'Ver detalles',                                         // Ver detalles elemento
    'view_report' => 'Ver informe',                                           // Ver informe generado
    'generate_report' => 'Generar informe',                                   // Generar nuevo informe
    
    // Botones de la interfaz de usuario
    'confirm_deletion' => 'Confirmar eliminación',                            // Confirmar borrado
    'cancel_operation' => 'Cancelar operación',                               // Cancelar operación
    'add_new' => 'Añadir nuevo',                                              // Añadir nuevo elemento
    'search_button' => 'Buscar',                                              // Botón de búsqueda
    'show_all' => 'Mostrar todo',                                             // Mostrar todos elementos
    'show_more' => 'Mostrar más',                                             // Mostrar más elementos
    
    // Botones específicos de API
    'create_token' => 'Crear token',                                          // Crear token API
    'revoke_token' => 'Revocar token',                                        // Revocar token API
    'regenerate_key' => 'Regenerar clave',                                    // Regenerar clave API
    
    // Botones de administración
    'run_backup' => 'Ejecutar copia de seguridad',                           // Ejecutar backup
    'restore_backup' => 'Restaurar copia',                                   // Restaurar backup
    'clear_cache' => 'Limpiar caché',                                         // Limpiar caché sistema
    'rebuild_index' => 'Reconstruir índice',                                 // Reconstruir índice búsqueda
    'flush_logs' => 'Vaciar registros',                                       // Vaciar logs sistema
]; 