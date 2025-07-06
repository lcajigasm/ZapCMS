<?php

/**
 * Archivo de Traducciones de Posts/Entradas - Español
 * 
 * Este archivo contiene todas las traducciones en español para la
 * gestión de posts y entradas del blog en el CMS ZapCMS. Incluye
 * textos para formularios de creación y edición, estados de publicación,
 * gestión de comentarios y todas las funcionalidades relacionadas
 * con el contenido del blog.
 * 
 * Funcionalidades cubiertas:
 * - Creación y edición de entradas del blog
 * - Gestión de estados de publicación (publicado/borrador)
 * - Control de comentarios (habilitado/deshabilitado)
 * - Formularios de contenido con campos completos
 * - Mensajes de confirmación y feedback
 * - Acciones de gestión de contenido
 * - Navegación y botones de acción
 * 
 * Características técnicas:
 * - Formularios completos de gestión de contenido
 * - Estados binarios para publicación y comentarios
 * - Mensajes de feedback contextuales
 * - Campos de metadatos (categorías, etiquetas)
 * - Botones de acción estándar
 * - Integración con sistema de comentarios
 * 
 * Secciones principales:
 * - Títulos y acciones de gestión
 * - Campos de formularios de contenido
 * - Estados de publicación y comentarios
 * - Mensajes de confirmación y éxito
 * - Botones de navegación y acción
 * 
 * Estados de contenido:
 * - Publicado: Visible en el sitio público
 * - Borrador: No visible, en desarrollo
 * - Comentarios habilitados: Permite interacción
 * - Comentarios deshabilitados: Sin interacción
 * 
 * Casos de uso:
 * - Gestión completa de contenido del blog
 * - Workflow de publicación de contenido
 * - Control de interacción con usuarios
 * - Administración de metadatos de contenido
 * - Navegación eficiente entre estados
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Títulos y acciones
    'create_post' => 'Crear entrada de blog',                                   // Título crear nueva entrada
    'edit_post' => 'Editar entrada de blog',                                    // Título editar entrada existente
    'update_post' => 'Actualizar entrada',                                      // Acción actualizar entrada
    'delete_post' => 'Eliminar entrada',                                        // Acción eliminar entrada
    'all_posts' => 'Todas las entradas',                                        // Título listado completo
    
    // Campos del formulario
    'title' => 'Título',                                                        // Campo título de la entrada
    'category' => 'Categoría',                                                  // Campo categoría de clasificación
    'tags' => 'Etiquetas',                                                      // Campo etiquetas de clasificación
    'content' => 'Contenido',                                                   // Campo contenido principal
    'publication_status' => 'Estado de publicación:',                          // Etiqueta estado publicación
    'comments_status' => 'Estado de comentarios:',                             // Etiqueta estado comentarios
    'published' => 'Publicado',                                                 // Estado contenido publicado
    'draft' => 'Borrador',                                                      // Estado contenido borrador
    'comments_enabled' => 'Comentarios habilitados',                           // Estado comentarios activos
    'comments_disabled' => 'Comentarios deshabilitados',                       // Estado comentarios inactivos
    
    // Mensajes
    'post_created' => 'Entrada creada correctamente.',                          // Confirmación creación exitosa
    'post_updated' => 'Entrada actualizada correctamente.',                     // Confirmación actualización exitosa
    'post_deleted' => 'Entrada eliminada correctamente.',                       // Confirmación eliminación exitosa
    'comments_now_enabled' => 'Comentarios habilitados.',                      // Confirmación activación comentarios
    'comments_now_disabled' => 'Comentarios deshabilitados.',                  // Confirmación desactivación comentarios
    
    // Botones
    'create' => 'Crear',                                                        // Botón crear nueva entrada
    'update' => 'Actualizar',                                                   // Botón actualizar entrada
    'cancel' => 'Cancelar',                                                     // Botón cancelar operación
];
