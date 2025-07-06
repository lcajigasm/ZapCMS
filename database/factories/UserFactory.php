<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Factory UserFactory - Generación de datos de prueba para usuarios
 * 
 * Esta factory genera datos de prueba realistas para el modelo User,
 * proporcionando métodos para crear usuarios con diferentes configuraciones
 * y estados. Es esencial para testing, seeding de base de datos y
 * desarrollo con datos consistentes y variados.
 * 
 * Funcionalidades principales:
 * - Generación de usuarios con datos realistas usando Faker
 * - Estados específicos para diferentes tipos de usuario
 * - Configuración de autenticación de dos factores (2FA)
 * - Gestión de verificación de email
 * - Creación de usuarios administradores
 * - Contraseñas hasheadas de forma segura
 * - Tokens de remember_me para persistencia de sesión
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para datos realistas y únicos
 * - Implementa estados para diferentes configuraciones
 * - Gestión de contraseñas con hashing seguro
 * - Encriptación de secretos 2FA para seguridad
 * - Generación de tokens aleatorios seguros
 * 
 * Estados disponibles:
 * - unverified(): Usuario con email sin verificar
 * - admin(): Usuario con privilegios de administrador
 * - with2FA(): Usuario con autenticación de dos factores habilitada
 * 
 * Campos generados:
 * - name: Nombre realista usando Faker
 * - email: Email único y seguro
 * - email_verified_at: Timestamp de verificación (por defecto verificado)
 * - password: Contraseña hasheada (por defecto 'password')
 * - remember_token: Token aleatorio para persistencia
 * - is_admin: Flag de administrador (por defecto false)
 * - google2fa_secret: Secreto 2FA encriptado (por defecto null)
 * - google2fa_enabled: Estado de 2FA (por defecto false)
 * 
 * Casos de uso:
 * - Testing de funcionalidades de usuario
 * - Seeding de base de datos para desarrollo
 * - Generación de datos para demos
 * - Testing de autenticación y autorización
 * - Pruebas de funcionalidades 2FA
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class UserFactory extends Factory
{
    /**
     * La contraseña actual siendo utilizada por la factory.
     * 
     * Esta propiedad estática almacena la contraseña hasheada para
     * reutilización en múltiples instancias de usuario, evitando
     * el costo computacional de hashear la misma contraseña repetidamente.
     * 
     * @var string|null Contraseña hasheada reutilizable
     */
    protected static ?string $password;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo User,
     * utilizando Faker para generar datos realistas y únicos. Configura
     * un usuario estándar verificado sin privilegios administrativos ni 2FA.
     * 
     * Configuración por defecto:
     * - Usuario verificado con email único
     * - Contraseña 'password' hasheada de forma segura
     * - Sin privilegios administrativos
     * - Sin autenticación de dos factores
     * - Token de remember_me generado aleatoriamente
     *
     * @return array<string, mixed> Array con los atributos por defecto del usuario
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),                                           // Nombre realista
            'email' => fake()->unique()->safeEmail(),                          // Email único y seguro
            'email_verified_at' => now(),                                      // Email verificado por defecto
            'password' => static::$password ??= Hash::make('password'),        // Contraseña hasheada reutilizable
            'remember_token' => Str::random(10),                               // Token aleatorio para persistencia
            'is_admin' => false,                                               // Usuario regular por defecto
            'google2fa_secret' => null,                                        // Sin 2FA por defecto
            'google2fa_enabled' => false,                                      // 2FA deshabilitado por defecto
        ];
    }

    /**
     * Indica que la dirección de email del modelo debe estar sin verificar.
     * 
     * Este estado es útil para testing de funcionalidades de verificación
     * de email, flujos de registro incompletos y validación de restricciones
     * de acceso para usuarios no verificados.
     * 
     * @return static Instancia de factory con email sin verificar
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indica que el usuario es un administrador.
     * 
     * Este estado configura al usuario con privilegios administrativos,
     * útil para testing de funcionalidades de administración, control
     * de acceso y verificación de permisos elevados en el sistema.
     * 
     * @return static Instancia de factory con privilegios de administrador
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => true,
        ]);
    }

    /**
     * Indica que el usuario tiene 2FA habilitado.
     * 
     * Este estado configura al usuario con autenticación de dos factores
     * activada, incluyendo un secreto encriptado para Google Authenticator.
     * Útil para testing de flujos de 2FA, seguridad y autenticación avanzada.
     * 
     * @param string $secret Secreto base32 para Google Authenticator (por defecto de prueba)
     * @return static Instancia de factory con 2FA habilitado
     */
    public function with2FA(string $secret = 'ABCDEFGHIJKLMNOP'): static
    {
        return $this->state(fn (array $attributes) => [
            'google2fa_secret' => encrypt($secret),                            // Secreto encriptado para seguridad
            'google2fa_enabled' => true,                                       // 2FA habilitado
        ]);
    }
}
