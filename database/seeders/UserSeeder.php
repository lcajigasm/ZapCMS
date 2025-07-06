<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder UserSeeder - Creación de usuarios base del CMS
 * 
 * Este seeder crea los usuarios fundamentales del sistema, incluyendo
 * el usuario administrador principal y usuarios regulares de prueba.
 * Utiliza updateOrCreate para evitar duplicados y permite la ejecución
 * segura múltiples veces sin conflictos.
 * 
 * Funcionalidades principales:
 * - Creación del usuario administrador principal del sistema
 * - Generación de usuarios regulares para testing y desarrollo
 * - Configuración de contraseñas seguras y hasheadas
 * - Asignación de roles y permisos apropiados
 * - Configuración de idioma preferido (español)
 * - Prevención de duplicados con updateOrCreate
 * 
 * Características técnicas:
 * - Extiende Seeder de Laravel para funcionalidad estándar
 * - Utiliza Hash::make() para contraseñas seguras
 * - Implementa manejo de errores con try-catch
 * - Proporciona feedback detallado durante la ejecución
 * - Configuración de tipos estrictos con declare(strict_types=1)
 * - Prevención de duplicados con updateOrCreate
 * 
 * Usuarios creados:
 * - Administrador: info@zapcms.net (contraseña segura)
 * - Usuario 1: usuario1@zapcms.net (usuario regular)
 * - Usuario 2: usuario2@zapcms.net (usuario regular)
 * - Usuario 3: usuario3@zapcms.net (usuario regular)
 * 
 * Configuración de seguridad:
 * - Contraseñas complejas con símbolos especiales
 * - Hashing seguro con bcrypt
 * - Roles claramente definidos (admin/regular)
 * - Emails únicos para evitar conflictos
 * 
 * Casos de uso:
 * - Inicialización de usuarios para desarrollo
 * - Configuración de acceso administrativo
 * - Creación de usuarios de prueba para testing
 * - Configuración inicial de nuevas instalaciones
 * - Restauración de usuarios base del sistema
 * 
 * @package Database\Seeders
 * @author Luis Cajigas
 * @version 1.0
 */
class UserSeeder extends Seeder
{
    /**
     * Ejecuta el seeding de usuarios de la base de datos.
     * 
     * Crea el usuario administrador principal y usuarios regulares
     * de prueba con configuraciones apropiadas. Utiliza updateOrCreate
     * para evitar duplicados y proporciona feedback detallado del proceso.
     * 
     * Proceso de creación:
     * 1. Crea/actualiza el usuario administrador principal
     * 2. Crea/actualiza usuarios regulares de prueba
     * 3. Configura contraseñas seguras y roles apropiados
     * 4. Establece idioma preferido en español
     * 
     * Manejo de errores:
     * - Try-catch para capturar y reportar errores
     * - Feedback detallado durante la ejecución
     * - Información de progreso para debugging
     * 
     * @return void
     * @throws \Exception Si ocurre un error durante la creación de usuarios
     */
    public function run(): void
    {
        try {
            $this->command->info('Iniciando UserSeeder...');
            
            // 1. Crear o actualizar el usuario administrador principal
            $adminUser = User::updateOrCreate(
                ['email' => 'info@zapcms.net'],                                // Criterio de búsqueda único
                [
                    'name' => 'Admin',                                         // Nombre del administrador
                    'password' => Hash::make('Z4p#CmS-2025!Adm1n@Secure'),    // Contraseña segura hasheada
                    'is_admin' => true,                                        // Privilegios administrativos
                    'preferred_locale' => 'es',                               // Idioma preferido español
                ]
            );
            $this->command->info('Usuario administrador creado/actualizado.');
            
            // 2. Crear o actualizar usuarios regulares de prueba
            $regularUserSeedData = [
                ['name' => 'Usuario Uno', 'email' => 'usuario1@zapcms.net', 'password' => 'Usr1#Z4p-2025!Cm$'],
                ['name' => 'Usuario Dos', 'email' => 'usuario2@zapcms.net', 'password' => 'Usr2@Z4p-2025!Cm$'],
                ['name' => 'Usuario Tres', 'email' => 'usuario3@zapcms.net', 'password' => 'Usr3*Z4p-2025!Cm$'],
            ];
            
            $regularUsers = [];
            foreach ($regularUserSeedData as $userData) {
                $user = User::updateOrCreate(
                    ['email' => $userData['email']],                           // Criterio de búsqueda único
                    [
                        'name' => $userData['name'],                           // Nombre del usuario
                        'password' => Hash::make($userData['password']),       // Contraseña segura hasheada
                        'is_admin' => false,                                   // Usuario regular sin privilegios admin
                        'preferred_locale' => 'es',                           // Idioma preferido español
                    ]
                );
                $regularUsers[] = $user;
            }
            
            $this->command->info('Usuarios regulares creados/actualizados: ' . count($regularUsers) . ' usuarios.');
            $this->command->info('UserSeeder completado exitosamente.');
            
        } catch (\Exception $e) {
            $this->command->error('Error al ejecutar UserSeeder: ' . $e->getMessage());
            throw $e; // Re-lanzar la excepción para debugging
        }
    }
}
