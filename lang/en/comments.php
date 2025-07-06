<?php

/**
 * Archivo de Traducciones del Sistema de Comentarios - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para el sistema
 * de comentarios del ZapCMS. Incluye textos para la funcionalidad frontend
 * de comentarios, moderación administrativa, gestión de estados y todas
 * las características del sistema de interacción de usuarios.
 * 
 * Funcionalidades cubiertas:
 * - Sistema de comentarios frontend público
 * - Panel de moderación y administración
 * - Estados de comentarios (pendiente, aprobado, rechazado, spam)
 * - Acciones masivas y filtros de búsqueda
 * - Sistema de respuestas e hilos de conversación
 * - Información técnica y de moderación
 * - Configuración habilitar/deshabilitar
 * 
 * Características técnicas:
 * - Moderación completa con múltiples estados
 * - Sistema de respuestas anidadas
 * - Información de auditoría (IP, user agent, fechas)
 * - Acciones masivas para eficiencia administrativa
 * - Filtros avanzados y búsqueda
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
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Comments functionality (frontend)
    'comments_disabled' => 'Comments are disabled for this post.',             // Mensaje comentarios deshabilitados
    'comment_sent' => 'Comment submitted successfully.',                       // Confirmación envío de comentario
    'comment_published' => 'Comment published. Thank you for your contribution!', // Confirmación publicación inmediata
    'comment_awaiting_moderation' => 'Comment submitted and awaiting moderation. Thank you for your contribution!', // Confirmación pendiente moderación
    'comment_deleted' => 'Comment deleted.',                                   // Confirmación eliminación
    'enable_comments' => 'Enable comments',                                    // Acción habilitar comentarios
    'disable_comments' => 'Disable comments',                                  // Acción deshabilitar comentarios
    'comments_status' => 'Comments status',                                    // Etiqueta estado comentarios
    'no_comments' => 'No comments yet',                                        // Mensaje sin comentarios
    'add_comment' => 'Add a comment',                                          // Botón agregar comentario
    'your_comment' => 'Your comment',                                          // Etiqueta campo comentario
    'submit_comment' => 'Submit comment',                                      // Botón enviar comentario
    'comments_section' => 'Comments',                                          // Título sección comentarios
    'commented_on' => 'commented on',                                          // Texto fecha comentario
    
    // Comments administration
    'comment_management' => 'Comment Management',                              // Título panel administración
    'edit_comment' => 'Edit Comment',                                          // Acción editar comentario
    'view_comment' => 'View Comment',                                          // Acción ver detalles comentario
    'update_comment' => 'Update Comment',                                      // Botón actualizar comentario
    'comment_updated' => 'Comment updated successfully.',                      // Mensaje éxito actualización
    'comment_created' => 'Comment created successfully.',                      // Mensaje éxito creación
    'comment_approved' => 'Comment approved successfully.',                    // Mensaje éxito aprobación
    'comment_rejected' => 'Comment rejected successfully.',                    // Mensaje éxito rechazo
    'comment_marked_spam' => 'Comment marked as spam.',                        // Mensaje marcado spam
    'delete_comment_confirm' => 'Are you sure you want to delete this comment?', // Confirmación eliminación individual
    'delete_comments_confirm' => 'Are you sure you want to delete :count comments?', // Confirmación eliminación múltiple
    'filter' => 'Filter',                                                      // Botón aplicar filtros
    'clear' => 'Clear',                                                        // Botón limpiar filtros
    'all' => 'All',                                                            // Opción mostrar todo
    'bulk_actions' => 'Bulk Actions',                                          // Sección acciones masivas
    'apply' => 'Apply',                                                        // Botón aplicar acciones
    'search_comments' => 'Search comments...',                                 // Placeholder búsqueda
    'status_label' => 'Status:',                                               // Etiqueta filtro estado
    'search_label' => 'Search:',                                               // Etiqueta campo búsqueda
    'author' => 'Author',                                                      // Columna autor
    'comment' => 'Comment',                                                    // Columna contenido comentario
    'post' => 'Post',                                                          // Columna post relacionado
    'status' => 'Status',                                                      // Columna estado
    'date' => 'Date',                                                          // Columna fecha
    'actions' => 'Actions',                                                    // Columna acciones
    'no_comments_found' => 'No comments found.',                               // Mensaje sin resultados
    'back_to_list' => 'Back to List',                                          // Enlace volver al listado
    'approve' => 'Approve',                                                    // Acción aprobar comentario
    'reject' => 'Reject',                                                      // Acción rechazar comentario
    'mark_as_spam' => 'Mark as Spam',                                          // Acción marcar como spam
    'delete' => 'Delete',                                                      // Acción eliminar comentario
    'comment_information' => 'Comment Information',                            // Sección información general
    'comment_content' => 'Comment Content',                                    // Sección contenido comentario
    'created_at' => 'Created At',                                              // Etiqueta fecha creación
    'approved_at' => 'Approved At',                                            // Etiqueta fecha aprobación
    'approved_by' => 'Approved By',                                            // Etiqueta moderador aprobación
    'rejected_at' => 'Rejected At',                                            // Etiqueta fecha rechazo
    'rejected_by' => 'Rejected By',                                            // Etiqueta moderador rechazo
    'no_actions_available' => 'No actions available',                         // Mensaje cuando no hay acciones para usuarios no admin
    'ip_address' => 'IP Address',                                              // Etiqueta dirección IP autor
    'user_agent' => 'User Agent',                                              // Etiqueta navegador autor
    'moderation_actions' => 'Moderation Actions',                              // Sección acciones moderación
    'replies' => 'Replies',                                                    // Sección respuestas comentario
    'edit_reply' => 'Edit Reply',                                              // Acción editar respuesta
    'reply_to_another_comment' => 'Reply to another comment',                  // Indicador respuesta anidada
    'posted_on' => 'Posted on',                                                // Etiqueta post relacionado
    'pending' => 'Pending',                                                    // Estado pendiente moderación
    'approved' => 'Approved',                                                  // Estado aprobado visible
    'rejected' => 'Rejected',                                                  // Estado rechazado oculto
    'spam' => 'Spam',                                                          // Estado marcado spam
    'name' => 'Name',                                                          // Campo nombre autor
    'email' => 'Email',                                                        // Campo email autor
    'content' => 'Content',                                                    // Campo contenido comentario
];
