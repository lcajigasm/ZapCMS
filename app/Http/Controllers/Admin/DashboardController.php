<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador DashboardController - Gestiona el panel de administración principal
 * 
 * Este controlador maneja la página principal del panel de administración,
 * mostrando estadísticas generales del sistema y un resumen de la actividad
 * reciente. Proporciona una vista general del estado del CMS.
 * 
 * Funcionalidades principales:
 * - Estadísticas generales del sistema (usuarios, páginas, posts)
 * - Estadísticas personalizadas por usuario autenticado
 * - Lista de posts recientes para revisión rápida
 * - Dashboard responsivo y optimizado para administradores
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class DashboardController extends Controller
{
    /**
     * Muestra el dashboard administrativo con estadísticas generales.
     * 
     * Recopila y presenta las estadísticas más importantes del sistema,
     * incluyendo conteos totales de entidades y posts recientes.
     * Proporciona una vista general rápida del estado del CMS.
     *
     * @return \Illuminate\View\View Vista del dashboard con estadísticas y posts recientes
     */
    public function index()
    {
        // Recopilar estadísticas generales del sistema
        $stats = [
            'total_users' => User::count(),                                    // Total de usuarios registrados
            'total_pages' => Page::count(),                                    // Total de páginas estáticas
            'total_posts' => Post::count(),                                    // Total de posts del blog
            'your_posts' => Post::where('user_id', Auth::id())->count(),      // Posts del usuario actual
        ];
        
        // Obtener los posts más recientes para mostrar actividad reciente
        $recent_posts = Post::orderBy('published_at', 'desc')
                           ->limit(5)
                           ->get();
        
        // Retornar vista del dashboard con datos compilados
        return view('dashboard', [
            'stats' => $stats,
            'recent_posts' => $recent_posts
        ]);
    }
}
