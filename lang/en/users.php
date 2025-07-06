<?php

/**
 * Archivo de Traducciones de Gestión de Usuarios - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para la gestión
 * de usuarios del ZapCMS. Incluye textos para administración de cuentas,
 * formularios de usuario, roles y permisos, estados de cuenta y todas
 * las funcionalidades relacionadas con la gestión de usuarios del sistema.
 * 
 * Funcionalidades cubiertas:
 * - Gestión completa de usuarios (crear, editar, eliminar)
 * - Formularios de registro y actualización de datos
 * - Sistema de roles y permisos de usuario
 * - Estados de cuenta (activo, inactivo, baneado, pendiente)
 * - Cambio de contraseñas y configuración de seguridad
 * - Mensajes de confirmación y validación
 * - Tabla de listado con columnas configurables
 * - Búsqueda y filtrado de usuarios
 * 
 * Características técnicas:
 * - Estructura organizada por secciones funcionales
 * - Formularios con validación y placeholders
 * - Sistema de roles jerárquico
 * - Mensajes contextuales de feedback
 * - Configuración de permisos granular
 * - Soporte para onboarding de usuarios
 * 
 * Secciones principales:
 * - management: Gestión general de usuarios
 * - columns: Columnas de tabla de usuarios
 * - form: Formularios de creación y edición
 * - messages: Mensajes de resultado y feedback
 * - roles: Roles disponibles en el sistema
 * - status: Estados de cuenta de usuario
 * 
 * Roles del sistema:
 * - Administrator: Acceso completo al sistema
 * - Editor: Gestión de contenido y moderación
 * - Author: Creación y edición de contenido propio
 * - Contributor: Contribución de contenido para revisión
 * - User: Usuario básico con permisos limitados
 * 
 * Estados de usuario:
 * - Active: Usuario activo y funcional
 * - Inactive: Usuario desactivado temporalmente
 * - Banned: Usuario baneado por violaciones
 * - Pending: Usuario pendiente de activación
 * 
 * Casos de uso:
 * - Administración completa de usuarios del sistema
 * - Onboarding y configuración inicial de usuarios
 * - Gestión de roles y permisos de acceso
 * - Moderación y control de cuentas de usuario
 * - Configuración de seguridad y contraseñas
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // User management
    'management' => 'User Management',
    'search_placeholder' => 'Search by name or email...',
    'create_user' => 'Create user',
    'edit_user' => 'Edit user',
    'update_user' => 'Update user',
    'delete_user' => 'Delete user',
    'delete_confirmation' => 'Are you sure you want to delete this user? This action cannot be undone.',
    'no_users_found' => 'No users found.',
    
    // User table columns
    'columns' => [
        'id' => 'ID',
        'name' => 'Name',
        'email' => 'Email',
        'admin' => 'Administrator',
        'created_at' => 'Created',
        'updated_at' => 'Updated',
        'actions' => 'Actions',
        'roles' => 'Roles',
        'permissions' => 'Permissions',
        'status' => 'Status',
        'last_login' => 'Last login',
    ],
    
    // User forms
    'form' => [
        'name_label' => 'Name',
        'name_placeholder' => 'Enter user name',
        'email_label' => 'Email address',
        'email_placeholder' => 'Enter email address',
        'password_label' => 'Password',
        'password_placeholder' => 'Enter password',
        'password_confirmation_label' => 'Confirm password',
        'password_confirmation_placeholder' => 'Confirm password',
        'admin_label' => 'Is administrator',
        'admin_help' => 'Administrators have full access to the system',
        'current_password_label' => 'Current password',
        'current_password_placeholder' => 'Enter your current password',
        'new_password_label' => 'New password',
        'new_password_placeholder' => 'Enter new password',
        'required_fields' => 'Fields marked with * are required',
    ],
    
    // Result messages
    'messages' => [
        'created' => 'User created successfully',
        'updated' => 'User updated successfully',
        'deleted' => 'User deleted successfully',
        'cannot_delete_self' => 'You cannot delete your own user account',
        'cannot_change_own_admin' => 'You cannot change your own administrator status',
        'password_changed' => 'Password changed successfully',
        'invalid_current_password' => 'Current password is incorrect',
    ],
    
    // Roles and permissions
    'roles' => [
        'admin' => 'Administrator',
        'editor' => 'Editor',
        'author' => 'Author',
        'contributor' => 'Contributor',
        'user' => 'User',
    ],
    
    // User statuses
    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'banned' => 'Banned',
        'pending' => 'Pending',
    ],
    
    // Welcome password messages
    'created_with_email' => 'User created successfully. A welcome email with password setup instructions has been sent.',
    'creation_error' => 'An error occurred while creating the user. Please try again.',
];
