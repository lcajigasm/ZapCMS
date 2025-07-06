<?php

namespace App\Providers;

use Illuminate\Contracts\Auth\Access\Gate;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Compilers\BladeCompiler;

/**
 * Proveedor de servicios principal de la aplicación AppServiceProvider
 * 
 * Este proveedor es el núcleo de configuración de servicios de la aplicación CMS.
 * Se encarga de registrar e inicializar los servicios fundamentales, configurar
 * autorizaciones, directivas de Blade personalizadas y componentes específicos
 * del sistema.
 * 
 * Funcionalidades principales:
 * - Configuración de Gates de autorización para Laravel Pulse
 * - Registro de directivas Blade personalizadas para avatares
 * - Configuración de componentes personalizados de Pulse
 * - Inicialización de servicios del contenedor IoC
 * - Configuración de vistas y compiladores Blade
 * 
 * Servicios configurados:
 * - Gate 'viewPulse': Control de acceso al dashboard de métricas
 * - Directiva '@avatarUrl': Helper para URLs de avatares de usuario
 * - Componentes Pulse: Sobrescritura de componentes por defecto
 * 
 * @package App\Providers
 * @author Luis Cajigas
 * @version 1.0
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra cualquier servicio de la aplicación en el contenedor IoC.
     * 
     * Este método se ejecuta durante la fase de registro del ciclo de vida
     * de la aplicación. Es ideal para bindear implementaciones en el contenedor
     * de servicios, registrar singletons y configurar dependencias.
     * 
     * Actualmente no registra servicios adicionales, pero está preparado
     * para futuras extensiones del sistema.
     * 
     * @return void
     */
    public function register(): void
    {
        // Espacio reservado para registro de servicios futuros
        // Aquí se pueden registrar bindings, singletons y otros servicios
    }

    /**
     * Inicializa y configura los servicios de la aplicación.
     * 
     * Este método se ejecuta después de que todos los servicios han sido
     * registrados. Es el lugar ideal para configurar autorizaciones, vistas,
     * validaciones y otros componentes que dependen de los servicios registrados.
     * 
     * Configuraciones realizadas:
     * - Gate para acceso a Laravel Pulse (solo administradores)
     * - Directiva Blade para URLs de avatares de usuario
     * - Componentes personalizados de Pulse para el dashboard
     * 
     * @param Gate $gate Instancia del sistema de autorización de Laravel
     * @return void
     */
    public function boot(Gate $gate): void
    {
        // Configurar autorización para Laravel Pulse - solo administradores pueden acceder
        $gate->define('viewPulse', function (?User $user = null) {
            return $user !== null && $user->is_admin;
        });

        // Registrar directiva Blade personalizada para URLs de avatares
        // Uso: @avatarUrl($user) - genera la URL del avatar del usuario
        Blade::directive('avatarUrl', function ($expression) {
            return "<?php echo e(($expression)->getAvatarUrl()); ?>";
        });


        
        // Configurar componentes personalizados de Pulse para sobrescribir los por defecto
        // Esto permite personalizar la apariencia del dashboard de métricas
        $this->app->afterResolving('blade.compiler', function ($blade) {
                      $blade->anonymousComponentPath(resource_path('views/vendor/pulse/components'), 'pulse');
      });
    }
}
