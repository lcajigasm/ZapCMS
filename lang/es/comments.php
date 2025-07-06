<?php

/**
 * Archivo de Traducciones del Sistema de Comentarios - Español
 * 
 * Este archivo contiene todas las traducciones en español para el
 * sistema de comentarios del CMS ZapCMS. Incluye textos para la
 * funcionalidad de comentarios del frontend, moderación administrativa,
 * gestión de estados y todas las características del sistema de
 * interacción con usuarios.
 * 
 * Funcionalidades cubiertas:
 * - Sistema de comentarios del frontend público
 * - Panel de moderación y administración
 * - Estados de comentarios (pendiente, aprobado, rechazado, spam)
 * - Acciones masivas y filtros de búsqueda
 * - Sistema de respuestas y hilos de conversación
 * - Información técnica y de moderación
 * - Configuración de habilitación/deshabilitación
 * 
 * Características técnicas:
 * - Moderación completa con estados múltiples
 * - Sistema de respuestas anidadas
 * - Información de auditoría (IP, user agent, fechas)
 * - Acciones masivas para eficiencia administrativa
 * - Filtros y búsqueda avanzada
 * - Integración con sistema de usuarios
 * 
 * Secciones principales:
 * - Frontend: Interfaz pública de comentarios
 * - Administración: Panel de moderación
 * - Estados: Gestión de estados de comentarios
 * - Acciones: Operaciones de moderación
 * - Información: Datos técnicos y de auditoría
 * 
 * Estados de comentarios:
 * - Pendiente: Esperando moderación
 * - Aprobado: Visible públicamente
 * - Rechazado: No visible, rechazado por moderador
 * - Spam: Marcado como contenido no deseado
 * 
 * Casos de uso:
 * - Interacción pública en posts del blog
 * - Moderación de contenido generado por usuarios
 * - Gestión de spam y contenido inapropiado
 * - Sistema de respuestas y conversaciones
 * - Auditoría y seguimiento de actividad
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Funcionalidad de comentarios del frontend público
    'comments_disabled' => 'Los comentarios están deshabilitados en esta entrada.', // Mensaje comentarios deshabilitados
    'comment_sent' => 'Comentario enviado correctamente.',                      // Confirmación envío comentario
    'comment_published' => 'Comentario publicado. ¡Gracias por tu aportación!', // Confirmación publicación inmediata
    'comment_awaiting_moderation' => 'Comentario enviado y en espera de moderación. ¡Gracias por tu aportación!', // Confirmación pendiente moderación
    'comment_deleted' => 'Comentario eliminado.',                               // Confirmación eliminación
    'enable_comments' => 'Habilitar comentarios',                               // Acción habilitar comentarios
    'disable_comments' => 'Deshabilitar comentarios',                           // Acción deshabilitar comentarios
    'comments_status' => 'Estado de comentarios',                               // Etiqueta estado comentarios
    'no_comments' => 'Aún no hay comentarios',                                  // Mensaje sin comentarios
    'add_comment' => 'Añadir un comentario',                                    // Botón agregar comentario
    'your_comment' => 'Tu comentario',                                          // Etiqueta campo comentario
    'submit_comment' => 'Enviar comentario',                                    // Botón enviar comentario
    'comments_section' => 'Comentarios',                                        // Título sección comentarios
    'commented_on' => 'Comentó el',                                             // Texto fecha comentario
    
    // Administración y moderación de comentarios
    'comment_management' => 'Gestión de comentarios',                           // Título panel administración
    'edit_comment' => 'Editar comentario',                                      // Acción editar comentario
    'view_comment' => 'Ver comentario',                                         // Acción ver detalles comentario
    'update_comment' => 'Actualizar comentario',                                // Botón actualizar comentario
    'comment_updated' => 'Comentario actualizado correctamente.',               // Mensaje éxito actualización
    'comment_created' => 'Comentario creado correctamente.',                    // Mensaje éxito creación
    'comment_approved' => 'Comentario aprobado correctamente.',                 // Mensaje éxito aprobación
    'comment_rejected' => 'Comentario rechazado correctamente.',                // Mensaje éxito rechazo
    'comment_marked_spam' => 'Comentario marcado como spam.',                   // Mensaje marcado spam
    'delete_comment_confirm' => '¿Estás seguro de que deseas eliminar este comentario?', // Confirmación eliminar uno
    'delete_comments_confirm' => '¿Estás seguro de que deseas eliminar :count comentarios?', // Confirmación eliminar múltiples
    'filter' => 'Filtrar',                                                      // Botón aplicar filtros
    'clear' => 'Limpiar',                                                       // Botón limpiar filtros
    'all' => 'Todos',                                                           // Opción mostrar todos
    'bulk_actions' => 'Acciones masivas',                                       // Sección acciones masivas
    'apply' => 'Aplicar',                                                       // Botón aplicar acciones
    'search_comments' => 'Buscar comentarios...',                               // Placeholder búsqueda
    'status_label' => 'Estado:',                                                // Etiqueta filtro estado
    'search_label' => 'Buscar:',                                                // Etiqueta campo búsqueda
    'author' => 'Autor',                                                        // Columna autor comentario
    'comment' => 'Comentario',                                                  // Columna contenido comentario
    'post' => 'Entrada',                                                        // Columna post relacionado
    'status' => 'Estado',                                                       // Columna estado comentario
    'date' => 'Fecha',                                                          // Columna fecha comentario
    'actions' => 'Acciones',                                                    // Columna acciones disponibles
    'no_comments_found' => 'No se encontraron comentarios.',                    // Mensaje sin resultados
    'back_to_list' => 'Volver a la lista',                                      // Enlace volver listado
    'approve' => 'Aprobar',                                                     // Acción aprobar comentario
    'reject' => 'Rechazar',                                                     // Acción rechazar comentario
    'mark_as_spam' => 'Marcar como spam',                                       // Acción marcar spam
    'delete' => 'Eliminar',                                                     // Acción eliminar comentario
    'comment_information' => 'Información del comentario',                      // Sección información general
    'comment_content' => 'Contenido del comentario',                            // Sección contenido comentario
    'created_at' => 'Creado el',                                                // Etiqueta fecha creación
    'approved_at' => 'Aprobado el',                                             // Etiqueta fecha aprobación
    'approved_by' => 'Aprobado por',                                            // Etiqueta moderador aprobación
    'rejected_at' => 'Rechazado el',                                            // Etiqueta fecha rechazo
    'rejected_by' => 'Rechazado por',                                           // Etiqueta moderador rechazo
    'no_actions_available' => 'Sin acciones disponibles',                      // Mensaje cuando no hay acciones para usuarios no admin
    'ip_address' => 'Dirección IP',                                             // Etiqueta dirección IP autor
    'user_agent' => 'Agente de usuario',                                        // Etiqueta navegador autor
    'moderation_actions' => 'Acciones de moderación',                           // Sección acciones moderación
    'replies' => 'Respuestas',                                                  // Sección respuestas comentario
    'edit_reply' => 'Editar respuesta',                                         // Acción editar respuesta
    'reply_to_another_comment' => 'Respuesta a otro comentario',                // Indicador respuesta anidada
    'posted_on' => 'Publicado en',                                              // Etiqueta post relacionado
    'pending' => 'Pendiente',                                                   // Estado pendiente moderación
    'approved' => 'Aprobado',                                                   // Estado aprobado visible
    'rejected' => 'Rechazado',                                                  // Estado rechazado oculto
    'spam' => 'Spam',                                                           // Estado marcado spam
    'name' => 'Nombre',                                                         // Campo nombre autor
    'email' => 'Email',                                                         // Campo email autor
    'content' => 'Contenido',                                                   // Campo contenido comentario
];
