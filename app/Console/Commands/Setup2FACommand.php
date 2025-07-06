<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/**
 * Comando Setup2FACommand - Configuración y limpieza de caché para 2FA
 * 
 * Este comando facilita la configuración y limpieza de caché necesaria
 * para el correcto funcionamiento del sistema 2FA, especialmente útil
 * en entornos de producción donde se requiere optimización de caché.
 * 
 * Funcionalidades:
 * - Limpieza de caché de configuración
 * - Limpieza de caché de rutas
 * - Limpieza de caché de vistas
 * - Recompilación de archivos de configuración
 * - Verificación de dependencias 2FA
 * 
 * @package App\Console\Commands
 * @author Luis Cajigas
 */
class Setup2FACommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:2fa {--clear-cache : Limpiar todas las cachés} {--check : Solo verificar configuración}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configura y optimiza el sistema 2FA para producción';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Configurando sistema 2FA...');
        
        if ($this->option('check')) {
            return $this->checkConfiguration();
        }
        
        if ($this->option('clear-cache')) {
            $this->clearAllCache();
        }
        
        $this->optimizeForProduction();
        
        $this->info('✅ Sistema 2FA configurado correctamente');
        
        return Command::SUCCESS;
    }
    
    /**
     * Verifica la configuración del sistema 2FA
     */
    private function checkConfiguration()
    {
        $this->info('🔍 Verificando configuración 2FA...');
        
        // Verificar middleware registrado
        $middleware = config('app.aliases', []);
        $this->line('- Middleware 2FA: ' . (class_exists('App\Http\Middleware\Require2FA') ? '✅' : '❌'));
        
        // Verificar configuraciones
        $this->line('- Debug 2FA habilitado: ' . (config('app.2fa_debug_enabled', false) ? '✅' : '❌'));
        $this->line('- Código emergencia habilitado: ' . (config('app.2fa_emergency_enabled', false) ? '✅' : '❌'));
        
        // Verificar entorno
        $this->line('- Entorno actual: ' . app()->environment());
        $this->line('- Zona horaria: ' . config('app.timezone'));
        
        return Command::SUCCESS;
    }
    
    /**
     * Limpia todas las cachés del sistema
     */
    private function clearAllCache()
    {
        $this->info('🧹 Limpiando cachés...');
        
        Artisan::call('config:clear');
        $this->line('- Config cache: ✅');
        
        Artisan::call('route:clear');
        $this->line('- Route cache: ✅');
        
        Artisan::call('view:clear');
        $this->line('- View cache: ✅');
        
        if (app()->environment('production')) {
            Artisan::call('cache:clear');
            $this->line('- Application cache: ✅');
        }
    }
    
    /**
     * Optimiza el sistema para producción
     */
    private function optimizeForProduction()
    {
        if (!app()->environment('production')) {
            $this->warn('⚠️  No está en producción, omitiendo optimizaciones...');
            return;
        }
        
        $this->info('⚡ Optimizando para producción...');
        
        Artisan::call('config:cache');
        $this->line('- Config cached: ✅');
        
        Artisan::call('route:cache');
        $this->line('- Routes cached: ✅');
        
        Artisan::call('view:cache');
        $this->line('- Views cached: ✅');
    }
} 