<?php

/**
 * Archivo de Traducciones de Posts/Entradas - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para la
 * gestión de posts y entradas del blog en el ZapCMS. Incluye
 * textos para formularios de creación y edición, estados de
 * publicación, gestión de comentarios y todas las funcionalidades
 * relacionadas con el contenido del blog.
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
 * - Navegación y botones de acción
 * 
 * Estados de contenido:
 * - Published: Visible en sitio público
 * - Draft: No visible, en desarrollo
 * - Comments enabled: Permite interacción
 * - Comments disabled: Sin interacción
 * 
 * Casos de uso:
 * - Gestión completa de contenido del blog
 * - Flujo de trabajo de publicación de contenido
 * - Control de interacción de usuarios
 * - Administración de metadatos de contenido
 * - Navegación eficiente entre estados
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Títulos y acciones
    'create_post' => 'Create Blog Post',                                        // Título crear nueva entrada
    'edit_post' => 'Edit Blog Post',                                            // Título editar entrada existente
    'update_post' => 'Update Post',                                             // Acción actualizar entrada
    'delete_post' => 'Delete Post',                                             // Acción eliminar entrada
    'all_posts' => 'All Posts',                                                 // Título listado completo
    
    // Campos del formulario
    'title' => 'Title',                                                         // Campo título entrada
    'category' => 'Category',                                                   // Campo categoría clasificación
    'tags' => 'Tags',                                                           // Campo etiquetas clasificación
    'content' => 'Content',                                                     // Campo contenido principal
    'publication_status' => 'Publication Status:',                             // Etiqueta estado publicación
    'comments_status' => 'Comments Status:',                                   // Etiqueta estado comentarios
    'published' => 'Published',                                                 // Estado contenido publicado
    'draft' => 'Draft',                                                         // Estado contenido borrador
    'comments_enabled' => 'Comments enabled',                                  // Estado comentarios activos
    'comments_disabled' => 'Comments disabled',                                // Estado comentarios inactivos
    
    // Mensajes
    'post_created' => 'Post created successfully.',                             // Confirmación creación exitosa
    'post_updated' => 'Post updated successfully.',                             // Confirmación actualización exitosa
    'post_deleted' => 'Post deleted successfully.',                             // Confirmación eliminación exitosa
    'comments_now_enabled' => 'Comments enabled.',                             // Confirmación activación comentarios
    'comments_now_disabled' => 'Comments disabled.',                           // Confirmación desactivación comentarios
    
    // Botones
    'create' => 'Create',                                                       // Botón crear nueva entrada
    'update' => 'Update',                                                       // Botón actualizar entrada
    'cancel' => 'Cancel',                                                       // Botón cancelar operación
];
