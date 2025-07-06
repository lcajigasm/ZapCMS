<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;
use App\Models\Page;
use App\Models\ApiLog;
use App\Models\Setting;
use App\Models\PageVisit;
use App\Policies\CategoryPolicy;
use App\Policies\PersonalAccessTokenPolicy;
use App\Policies\PostPolicy;
use App\Policies\TagPolicy;
use App\Policies\PagePolicy;
use App\Policies\ApiLogPolicy;
use App\Policies\SettingPolicy;
use App\Policies\PageVisitPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Proveedor de servicios de autenticación y autorización AuthServiceProvider
 * 
 * Este proveedor configura todo el sistema de autorización de la aplicación CMS,
 * incluyendo el mapeo de modelos a políticas de autorización y la definición
 * de Gates personalizados para control de acceso granular.
 * 
 * Funcionalidades principales:
 * - Mapeo automático de modelos Eloquent a sus políticas correspondientes
 * - Registro de políticas de autorización para todos los recursos del CMS
 * - Definición de Gates personalizados para acciones específicas
 * - Control de acceso basado en roles (admin/usuario regular)
 * - Autorización para APIs y tokens de acceso personal
 * 
 * Modelos con políticas registradas:
 * - Post: Control de creación, edición y eliminación de posts
 * - Category: Gestión de categorías del blog
 * - Tag: Administración de etiquetas
 * - Comment: Moderación y gestión de comentarios
 * - Page: Control de páginas estáticas
 * - ApiLog: Acceso a logs de API
 * - Setting: Configuración del sistema
 * - PageVisit: Analíticas y métricas de visitas
 * - PersonalAccessToken: Tokens de API de Sanctum
 * 
 * @package App\Providers
 * @author Luis Cajigas
 * @version 1.0
 */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * Mapeo de modelos Eloquent a sus políticas de autorización correspondientes.
     * 
     * Este array define la relación entre cada modelo del sistema y su política
     * de autorización. Laravel utiliza este mapeo para resolver automáticamente
     * qué política aplicar cuando se realizan verificaciones de autorización
     * mediante métodos como authorize(), can(), cannot(), etc.
     * 
     * Cada entrada del array asocia una clase de modelo con su política:
     * - Clave: Nombre completo de la clase del modelo (FQCN)
     * - Valor: Nombre completo de la clase de la política (FQCN)
     *
     * @var array<class-string, class-string> Mapeo modelo => política
     */
    protected $policies = [
        Post::class => PostPolicy::class,                           // Autorización para posts del blog
        Category::class => CategoryPolicy::class,                   // Control de categorías
        Tag::class => TagPolicy::class,                             // Gestión de etiquetas
        PersonalAccessToken::class => PersonalAccessTokenPolicy::class, // Tokens de API Sanctum
        Comment::class => \App\Policies\CommentPolicy::class,       // Moderación de comentarios
        Page::class => PagePolicy::class,                           // Páginas estáticas
        ApiLog::class => ApiLogPolicy::class,                       // Logs de API
        Setting::class => SettingPolicy::class,                     // Configuración del sistema
        PageVisit::class => PageVisitPolicy::class,                 // Analíticas de visitas
    ];

    /**
     * Registra y configura los servicios de autenticación y autorización.
     * 
     * Este método inicializa el sistema de autorización registrando todas las
     * políticas definidas en el array $policies y configurando Gates personalizados
     * para acciones específicas que no encajan en el patrón estándar de políticas.
     * 
     * Configuraciones realizadas:
     * - Registro automático de todas las políticas de modelos
     * - Definición de Gates personalizados para acciones específicas
     * - Configuración de permisos especiales para administradores
     * 
     * @return void
     */
    public function boot(): void
    {
        // Registrar automáticamente todas las políticas definidas en $policies
        $this->registerPolicies();

        // Definir Gate personalizado para eliminación de comentarios
        // Solo administradores pueden eliminar comentarios del sistema
        \Illuminate\Support\Facades\Gate::define('delete-comment', function (?\App\Models\User $user, ?Comment $comment = null) {
            return $user?->is_admin ?? false;
        });
    }
}
