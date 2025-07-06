<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\View;

/**
 * Controlador RobotsController - Generación dinámica de robots.txt para SEO
 * 
 * Este controlador genera dinámicamente el archivo robots.txt que instruye
 * a los crawlers de motores de búsqueda sobre qué partes del sitio pueden
 * o no pueden indexar. Es fundamental para el control de SEO y la protección
 * de áreas sensibles del sitio web.
 * 
 * Funcionalidades principales:
 * - Generación dinámica de robots.txt basada en el entorno de la aplicación
 * - Bloqueo automático de rutas administrativas para proteger el panel
 * - Configuración diferenciada entre entornos de desarrollo y producción
 * - Inclusión automática de la URL del sitemap para facilitar indexación
 * - Content-type apropiado (text/plain) para compatibilidad con crawlers
 * - Configuración flexible mediante variables de entorno
 * 
 * Comportamiento por entorno:
 * - Producción: Permite indexación general, bloquea solo rutas admin
 * - Desarrollo/Testing: Bloquea toda indexación para evitar contenido de prueba
 * - Siempre incluye referencia al sitemap.xml para crawlers autorizados
 * 
 * @package App\Http\Controllers
 * @author Luis Cajigas
 * @version 1.0
 */
class RobotsController extends Controller
{
    /**
     * Genera un robots.txt dinámico basado en la configuración del sitio y entorno.
     * 
     * Crea el contenido del archivo robots.txt de manera dinámica considerando
     * el entorno de la aplicación y las políticas de indexación. En producción
     * permite la indexación general bloqueando solo áreas administrativas,
     * mientras que en desarrollo bloquea toda indexación.
     *
     * @return \Illuminate\Http\Response Respuesta HTTP con contenido robots.txt y content-type apropiado
     */
    public function index()
    {
        // Configuración de políticas de indexación basada en entorno y seguridad
        $disallowAdmin = true;   // Siempre bloquear acceso a rutas administrativas por seguridad
        $disallowAll = app()->environment() !== 'production';  // Bloquear indexación completa en entornos no productivos
        
        // Generar contenido del robots.txt usando vista Blade para flexibilidad
        $content = View::make('robots', [
            'disallowAdmin' => $disallowAdmin,      // Controla bloqueo de rutas /admin/*
            'disallowAll' => $disallowAll,          // Controla bloqueo total del sitio
            'sitemap' => url('sitemap.xml')         // URL completa del sitemap para crawlers
        ]);
        
        // Crear respuesta HTTP con content-type text/plain requerido por estándar robots.txt
        $response = Response::make($content);
        $response->header('Content-Type', 'text/plain');
        
        return $response;
    }
}
