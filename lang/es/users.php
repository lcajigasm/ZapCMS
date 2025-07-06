<?php

/**
 * Archivo de Traducciones de Gestión de Usuarios - Español
 * 
 * Este archivo contiene todas las traducciones en español para la
 * gestión de usuarios del CMS ZapCMS. Incluye textos para la
 * administración de cuentas, roles, permisos y todas las
 * funcionalidades relacionadas con usuarios del sistema.
 * 
 * Funcionalidades cubiertas:
 * - Gestión completa de usuarios (crear, editar, eliminar)
 * - Sistema de roles y permisos
 * - Estados de usuario y moderación
 * - Formularios de registro y edición
 * - Mensajes de confirmación y validación
 * - Comunicaciones por email a usuarios
 * - Configuración de seguridad de cuentas
 * 
 * Características técnicas:
 * - Formularios completos con validación
 * - Sistema de roles jerárquico
 * - Estados de usuario para moderación
 * - Mensajes de feedback contextuales
 * - Integración con sistema de emails
 * - Validaciones de seguridad
 * 
 * Secciones principales:
 * - Gestión general: Búsqueda, listado, acciones básicas
 * - Columnas: Estructura de datos mostrados
 * - Formularios: Campos y validaciones
 * - Mensajes: Feedback y notificaciones
 * - Roles: Sistema de permisos
 * - Estados: Moderación y control de acceso
 * 
 * Casos de uso:
 * - Panel de administración de usuarios
 * - Formularios de registro y edición
 * - Sistema de moderación y control
 * - Gestión de roles y permisos
 * - Comunicaciones automáticas
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Gestión general de usuarios del sistema
    'management' => 'Gestión de Usuarios',                                      // Título principal gestión
    'search_placeholder' => 'Buscar por nombre o email...',                     // Placeholder búsqueda usuarios
    'create_user' => 'Crear usuario',                                           // Botón crear nuevo usuario
    'edit_user' => 'Editar usuario',                                            // Acción editar usuario existente
    'update_user' => 'Actualizar usuario',                                      // Botón actualizar datos usuario
    'delete_user' => 'Eliminar usuario',                                        // Acción eliminar usuario
    'delete_confirmation' => '¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.', // Confirmación eliminación
    'no_users_found' => 'No se encontraron usuarios.',                          // Mensaje sin resultados búsqueda
    
    // Columnas de la tabla de usuarios en el listado
    'columns' => [
        'id' => 'ID',                                                           // Columna identificador único
        'name' => 'Nombre',                                                     // Columna nombre completo
        'email' => 'Email',                                                     // Columna dirección email
        'admin' => 'Administrador',                                             // Columna indicador admin
        'created_at' => 'Creación',                                             // Columna fecha creación
        'updated_at' => 'Modificación',                                         // Columna última modificación
        'actions' => 'Acciones',                                                // Columna botones acción
        'roles' => 'Roles',                                                     // Columna roles asignados
        'permissions' => 'Permisos',                                            // Columna permisos específicos
        'status' => 'Estado',                                                   // Columna estado cuenta
        'last_login' => 'Último acceso',                                        // Columna último login
    ],
    
    // Formularios de creación y edición de usuarios
    'form' => [
        'name_label' => 'Nombre',                                               // Etiqueta campo nombre
        'name_placeholder' => 'Ingrese el nombre del usuario',                  // Placeholder campo nombre
        'email_label' => 'Correo electrónico',                                  // Etiqueta campo email
        'email_placeholder' => 'Ingrese el correo electrónico',                 // Placeholder campo email
        'password_label' => 'Contraseña',                                       // Etiqueta campo contraseña
        'password_placeholder' => 'Ingrese la contraseña',                      // Placeholder campo contraseña
        'password_confirmation_label' => 'Confirmar contraseña',                // Etiqueta confirmación contraseña
        'password_confirmation_placeholder' => 'Confirme la contraseña',        // Placeholder confirmación
        'admin_label' => 'Es administrador',                                    // Etiqueta checkbox admin
        'admin_help' => 'Los administradores tienen acceso completo al sistema', // Ayuda checkbox admin
        'current_password_label' => 'Contraseña actual',                        // Etiqueta contraseña actual
        'current_password_placeholder' => 'Ingrese su contraseña actual',       // Placeholder contraseña actual
        'new_password_label' => 'Nueva contraseña',                             // Etiqueta nueva contraseña
        'new_password_placeholder' => 'Ingrese la nueva contraseña',            // Placeholder nueva contraseña
        'required_fields' => 'Los campos marcados con * son obligatorios',     // Nota campos obligatorios
    ],
    
    // Mensajes de resultado y feedback al usuario
    'messages' => [
        'created' => 'Usuario creado correctamente',                            // Mensaje éxito creación
        'updated' => 'Usuario actualizado correctamente',                       // Mensaje éxito actualización
        'deleted' => 'Usuario eliminado correctamente',                         // Mensaje éxito eliminación
        'cannot_delete_self' => 'No puedes eliminar tu propio usuario',        // Error auto-eliminación
        'cannot_change_own_admin' => 'No puedes cambiar tu propio estado de administrador', // Error auto-modificación admin
        'password_changed' => 'Contraseña cambiada correctamente',              // Mensaje éxito cambio contraseña
        'invalid_current_password' => 'La contraseña actual es incorrecta',     // Error contraseña incorrecta
    ],
    
    // Sistema de roles y jerarquía de permisos
    'roles' => [
        'admin' => 'Administrador',                                             // Rol administrador completo
        'editor' => 'Editor',                                                   // Rol editor contenido
        'author' => 'Autor',                                                    // Rol autor posts
        'contributor' => 'Colaborador',                                         // Rol colaborador limitado
        'user' => 'Usuario',                                                    // Rol usuario básico
    ],
    
    // Estados de usuario para moderación y control
    'status' => [
        'active' => 'Activo',                                                   // Estado cuenta activa
        'inactive' => 'Inactivo',                                               // Estado cuenta inactiva
        'banned' => 'Suspendido',                                               // Estado cuenta suspendida
        'pending' => 'Pendiente',                                               // Estado pendiente activación
    ],
    
    // Mensajes relacionados con comunicaciones por email
    'created_with_email' => 'Usuario creado correctamente. Se ha enviado un correo de bienvenida con instrucciones para establecer la contraseña.', // Mensaje creación con email
    'creation_error' => 'Ha ocurrido un error al crear el usuario. Por favor, inténtalo de nuevo.', // Mensaje error creación
];
