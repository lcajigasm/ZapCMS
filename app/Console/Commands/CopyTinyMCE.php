<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Comando CopyTinyMCE - Copia TinyMCE desde node_modules al directorio público
 * 
 * Este comando soluciona el problema de que TinyMCE no esté disponible en producción
 * copiando todos los archivos necesarios desde node_modules/tinymce al directorio
 * public/vendor/tinymce donde la aplicación espera encontrarlos.
 * 
 * Funcionalidades:
 * - Copia completa de archivos TinyMCE desde node_modules
 * - Creación automática de directorios de destino
 * - Validación de integridad de archivos copiados
 * - Mensajes informativos del progreso
 * - Manejo de errores y situaciones excepcionales
 * 
 * Uso:
 * php artisan copy:tinymce
 * 
 * @package App\Console\Commands
 * @author Luis Cajigas
 * @version 1.0
 */
class CopyTinyMCE extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'copy:tinymce';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copia TinyMCE desde node_modules al directorio público para uso en producción';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Iniciando copia de TinyMCE...');
        
        // Definir rutas
        $sourceDir = base_path('node_modules/tinymce');
        $targetDir = public_path('vendor/tinymce');
        
        // Verificar que existe el directorio fuente
        if (!File::exists($sourceDir)) {
            $this->error('❌ El directorio de TinyMCE no existe en node_modules.');
            $this->warn('💡 Asegúrate de haber ejecutado: npm install');
            return Command::FAILURE;
        }
        
        // Crear directorio de destino si no existe
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
            $this->info('📁 Directorio de destino creado: public/vendor/tinymce');
        }
        
        try {
            // Limpiar directorio de destino
            if (File::exists($targetDir)) {
                File::deleteDirectory($targetDir);
                File::makeDirectory($targetDir, 0755, true);
                $this->info('🧹 Directorio de destino limpiado');
            }
            
            // Contar archivos para mostrar progreso
            $totalFiles = $this->countFiles($sourceDir);
            $this->info("📊 Preparando copia de {$totalFiles} archivos...");
            
            // Copiar todo el directorio de TinyMCE
            $this->copyDirectory($sourceDir, $targetDir);
            
            // Verificar que se copiaron archivos críticos
            $criticalFiles = [
                'tinymce.min.js',
                'themes/silver/theme.min.js',
                'plugins/lists/plugin.min.js',
                'plugins/image/plugin.min.js'
            ];
            
            $missingFiles = [];
            foreach ($criticalFiles as $file) {
                if (!File::exists($targetDir . '/' . $file)) {
                    $missingFiles[] = $file;
                }
            }
            
            if (!empty($missingFiles)) {
                $this->warn('⚠️  Algunos archivos críticos no se encontraron:');
                foreach ($missingFiles as $file) {
                    $this->warn("   - {$file}");
                }
            }
            
            // Verificar archivo principal
            if (File::exists($targetDir . '/tinymce.min.js')) {
                $fileSize = File::size($targetDir . '/tinymce.min.js');
                $this->info("✅ TinyMCE copiado exitosamente");
                $this->info("📦 Archivo principal: tinymce.min.js ({$this->formatBytes($fileSize)})");
                $this->info("📂 Ubicación: public/vendor/tinymce/");
                
                // Mostrar estructura copiada
                $this->info("📋 Directorios copiados:");
                $directories = ['plugins', 'themes', 'skins', 'models', 'icons', 'langs'];
                foreach ($directories as $dir) {
                    if (File::exists($targetDir . '/' . $dir)) {
                        $fileCount = $this->countFiles($targetDir . '/' . $dir);
                        $this->info("   - {$dir}/ ({$fileCount} archivos)");
                    }
                }
                
                $this->newLine();
                $this->info('🎉 ¡Copia completada con éxito!');
                $this->info('💡 TinyMCE ahora debería funcionar correctamente en producción.');
                
                return Command::SUCCESS;
            } else {
                $this->error('❌ Error: No se pudo copiar el archivo principal tinymce.min.js');
                return Command::FAILURE;
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Error durante la copia: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
    
    /**
     * Copia un directorio completo de forma recursiva
     */
    private function copyDirectory($source, $destination)
    {
        // Usar el método nativo de Laravel para copiar directorios
        File::copyDirectory($source, $destination);
    }
    
    /**
     * Cuenta el número de archivos en un directorio
     */
    private function countFiles($directory)
    {
        if (!File::exists($directory)) {
            return 0;
        }
        
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        $count = 0;
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $count++;
            }
        }
        
        return $count;
    }
    
    /**
     * Formatear bytes en formato legible
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
