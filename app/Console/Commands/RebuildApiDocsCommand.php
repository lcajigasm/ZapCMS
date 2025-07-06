<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/**
 * Comando Artisan RebuildApiDocsCommand - Reconstrucción de documentación API
 * 
 * Este comando automatiza el proceso completo de reconstrucción de la documentación
 * de la API REST del CMS, incluyendo la regeneración de archivos Swagger/OpenAPI,
 * publicación de vistas y configuraciones, y limpieza de cachés del sistema.
 * Utiliza el paquete L5-Swagger para generar documentación interactiva.
 * 
 * Funcionalidades principales:
 * - Reconstrucción completa de documentación API Swagger/OpenAPI
 * - Publicación forzada de vistas y configuraciones L5-Swagger
 * - Regeneración automática de especificación OpenAPI
 * - Limpieza exhaustiva de cachés del sistema
 * - Proceso automatizado sin intervención manual
 * - Confirmación de finalización con URL de acceso
 * - Manejo de errores y códigos de retorno estándar
 * 
 * Características técnicas:
 * - Extiende Illuminate\Console\Command
 * - Utiliza strict_types para mayor seguridad de tipos
 * - Ejecuta comandos Artisan programáticamente
 * - Retorna códigos de estado estándar (SUCCESS)
 * - Salida informativa del progreso paso a paso
 * - Integración con L5-Swagger ServiceProvider
 * 
 * Proceso de reconstrucción:
 * 1. Publicar vistas L5-Swagger con --force
 * 2. Publicar configuración L5-Swagger con --force
 * 3. Generar documentación OpenAPI desde anotaciones
 * 4. Limpiar cachés de configuración, rutas, aplicación y vistas
 * 5. Confirmar finalización con URL de acceso
 * 
 * Casos de uso:
 * - Actualización tras cambios en controladores API
 * - Regeneración después de modificar anotaciones OpenAPI
 * - Resolución de problemas de caché en documentación
 * - Despliegue automatizado de nueva documentación
 * - Mantenimiento periódico de documentación API
 * 
 * @package App\Console\Commands
 * @author Luis Cajigas
 * @version 1.0
 */
class RebuildApiDocsCommand extends Command
{
    /**
     * Nombre y firma del comando de consola.
     * 
     * Define la sintaxis del comando Artisan para reconstruir la documentación
     * de la API. El comando 'api:rebuild-docs' no requiere parámetros y ejecuta
     * todo el proceso de reconstrucción automáticamente.
     *
     * @var string
     */
    protected $signature = 'api:rebuild-docs';

    /**
     * Descripción del comando de consola.
     * 
     * Descripción detallada que aparece en la lista de comandos Artisan
     * disponibles, explicando la funcionalidad completa del comando.
     *
     * @var string
     */
    protected $description = 'Reconstruye la documentación de la API Swagger/OpenAPI y limpia todas las cachés necesarias';

    /**
     * Ejecuta el comando de reconstrucción de documentación.
     * 
     * Método principal que coordina todo el proceso de reconstrucción de la
     * documentación API, desde la publicación de archivos hasta la limpieza
     * de cachés. Proporciona feedback detallado del progreso y retorna
     * código de estado apropiado.
     * 
     * Proceso ejecutado:
     * 1. Publicar vistas L5-Swagger con forzado de sobrescritura
     * 2. Publicar configuración L5-Swagger con forzado de sobrescritura
     * 3. Regenerar documentación OpenAPI desde anotaciones de código
     * 4. Limpiar cachés de configuración, rutas, aplicación y vistas
     * 5. Mostrar confirmación con URL de acceso a documentación
     * 
     * @return int Código de retorno del comando (Command::SUCCESS)
     */
    public function handle(): int
    {
        $this->info('Reconstruyendo documentación de la API...');

        // Publicar las vistas de l5-swagger
        $this->info('Publicando vistas...');
        Artisan::call('vendor:publish', [
            '--provider' => 'L5Swagger\L5SwaggerServiceProvider',
            '--tag' => 'views',
            '--force' => true,
        ]);
        $this->info('Vistas publicadas.');

        // Publicar la configuración de l5-swagger
        $this->info('Publicando configuración...');
        Artisan::call('vendor:publish', [
            '--provider' => 'L5Swagger\L5SwaggerServiceProvider',
            '--tag' => 'config',
            '--force' => true,
        ]);
        $this->info('Configuración publicada.');

        // Regenerar la documentación
        $this->info('Generando documentación...');
        Artisan::call('l5-swagger:generate');
        $this->info('Documentación generada.');

        // Limpiar cachés
        $this->info('Limpiando cachés...');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        $this->info('Cachés limpiadas.');

        $this->info('¡Reconstrucción de documentación completada!');
        $this->info('Accede a la documentación en: /docu');

        return Command::SUCCESS;
    }
}
