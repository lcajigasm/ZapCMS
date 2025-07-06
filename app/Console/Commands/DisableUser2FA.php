<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Comando Artisan DisableUser2FA - Desactivación de autenticación de dos factores
 * 
 * Este comando permite desactivar la autenticación de dos factores (2FA) para
 * un usuario específico mediante línea de comandos. Es útil para situaciones
 * de emergencia donde un usuario ha perdido acceso a su dispositivo 2FA o
 * para administración del sistema cuando se requiere acceso inmediato.
 * 
 * Funcionalidades principales:
 * - Desactivación de 2FA por email de usuario
 * - Validación de existencia del usuario
 * - Verificación del estado actual de 2FA
 * - Limpieza completa de datos 2FA (secret y estado)
 * - Logging de seguridad para auditoría
 * - Mensajes informativos del proceso
 * - Códigos de retorno apropiados
 * 
 * Características técnicas:
 * - Extiende Illuminate\Console\Command
 * - Acepta email como argumento requerido
 * - Utiliza Eloquent para búsqueda y actualización
 * - Implementa logging de seguridad con Log::warning
 * - Retorna códigos de estado estándar (0 = éxito, 1 = error)
 * - Validación de estado antes de modificación
 * 
 * Proceso de desactivación:
 * 1. Validar que el usuario existe por email
 * 2. Verificar que tiene 2FA activado
 * 3. Desactivar flag google2fa_enabled
 * 4. Limpiar secret google2fa_secret
 * 5. Guardar cambios en base de datos
 * 6. Registrar acción en logs de seguridad
 * 
 * Casos de uso:
 * - Usuario perdió dispositivo 2FA
 * - Emergencias de acceso administrativo
 * - Resolución de problemas de autenticación
 * - Mantenimiento de cuentas de usuario
 * - Auditoría y gestión de seguridad
 * 
 * @package App\Console\Commands
 * @author Luis Cajigas
 * @version 1.0
 */
class DisableUser2FA extends Command
{
    /**
     * Nombre y firma del comando de consola.
     * 
     * Define la sintaxis del comando con argumento requerido para el email
     * del usuario. El comando 'user:disable-2fa' requiere el email como
     * parámetro para identificar al usuario específico.
     *
     * @var string
     */
    protected $signature = 'user:disable-2fa {email : El correo electrónico del usuario}';

    /**
     * Descripción del comando de consola.
     * 
     * Descripción que aparece en la lista de comandos Artisan disponibles,
     * explicando la funcionalidad de desactivación de 2FA.
     *
     * @var string
     */
    protected $description = 'Desactiva la autenticación de dos factores para un usuario específico';

    /**
     * Ejecuta el comando de desactivación de 2FA.
     * 
     * Método principal que maneja todo el proceso de desactivación de la
     * autenticación de dos factores para un usuario específico. Incluye
     * validaciones, limpieza de datos y logging de seguridad.
     * 
     * Proceso ejecutado:
     * 1. Obtener email del argumento del comando
     * 2. Buscar usuario por email en base de datos
     * 3. Validar existencia del usuario
     * 4. Verificar estado actual de 2FA
     * 5. Desactivar 2FA y limpiar secret
     * 6. Registrar acción en logs de seguridad
     * 7. Confirmar operación exitosa
     * 
     * @return int Código de retorno (0 = éxito, 1 = error)
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("No se encontró un usuario con el correo electrónico: {$email}");
            return 1;
        }
        
        if (!$user->google2fa_enabled) {
            $this->info("El usuario {$email} no tiene la autenticación de dos factores activada.");
            return 0;
        }
        
        $user->google2fa_enabled = false;
        $user->google2fa_secret = null;
        $user->save();
        
        Log::warning("Autenticación de dos factores desactivada para {$email} mediante comando de consola");
        
        $this->info("La autenticación de dos factores ha sido desactivada para el usuario {$email}");
        
        return 0;
    }
}
