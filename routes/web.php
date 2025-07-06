<?php

/**
 * Archivo de Rutas Web - Configuración principal del routing del CMS
 * 
 * Este archivo define todas las rutas web del sistema CMS, organizadas por
 * funcionalidad y nivel de acceso. Incluye rutas públicas, de autenticación,
 * panel de administración, blog público y funcionalidades especiales como
 * SEO, métricas y gestión de API.
 * 
 * Estructura de rutas implementada:
 * - Rutas públicas: Homepage, páginas estáticas, blog
 * - Rutas de autenticación: Login, registro, 2FA
 * - Panel de administración: Dashboard, gestión de contenido
 * - Blog público: Posts, categorías, etiquetas, comentarios
 * - Funcionalidades SEO: Robots.txt, sitemap, análisis
 * - API y documentación: Swagger, tokens, logs
 * - Métricas y analytics: Visitas, estadísticas
 * 
 * Middleware aplicados:
 * - auth: Requiere autenticación
 * - 2fa: Requiere verificación de doble factor
 * - admin: Requiere permisos de administrador
 * - verified: Requiere email verificado
 * - RedirectOldSlugs: Redirecciona slugs antiguos
 * 
 * Características técnicas:
 * - Agrupación lógica con prefijos y nombres
 * - Protección por middleware en capas
 * - Resource controllers para operaciones CRUD
 * - Rutas dinámicas con parámetros
 * - Binding de modelos automático
 * - Exclusión selectiva de métodos
 * 
 * Casos de uso:
 * - Navegación pública del sitio web
 * - Gestión administrativa completa
 * - Autenticación y seguridad
 * - Blog y sistema de comentarios
 * - Optimización SEO automática
 * - API REST para integraciones
 * - Analytics y métricas de uso
 * 
 * @package Routes
 * @author Luis Cajigas
 * @version 1.0
 */

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Auth\Google2FAController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ApiManagementController;
use App\Http\Controllers\Admin\VisitMetricsController;
use App\Http\Controllers\Admin\DatabaseController;
use Illuminate\Support\Facades\Route;

/**
 * Rutas SEO y Funcionalidades Especiales
 * 
 * Rutas para funcionalidades SEO automáticas como robots.txt dinámico
 * y sitemap XML. Estas rutas son públicas y se generan dinámicamente
 * según el contenido del CMS para optimización en motores de búsqueda.
 */

// Robots.txt dinámico - Controla indexación de bots según entorno
Route::get('robots.txt', [RobotsController::class, 'index']);

// Sitemap XML dinámico - Mapa del sitio para motores de búsqueda
Route::get('sitemap.xml', [SitemapController::class, 'index']);

/**
 * Ruta Principal del Sitio
 * 
 * Ruta raíz que muestra la página marcada como inicio en el CMS.
 * Permite configurar dinámicamente qué página se muestra como homepage.
 */

// Ruta Raíz - Muestra la página marcada como inicio
Route::get('/', [PageController::class, 'homepage'])->name('homepage');

/**
 * Rutas de Autenticación de Doble Factor (2FA)
 * 
 * Sistema completo de autenticación de doble factor con Google Authenticator.
 * Incluye configuración, habilitación, deshabilitación y verificación.
 * Requiere autenticación básica pero no verificación 2FA.
 */

Route::middleware('auth')->group(function () {
    // Rutas para configuración y gestión de 2FA
    Route::get('/2fa/setup', [Google2FAController::class, 'setup'])->name('2fa.setup');
    Route::post('/2fa/enable', [Google2FAController::class, 'enable'])->name('2fa.enable');
    Route::get('/2fa/disable', [Google2FAController::class, 'showDisableForm'])->name('2fa.showDisableForm');
    Route::post('/2fa/disable', [Google2FAController::class, 'disable'])->name('2fa.disable');
    Route::get('/2fa/debug', [Google2FAController::class, 'debug'])->name('2fa.debug');
    Route::get('/2fa/emergency-disable', [Google2FAController::class, 'emergencyDisable'])->name('2fa.emergency-disable');
});

/**
 * Rutas de Verificación 2FA
 * 
 * Rutas específicas para el proceso de verificación de doble factor.
 * Requieren autenticación pero no verificación 2FA (para permitir el proceso).
 */

Route::middleware('auth')->group(function () {
    Route::get('/2fa/verify', [Google2FAController::class, 'verify'])->name('2fa.verify');
    Route::post('/2fa/validate', [Google2FAController::class, 'validate2FA'])->name('2fa.validate');
});

/**
 * Dashboard Principal
 * 
 * Ruta principal del dashboard que requiere autenticación completa
 * incluyendo verificación 2FA. Punto de entrada al panel de administración.
 */

// Ruta para Dashboard principal (necesaria para los tests)
Route::middleware(['auth', '2fa'])->get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

require __DIR__.'/auth.php';

/**
 * Panel de Administración
 * 
 * Conjunto completo de rutas para el panel de administración del CMS.
 * Organizadas por funcionalidad con diferentes niveles de acceso según
 * el rol del usuario (usuario autenticado vs administrador).
 */

Route::middleware(['auth', '2fa'])->prefix('admin')->name('admin.')->group(function () {
    
    /**
     * Dashboard Administrativo
     */
    
    // Dashboard / Índice de Admin con estadísticas generales
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->middleware('verified')->name('dashboard');
    
    /**
     * Gestión de Páginas (Usuarios Autenticados)
     * 
     * Rutas para gestión de páginas estáticas accesibles por cualquier usuario
     * autenticado. La autorización específica se maneja en el controlador.
     */
    
    // Rutas de PÁGINAS accesibles por usuarios autenticados (con autorización interna en controlador/vista)
    Route::resource('pages', AdminPageController::class);

    /**
     * Subida de Archivos
     */
    
    // Ruta para la subida de imágenes de TinyMCE
    Route::post('/upload-image', [App\Http\Controllers\Admin\UploadController::class, 'uploadImage'])->name('upload.image');

    /**
     * Rutas Exclusivas de Administrador
     * 
     * Funcionalidades que requieren permisos de administrador para acceder.
     * Incluye gestión de usuarios, configuraciones avanzadas y herramientas.
     */
    
    Route::middleware('admin')->group(function () {
        
        /**
         * Gestión de Usuarios
         */
        
        // Gestión completa de usuarios del sistema
        Route::resource('users', UserController::class);
        
        /**
         * Acciones Especiales de Páginas
         */
        
        // Acciones de Páginas solo para Admin
        Route::patch('pages/{page}/set-homepage', [AdminPageController::class, 'setHomepage'])->name('pages.setHomepage');

        /**
         * Sistema de Traducciones
         */
        
        // Gestión de archivos de traducción multiidioma
        Route::get('translations', [TranslationController::class, 'index'])->name('translations.index');
        Route::get('translations/{lang}/{file}', [TranslationController::class, 'edit'])->name('translations.edit');
        Route::post('translations/{lang}/{file}', [TranslationController::class, 'update'])->name('translations.update');
        
        /**
         * Taxonomías del Blog
         */
        
        // Gestión de Categorías y Etiquetas del Blog
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('tags', TagController::class)->except('show');
        
        /**
         * Herramientas SEO
         */
        
        // Rutas de análisis y optimización SEO
        Route::prefix('seo')->name('seo.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SeoController::class, 'index'])->name('index');
            Route::get('/post/{post}', [\App\Http\Controllers\Admin\SeoController::class, 'analyze'])->name('analyze');
            Route::patch('/post/{post}', [\App\Http\Controllers\Admin\SeoController::class, 'update'])->name('update');
            Route::post('/sitemap', [\App\Http\Controllers\Admin\SeoController::class, 'generateSitemap'])->name('sitemap');
            Route::get('/sitemap/view', [\App\Http\Controllers\Admin\SeoController::class, 'viewSitemap'])->name('sitemap.view');
            Route::get('/robots/view', [\App\Http\Controllers\Admin\SeoController::class, 'viewRobots'])->name('robots.view');
            Route::get('/broken-links', [\App\Http\Controllers\Admin\SeoController::class, 'checkBrokenLinks'])->name('broken-links');
        });

        /**
         * Gestión de API
         */
        
        // Gestión de tokens y configuración de la API
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/', [ApiManagementController::class, 'index'])->name('index');
            Route::patch('/settings', [ApiManagementController::class, 'updateSettings'])->name('settings.update');
            Route::get('/tokens', [ApiManagementController::class, 'tokens'])->name('tokens');
            Route::post('/tokens', [ApiManagementController::class, 'storeToken'])->name('tokens.store');
            Route::delete('/tokens/{token}', [ApiManagementController::class, 'revokeToken'])->name('tokens.destroy');
            Route::get('/logs', [ApiManagementController::class, 'logs'])->name('logs');
        });
        
        /**
         * Analytics y Métricas
         */
        
        // Métricas de Visitas y Analytics del sitio
        Route::prefix('metrics')->name('metrics.')->group(function () {
            Route::get('/', [VisitMetricsController::class, 'index'])->name('index');
            Route::get('/page/{hash}', [VisitMetricsController::class, 'pageDetails'])->name('page_details');
            Route::get('/post/{post}', [VisitMetricsController::class, 'postDetails'])->name('post_details');
            Route::get('/visit/{id}', [VisitMetricsController::class, 'visitDetails'])->name('visit_details');
            Route::get('/export', [VisitMetricsController::class, 'export'])->name('export');
        });

        /**
         * Gestión de Base de Datos
         */
        
        // Operaciones críticas de base de datos (solo desarrollo/staging)
        Route::prefix('database')->name('database.')->group(function () {
            Route::post('/migrate-fresh', [\App\Http\Controllers\Admin\DatabaseController::class, 'migrateFresh'])->name('migrate-fresh');
            Route::get('/migration-status', [\App\Http\Controllers\Admin\DatabaseController::class, 'migrationStatus'])->name('migration-status');
        });
    });
    
    /**
     * Gestión de Contenido (Usuarios Autenticados)
     * 
     * Funcionalidades de gestión de contenido accesibles por cualquier
     * usuario autenticado con verificación 2FA.
     */
    
    // Gestión de Entradas del Blog (cualquier usuario autenticado)
    Route::resource('posts', PostController::class)
          ->except('show')
          ->middleware(['auth','2fa']);
          
    Route::resource('comments', \App\Http\Controllers\Admin\CommentController::class)
          ->except('create', 'store')
          ->middleware(['auth', '2fa']);
          
    /**
     * Moderación de Comentarios
     */
    
    // Acciones de moderación de comentarios
    Route::prefix('comments')->name('comments.')->middleware(['auth', '2fa'])->group(function () {
        Route::post('/{comment}/approve', [\App\Http\Controllers\Admin\CommentController::class, 'approve'])->name('approve');
        Route::post('/{comment}/reject', [\App\Http\Controllers\Admin\CommentController::class, 'reject'])->name('reject');
        Route::post('/{comment}/spam', [\App\Http\Controllers\Admin\CommentController::class, 'markAsSpam'])->name('spam');
        Route::post('/bulk-update', [\App\Http\Controllers\Admin\CommentController::class, 'bulkUpdate'])->name('bulk-update');
    });
    
    /**
     * Gestión de Perfil de Usuario
     */
    
    // Rutas de perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rutas de avatar del perfil
    Route::post('/profile/avatar', [\App\Http\Controllers\ProfileAvatarController::class, 'store'])->name('profile.avatar.store');
    Route::delete('/profile/avatar', [\App\Http\Controllers\ProfileAvatarController::class, 'destroy'])->name('profile.avatar.destroy');
    

});

/**
 * Blog Público
 * 
 * Rutas públicas del blog accesibles por visitantes anónimos.
 * Incluye listados, visualización de posts, taxonomías y comentarios.
 */

// Importar middleware de redirección de slugs antiguos
use App\Http\Middleware\RedirectOldSlugs;

// Rutas del Blog Público
Route::prefix('blog')->name('blog.')->group(function () {
    // Índice principal del blog con paginación
    Route::get('/', \App\Http\Controllers\Blog\IndexController::class)->name('index');
    
    // Visualización individual de posts con redirección de slugs antiguos
    Route::get('/{post:slug}', \App\Http\Controllers\Blog\ShowController::class)
        ->middleware(RedirectOldSlugs::class)
        ->name('show');
        
    // Filtrado por categoría
    Route::get('/categoria/{category:slug}', \App\Http\Controllers\Blog\CategoryController::class)->name('category');
    
    // Filtrado por etiqueta
    Route::get('/tag/{tag:slug}', \App\Http\Controllers\Blog\TagController::class)->name('tag');
    
    /**
     * Sistema de Comentarios Público
     */
    
    // Envío de comentarios (público)
    Route::post('/{post:slug}/comment', [\App\Http\Controllers\CommentController::class, 'store'])->name('comment.store');
    
    // Eliminación de comentarios (solo administradores)
    Route::delete('/comment/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])
        ->middleware(['auth', 'admin'])
        ->name('comment.destroy');
});

/**
 * Páginas Especiales
 * 
 * Rutas para páginas especiales del sistema como políticas y documentación.
 */

// Ruta para la política de cookies (cumplimiento GDPR)
Route::get('/cookies-policy', function () {
    return view('cookies-policy');
})->name('cookies.policy');

/**
 * Documentación de API
 * 
 * Rutas para la documentación interactiva de la API REST usando Swagger.
 */

// Rutas para la documentación de la API (sobrescribe L5-Swagger)
Route::prefix('docu')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\DocumentationController::class, 'index'])->name('api.documentation');
    Route::get('/api-docs.json', [\App\Http\Controllers\Api\DocumentationController::class, 'apiJson'])->name('api.documentation.json');
});



/**
 * Páginas Dinámicas (Catch-All)
 * 
 * Ruta catch-all para mostrar páginas estáticas creadas dinámicamente.
 * DEBE ir al final para no interferir con otras rutas específicas.
 */

// Ruta para mostrar páginas públicas (debe ir al final)
Route::get('/{page:slug}', [PageController::class, 'show'])->name('page.show');
