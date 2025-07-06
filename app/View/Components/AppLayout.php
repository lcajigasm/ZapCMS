<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Componente AppLayout - Layout principal para usuarios autenticados
 * 
 * Este componente proporciona la estructura base para todas las páginas
 * de la aplicación destinadas a usuarios autenticados. Incluye navegación
 * principal, menús de usuario, notificaciones y elementos comunes del
 * panel de administración y área de usuario.
 * 
 * Funcionalidades principales:
 * - Estructura base para páginas de usuarios autenticados
 * - Navegación principal con menús contextuales
 * - Barra de usuario con perfil y configuraciones
 * - Sistema de notificaciones y alertas
 * - Breadcrumbs y navegación secundaria
 * - Footer con información del sistema
 * 
 * Características técnicas:
 * - Extiende Component de Laravel para reutilización
 * - Integración con sistema de autenticación
 * - Compatible con middleware de autenticación
 * - Responsive design para todos los dispositivos
 * - Optimizado para rendimiento y usabilidad
 * - Soporte para temas y personalización
 * 
 * Elementos incluidos:
 * - Header con navegación principal
 * - Menú de usuario autenticado
 * - Área de notificaciones
 * - Sidebar de navegación (cuando aplique)
 * - Contenido principal dinámico
 * - Footer con información del sistema
 * - Scripts y estilos específicos de la aplicación
 * 
 * Casos de uso:
 * - Panel de administración del CMS
 * - Área de usuario y perfil
 * - Gestión de contenido (posts, páginas, comentarios)
 * - Configuraciones del sistema
 * - Dashboards y métricas
 * - Formularios de gestión y edición
 * 
 * @package App\View\Components
 * @author Luis Cajigas
 * @version 1.0
 */
class AppLayout extends Component
{
    /**
     * Renderiza la vista del layout principal de la aplicación.
     * 
     * Retorna la vista que proporciona la estructura base para todas
     * las páginas de usuarios autenticados, incluyendo navegación,
     * menús contextuales, área de contenido y elementos comunes
     * del panel de administración.
     * 
     * La vista incluye:
     * - Estructura HTML semántica y accesible
     * - Navegación principal con menús desplegables
     * - Barra de usuario con opciones de perfil
     * - Sistema de notificaciones en tiempo real
     * - Área de contenido principal flexible
     * - Footer con información del sistema y enlaces
     * - Integración con assets y recursos de la aplicación
     * 
     * @return View Vista del layout principal (layouts.app)
     */
    public function render(): View
    {
        // Renderizar la vista del layout principal para usuarios autenticados
        // Incluye navegación, menús y estructura base de la aplicación
        return view('layouts.app');
    }
}
