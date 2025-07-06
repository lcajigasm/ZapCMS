<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * Seeder AdminUserSeeder - Creación específica del usuario administrador
 * 
 * Este seeder se enfoca exclusivamente en la creación del usuario
 * administrador principal del sistema. Proporciona una forma rápida
 * y específica de crear el acceso administrativo sin ejecutar otros
 * seeders, útil para configuraciones iniciales o recuperación de acceso.
 * 
 * Funcionalidades principales:
 * - Creación exclusiva del usuario administrador principal
 * - Verificación de existencia para evitar duplicados
 * - Configuración de contraseña segura y hasheada
 * - Asignación de privilegios administrativos completos
 * - Configuración de idioma preferido en español
 * - Feedback informativo durante la ejecución
 * 
 * Características técnicas:
 * - Extiende Seeder de Laravel para funcionalidad estándar
 * - Utiliza Hash::make() para contraseña segura
 * - Implementa verificación de existencia antes de crear
 * - Configuración de tipos estrictos con declare(strict_types=1)
 * - Trait WithoutModelEvents para optimización
 * - Feedback detallado del proceso
 * 
 * Usuario administrador:
 * - Email: info@zapcms.net
 * - Nombre: Admin
 * - Contraseña: Z4p#CmS-2025!Adm1n@Secure (hasheada)
 * - Privilegios: Administrador completo
 * - Idioma: Español (es)
 * 
 * Diferencias con UserSeeder:
 * - Se enfoca solo en el administrador
 * - No crea usuarios regulares
 * - Más rápido para configuraciones específicas
 * - Ideal para recuperación de acceso administrativo
 * 
 * Casos de uso:
 * - Configuración inicial rápida de administrador
 * - Recuperación de acceso administrativo perdido
 * - Testing específico de funcionalidades de admin
 * - Configuración de entornos de producción
 * - Creación independiente del usuario principal
 * 
 * @package Database\Seeders
 * @author Luis Cajigas
 * @version 1.0
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Ejecuta el seeding del usuario administrador.
     * 
     * Crea el usuario administrador principal del sistema si no existe,
     * con configuración completa de privilegios y seguridad. Proporciona
     * feedback informativo sobre el proceso de creación.
     * 
     * Proceso de creación:
     * 1. Verifica si el usuario administrador ya existe
     * 2. Si no existe, crea el usuario con configuración completa
     * 3. Si existe, informa que se omite la creación
     * 4. Configura contraseña segura y privilegios administrativos
     * 
     * Configuración del administrador:
     * - Email único para identificación
     * - Contraseña compleja y segura
     * - Privilegios administrativos completos
     * - Idioma preferido en español
     * 
     * @return void
     */
    public function run(): void
    {
        // Verificar si el usuario administrador ya existe
        if (!User::where('email', 'info@zapcms.net')->exists()) {
            User::create([
                'name' => 'Admin',                                              // Nombre del administrador
                'email' => 'info@zapcms.net',                                  // Email único del administrador
                'password' => Hash::make('Z4p#CmS-2025!Adm1n@Secure'),        // Contraseña segura hasheada
                'is_admin' => true,                                            // Privilegios administrativos completos
                'preferred_locale' => 'es',                                    // Idioma preferido español
            ]);
            
            $this->command->info('Usuario administrador creado exitosamente.');
            
        } else {
            $this->command->info('El usuario admin ya existe, omitiendo creación.');
        }
    }
}
