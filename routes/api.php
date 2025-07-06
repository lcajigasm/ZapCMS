<?php

/**
 * Rutas API - Definición de endpoints REST para la API v1
 * 
 * Este archivo define todas las rutas de la API REST del CMS, organizadas
 * por versión y funcionalidad. Implementa autenticación Sanctum, recursos
 * RESTful estándar y rutas anidadas para relaciones complejas.
 * 
 * Funcionalidades de la API:
 * - Gestión completa de posts del blog (CRUD)
 * - Sistema de comentarios anidados por post
 * - Gestión de categorías para taxonomía
 * - Configuración del blog
 * - Autenticación de usuario con Sanctum
 * - Documentación automática con Swagger
 * 
 * Características técnicas:
 * - Autenticación mediante Laravel Sanctum
 * - Recursos RESTful con apiResource()
 * - Rutas anidadas para comentarios de posts
 * - Versionado de API con prefijo v1 (configurado en bootstrap/app.php)
 * - Middleware de autenticación aplicado globalmente
 * - Nombres de rutas consistentes para referencia
 * 
 * Endpoints disponibles:
 * - GET /api/v1/user - Información del usuario autenticado
 * - /api/v1/posts - CRUD completo de posts
 * - /api/v1/posts/{post}/comments - Comentarios anidados
 * - /api/v1/categories - CRUD de categorías
 * - /api/v1/blogs - Configuración del blog
 * 
 * Casos de uso:
 * - Aplicaciones móviles del blog
 * - Integración con sistemas externos
 * - Panel de administración SPA
 * - Sincronización de contenido
 * - Automatización de publicación
 * 
 * @package Routes
 * @author Luis Cajigas
 * @version 1.0
 */

use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\BlogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Endpoint de información del usuario autenticado.
 * 
 * Devuelve los datos del usuario actualmente autenticado mediante
 * token Sanctum. Útil para verificar autenticación y obtener
 * información básica del usuario en aplicaciones cliente.
 */
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

/**
 * Rutas de la API Versión 1 con autenticación Sanctum.
 * 
 * Agrupa todas las rutas de la API v1 bajo autenticación obligatoria.
 * El prefijo 'v1' se aplica globalmente en bootstrap/app.php para
 * mantener el versionado consistente de la API.
 */
Route::middleware('auth:sanctum')->group(function () {
    
    // Recursos RESTful de posts del blog
    Route::apiResource('posts', PostController::class);

    // Rutas anidadas de comentarios por post
    Route::get('/posts/{post}/comments', [CommentController::class, 'index'])->name('posts.comments.index');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('posts.comments.store');
    
    // Rutas individuales de comentarios
    Route::get('/comments/{comment}', [CommentController::class, 'show'])->name('comments.show');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.patch');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Recursos RESTful de categorías
    Route::apiResource('categories', CategoryController::class);

    // Recursos RESTful de configuración del blog
    Route::apiResource('blogs', BlogController::class);

    /**
     * Fin de rutas de API v1.
     * 
     * La API actual cubre las funcionalidades esenciales del CMS:
     * posts, comentarios, categorías y configuración del blog.
     * El diseño modular permite futuras extensiones manteniendo
     * la compatibilidad con versiones anteriores.
     */
});
