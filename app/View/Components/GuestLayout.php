<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Componente GuestLayout - Layout para visitantes y usuarios no autenticados
 * 
 * Este componente proporciona la estructura específica para páginas de
 * acceso público y usuarios no autenticados. Incluye elementos optimizados
 * para conversión, navegación simplificada y formularios de autenticación
 * con diseño enfocado en la experiencia de usuario.
 * 
 * Funcionalidades principales:
 * - Estructura optimizada para usuarios no autenticados
 * - Navegación simplificada y enfocada
 * - Formularios de autenticación y registro
 * - Páginas de recuperación de contraseña
 * - Landing pages y páginas de marketing
 * - Diseño optimizado para conversión
 * 
 * Características técnicas:
 * - Extiende Component de Laravel para reutilización
 * - Diseño minimalista y enfocado
 * - Compatible con formularios de autenticación
 * - Responsive design para todos los dispositivos
 * - Optimizado para velocidad de carga
 * - SEO optimizado para páginas públicas
 * 
 * Elementos incluidos:
 * - Header simplificado con branding
 * - Navegación mínima para visitantes
 * - Área de contenido principal centrada
 * - Formularios de autenticación estilizados
 * - Footer con enlaces esenciales
 * - Scripts y estilos optimizados para guests
 * - Elementos de confianza y seguridad
 * 
 * Casos de uso:
 * - Páginas de inicio de sesión y registro
 * - Formularios de recuperación de contraseña
 * - Páginas de verificación de email
 * - Landing pages de marketing
 * - Páginas de error para usuarios no autenticados
 * - Formularios de contacto público
 * - Páginas de términos y privacidad
 * 
 * @package App\View\Components
 * @author Luis Cajigas
 * @version 1.0
 */
class GuestLayout extends Component
{
    /**
     * Renderiza la vista del layout para visitantes.
     * 
     * Retorna la vista específica para usuarios no autenticados que
     * incluye una estructura simplificada, navegación mínima y elementos
     * optimizados para la experiencia de visitantes y procesos de
     * autenticación.
     * 
     * La vista incluye:
     * - Estructura HTML limpia y semántica
     * - Header con branding y navegación básica
     * - Área de contenido centrada y enfocada
     * - Formularios estilizados para autenticación
     * - Footer con enlaces esenciales y legales
     * - Elementos de confianza y credibilidad
     * - Optimizaciones para velocidad y conversión
     * 
     * @return View Vista del layout para visitantes (layouts.guest)
     */
    public function render(): View
    {
        // Renderizar la vista del layout para usuarios no autenticados
        // Incluye estructura simplificada y optimizada para conversión
        return view('layouts.guest');
    }
}
