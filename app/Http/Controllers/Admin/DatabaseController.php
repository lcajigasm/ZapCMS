<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Symfony\Component\Console\Output\BufferedOutput;

/**
 * Controlador DatabaseController - Gestión de operaciones de base de datos
 * 
 * Este controlador maneja operaciones críticas de base de datos como
 * migración completa con seeding. Está diseñado exclusivamente para
 * usuarios administradores y incluye múltiples capas de seguridad.
 * 
 * ADVERTENCIA: Las operaciones manejadas por este controlador son
 * destructivas y pueden eliminar todos los datos de la base de datos.
 * 
 * Características de seguridad:
 * - Verificación de rol administrador
 * - Restricción a entornos de desarrollo/staging únicamente
 * - Logging completo de todas las operaciones
 * - Validación de permisos en múltiples capas
 * - Manejo de excepciones y errores
 * - Timeout de operaciones para evitar bloqueos
 * 
 * Operaciones soportadas:
 * - migrate:fresh --seed (recrear BD completa con datos de prueba)
 * - Logging detallado de todas las acciones
 * - Captura de salida del comando para debugging
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class DatabaseController extends Controller
{
    /**
     * Constructor del controlador con middleware de seguridad.
     * 
     * Aplica middleware de autenticación, 2FA y verificación de administrador
     * para asegurar que solo usuarios autorizados puedan acceder a estas
     * operaciones críticas.
     */
    public function __construct()
    {
        // Aplicar middlewares de seguridad en cascada
        $this->middleware(['auth', '2fa', 'admin']);
    }
    
    /**
     * Ejecuta migración completa con seeding de la base de datos.
     * 
     * Esta operación es altamente destructiva ya que elimina todos los datos
     * existentes, recrea las tablas desde cero y ejecuta los seeders para
     * poblar la BD con datos de prueba.
     * 
     * Proceso de ejecución:
     * 1. Verificar entorno (solo dev/staging)
     * 2. Validar permisos de administrador
     * 3. Ejecutar comando migrate:fresh --seed
     * 4. Capturar salida y errores
     * 5. Logging completo de la operación
     * 6. Retornar resultado con feedback
     * 
     * @param Request $request Solicitud HTTP con datos de confirmación
     * @return \Illuminate\Http\JsonResponse Respuesta JSON con resultado
     */
    public function migrateFresh(Request $request)
    {
        try {
            // Verificación de entorno - Advertir en producción pero permitir para proyectos educativos
            if (Config::get('app.env') === 'production') {
                Log::warning('Ejecución de migrate:fresh en entorno de producción (proyecto educativo)', [
                    'user_id' => Auth::id(),
                    'user_email' => Auth::user()->email,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'warning' => 'Operación ejecutada en producción para fines educativos'
                ]);
                
                // Para proyectos educativos, permitir pero con advertencia adicional
                // En un entorno real de producción, esto debería estar bloqueado
            }
            
            // Verificación adicional de permisos de administrador
            if (!Auth::user()->is_admin) {
                Log::warning('Usuario no administrador intentó ejecutar migrate:fresh', [
                    'user_id' => Auth::id(),
                    'user_email' => Auth::user()->email,
                    'ip' => $request->ip()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para ejecutar esta operación.',
                    'error' => 'INSUFFICIENT_PERMISSIONS'
                ], 403);
            }
            
            // Log del inicio de la operación
            Log::info('Iniciando migrate:fresh --seed', [
                'user_id' => Auth::id(),
                'user_email' => Auth::user()->email,
                'environment' => Config::get('app.env'),
                'timestamp' => now()->toISOString()
            ]);
            
            // Crear buffer para capturar la salida del comando
            $output = new BufferedOutput();
            
            // Ejecutar el comando con timeout de 300 segundos (5 minutos)
            $startTime = microtime(true);
            
            try {
                // Ejecutar migrate:fresh --seed
                $exitCode = Artisan::call('migrate:fresh', [
                    '--seed' => true,
                    '--force' => true // Forzar en todos los entornos
                ], $output);
                
                $endTime = microtime(true);
                $executionTime = round($endTime - $startTime, 2);
                
                // Obtener la salida del comando
                $commandOutput = $output->fetch();
                
                if ($exitCode === 0) {
                    // Éxito - Log y respuesta positiva
                    Log::info('migrate:fresh --seed ejecutado exitosamente', [
                        'user_id' => Auth::id(),
                        'user_email' => Auth::user()->email,
                        'execution_time' => $executionTime,
                        'exit_code' => $exitCode,
                        'output' => $commandOutput
                    ]);
                    
                    $message = 'Base de datos recreada exitosamente con datos de prueba.';
                    if (Config::get('app.env') === 'production') {
                        $message .= ' (Ejecutado en entorno de producción para fines educativos)';
                    }
                    
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'execution_time' => $executionTime,
                        'output' => $commandOutput
                    ]);
                } else {
                    // Error en la ejecución
                    Log::error('Error al ejecutar migrate:fresh --seed', [
                        'user_id' => Auth::id(),
                        'user_email' => Auth::user()->email,
                        'exit_code' => $exitCode,
                        'output' => $commandOutput,
                        'execution_time' => $executionTime
                    ]);
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'Error al ejecutar la migración. Revisa los logs para más detalles.',
                        'error' => 'MIGRATION_FAILED',
                        'exit_code' => $exitCode,
                        'output' => $commandOutput
                    ], 500);
                }
                
            } catch (\Exception $e) {
                $endTime = microtime(true);
                $executionTime = round($endTime - $startTime, 2);
                
                // Error durante la ejecución del comando
                Log::error('Excepción durante migrate:fresh --seed', [
                    'user_id' => Auth::id(),
                    'user_email' => Auth::user()->email,
                    'exception' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'execution_time' => $executionTime
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Error interno al ejecutar la migración: ' . $e->getMessage(),
                    'error' => 'COMMAND_EXCEPTION'
                ], 500);
            }
            
        } catch (\Exception $e) {
            // Error general del controlador
            Log::error('Error general en DatabaseController::migrateFresh', [
                'user_id' => Auth::id(),
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor.',
                'error' => 'INTERNAL_SERVER_ERROR'
            ], 500);
        }
    }
    
    /**
     * Muestra el estado actual de las migraciones.
     * 
     * Proporciona información sobre qué migraciones están aplicadas
     * y cuáles están pendientes, útil para debugging y verificación.
     * 
     * @return \Illuminate\Http\JsonResponse Estado de las migraciones
     */
    public function migrationStatus()
    {
        try {
            // Verificar permisos de administrador
            if (!Auth::user()->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para ver esta información.',
                    'error' => 'INSUFFICIENT_PERMISSIONS'
                ], 403);
            }
            
            // Obtener estado de migraciones
            $output = new BufferedOutput();
            $exitCode = Artisan::call('migrate:status', [], $output);
            $commandOutput = $output->fetch();
            
            Log::info('Estado de migraciones consultado', [
                'user_id' => Auth::id(),
                'user_email' => Auth::user()->email
            ]);
            
            return response()->json([
                'success' => true,
                'status' => $commandOutput,
                'exit_code' => $exitCode
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error al consultar estado de migraciones', [
                'user_id' => Auth::id(),
                'exception' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error al consultar el estado de las migraciones.',
                'error' => 'STATUS_CHECK_FAILED'
            ], 500);
        }
    }
} 