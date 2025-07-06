<?php

namespace App\Http\Controllers;

use App\Models\Page; // Importar el modelo Page
use Illuminate\Http\Request;

/**
 * Controlador PageController - Gestión de páginas estáticas del frontend público
 * 
 * Este controlador maneja la visualización de páginas estáticas en el frontend
 * público del sitio web. Incluye la gestión de la página de inicio configurable
 * y la visualización de páginas individuales con tracking de visitas y SEO.
 * 
 * Funcionalidades principales:
 * - Página de inicio configurable desde el panel de administración
 * - Visualización de páginas estáticas con URLs amigables (slugs)
 * - Tracking automático de visitas para analíticas
 * - Optimización SEO con meta descripciones automáticas
 * - Fallback a página de inicio por defecto si no hay página configurada
 * - Exclusión de tracking para administradores y entornos de testing
 * - Layout raw para contenido HTML personalizado
 * - Route model binding para resolución automática de páginas
 * 
 * @package App\Http\Controllers
 * @author Luis Cajigas
 * @version 1.0
 */
class PageController extends Controller
{
    /**
     * Muestra la página marcada como inicio o la vista de inicio predeterminada.
     * 
     * Busca la página configurada como página de inicio en el sistema y la muestra.
     * Si no existe ninguna página configurada como inicio, muestra una vista
     * predeterminada. Registra la visita para analíticas y prepara metadatos SEO.
     *
     * @param Request $request Objeto de solicitud HTTP con información del visitante
     * @return \Illuminate\Contracts\View\View Vista de la página de inicio o vista predeterminada
     */
    public function homepage(Request $request)
    {
        // Buscar la página marcada como página de inicio
        $homepage = Page::where('is_homepage', true)->first();

        if ($homepage) {
                    // Registrar visita para analíticas (excluir admins y entorno de testing)
        if (method_exists($homepage, 'visits') && !($request->user() && $request->user()->is_admin) && !app()->environment('testing')) {
            $homepage->visits()->create([
                'ip_address' => $request->ip(),           // IP del visitante para geolocalización
                'user_agent' => $request->userAgent(),   // User agent para análisis de dispositivos
                'user_id' => $request->user()?->id,      // ID del usuario si está autenticado
                'url' => $request->fullUrl(),            // URL completa visitada
                'visited_at' => now(),                   // Timestamp de la visita
            ]);
        }
            
            // Renderizar la vista con layout raw para contenido personalizado
            return view('page.raw_content', [
                'page' => $homepage,                                    // Página de inicio configurada
                'model' => $homepage,                                   // Modelo para componentes SEO reutilizables
                'metaDescription' => $homepage->generateMetaDescription() // Meta descripción automática para SEO
            ]);
        } else {
            // Fallback: mostrar vista de inicio predeterminada si no hay página configurada
            return view('default-homepage');
        }
    }

    /**
     * Muestra una página pública específica basada en su slug.
     * 
     * Visualiza una página estática individual utilizando route model binding
     * para resolver automáticamente la página por su slug. Registra la visita
     * para analíticas y prepara los metadatos SEO necesarios.
     *
     * @param Request $request Objeto de solicitud HTTP con información del visitante
     * @param Page $page Instancia de la página a mostrar (inyección automática via route model binding)
     * @return \Illuminate\Contracts\View\View Vista de la página con layout raw y metadatos SEO
     */
    public function show(Request $request, Page $page)
    {
        // Registrar visita para analíticas (excluir admins y entorno de testing)
        if (method_exists($page, 'visits') && !($request->user() && $request->user()->is_admin) && !app()->environment('testing')) {
            $page->visits()->create([
                'ip_address' => $request->ip(),           // IP del visitante para geolocalización
                'user_agent' => $request->userAgent(),   // User agent para análisis de dispositivos
                'user_id' => $request->user()?->id,      // ID del usuario si está autenticado
                'url' => $request->fullUrl(),            // URL completa visitada
                'visited_at' => now(),                   // Timestamp de la visita
            ]);
        }
        
        // Renderizar la vista con layout raw para contenido HTML personalizado
        return view('page.raw_content', [
            'page' => $page,                                    // Página solicitada con contenido completo
            'model' => $page,                                   // Modelo para componentes SEO reutilizables
            'metaDescription' => $page->generateMetaDescription() // Meta descripción automática para SEO
        ]);
    }
}
