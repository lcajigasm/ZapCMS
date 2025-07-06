<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Listeners\SendLoginNotificationEmail;

/**
 * Proveedor de servicios de eventos EventServiceProvider
 * 
 * Este proveedor gestiona el sistema de eventos de la aplicación CMS,
 * registrando listeners para eventos específicos del sistema. Maneja
 * la configuración de notificaciones automáticas, auditoría de acciones
 * y otros procesos que deben ejecutarse en respuesta a eventos.
 * 
 * Funcionalidades principales:
 * - Registro de listeners para eventos de autenticación
 * - Configuración de notificaciones automáticas por email
 * - Sistema de auditoría de acciones de usuario
 * - Gestión de eventos personalizados del CMS
 * - Control de descubrimiento automático de eventos
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Mapeo explícito de eventos a listeners
 * - Descubrimiento automático deshabilitado para mejor rendimiento
 * - Configuración centralizada de todos los eventos del sistema
 * 
 * Eventos registrados:
 * - Login: Notificación por email cuando un usuario inicia sesión
 * 
 * Casos de uso:
 * - Notificaciones de seguridad por login
 * - Auditoría de acciones administrativas
 * - Procesamiento asíncrono de tareas
 * - Integración con sistemas externos
 * - Logging automático de eventos críticos
 * 
 * @package App\Providers
 * @author Luis Cajigas
 * @version 1.0
 */
class EventServiceProvider extends ServiceProvider
{
    /**
     * Mapeo de eventos a sus listeners correspondientes.
     * 
     * Define qué listeners deben ejecutarse cuando ocurre un evento específico.
     * Cada evento puede tener múltiples listeners que se ejecutarán en el orden
     * definido en el array. Los listeners pueden ser clases o closures.
     * 
     * Estructura del mapeo:
     * - Clave: Clase del evento (FQCN)
     * - Valor: Array de listeners que responden al evento
     * 
     * Eventos configurados:
     * - Login: Envía notificación por email cuando un usuario inicia sesión
     *
     * @var array<class-string, array<int, class-string>> Mapeo evento => listeners
     */
    protected $listen = [
        Login::class => [
            SendLoginNotificationEmail::class,  // Notificación de seguridad por login
        ],
    ];

    /**
     * Registra eventos adicionales para la aplicación.
     * 
     * Este método se ejecuta durante el proceso de arranque y permite
     * registrar eventos adicionales, configurar listeners dinámicos
     * o realizar configuraciones específicas del sistema de eventos.
     * 
     * Actualmente no registra eventos adicionales, pero está preparado
     * para futuras extensiones del sistema de eventos.
     * 
     * @return void
     */
    public function boot(): void
    {
        // Espacio reservado para registro de eventos adicionales
        // Aquí se pueden registrar eventos dinámicos o configuraciones especiales
    }

    /**
     * Determina si los eventos y listeners deben ser descubiertos automáticamente.
     * 
     * El descubrimiento automático escanea el directorio app/Listeners en busca
     * de listeners y los registra automáticamente. Está deshabilitado para
     * mejorar el rendimiento y mantener control explícito sobre los eventos.
     * 
     * Ventajas de deshabilitar el descubrimiento:
     * - Mejor rendimiento al evitar escaneo de archivos
     * - Control explícito sobre qué listeners están activos
     * - Configuración más predecible y mantenible
     * - Evita registro accidental de listeners en desarrollo
     * 
     * @return bool False para deshabilitar descubrimiento automático
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
