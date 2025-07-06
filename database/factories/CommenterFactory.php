<?php

namespace Database\Factories;

use App\Models\Commenter;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory CommenterFactory - Generación de datos de prueba para comentaristas del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo Commenter,
 * proporcionando métodos para crear comentaristas con diferentes estados
 * de verificación y confianza. Es fundamental para testing del sistema
 * de comentarios, moderación y gestión de usuarios no registrados.
 * 
 * Funcionalidades principales:
 * - Generación de comentaristas con datos realistas usando Faker
 * - Estados específicos para verificación de email y confianza
 * - Datos técnicos de navegación y conexión
 * - Tokens únicos para identificación y verificación
 * - Información de contacto opcional (website)
 * - Gestión de confianza para moderación automática
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para datos realistas y únicos
 * - Implementa estados para diferentes configuraciones de confianza
 * - Generación de tokens seguros para verificación
 * - Datos técnicos realistas (IP, User Agent)
 * - Email único para evitar duplicados
 * 
 * Estados disponibles:
 * - verified(): Comentarista con email verificado
 * - trusted(): Comentarista de confianza (sin moderación)
 * 
 * Campos generados:
 * - name: Nombre realista del comentarista
 * - email: Email único y seguro
 * - website: URL opcional del sitio web
 * - ip_address: Dirección IP realista
 * - user_agent: User Agent del navegador
 * - token: Token único de verificación
 * - email_verified_at: Timestamp de verificación (por defecto null)
 * - is_trusted: Estado de confianza (por defecto false)
 * 
 * Casos de uso:
 * - Testing de sistema de comentarios anónimos
 * - Seeding de comentaristas para desarrollo
 * - Generación de datos para demos
 * - Testing de verificación de email
 * - Pruebas de moderación automática
 * - Testing de detección de spam
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commenter>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class CommenterFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo Commenter
     */
    protected $model = Commenter::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo Commenter,
     * utilizando Faker para generar datos realistas y únicos. Configura
     * un comentarista no verificado sin privilegios de confianza.
     * 
     * Configuración por defecto:
     * - Comentarista no verificado sin confianza
     * - Datos de contacto realistas con email único
     * - Información técnica de navegación realista
     * - Token único para verificación y seguimiento
     * - Website opcional para mayor realismo
     *
     * @return array<string, mixed> Array con los atributos por defecto del comentarista
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),                                     // Nombre realista del comentarista
            'email' => $this->faker->unique()->safeEmail(),                    // Email único y seguro
            'website' => $this->faker->optional()->url(),                      // URL opcional del sitio web
            'ip_address' => $this->faker->ipv4(),                              // Dirección IP realista
            'user_agent' => $this->faker->userAgent(),                         // User Agent del navegador
            'token' => Str::random(64),                                        // Token único de verificación
            'email_verified_at' => null,                                       // Sin verificar por defecto
            'is_trusted' => false,                                             // Sin confianza por defecto
        ];
    }
    
    /**
     * Indica que el email del comentarista ha sido verificado.
     * 
     * Este estado configura el comentarista con email verificado,
     * útil para testing de funcionalidades de verificación,
     * flujos de confirmación y privilegios de comentaristas verificados.
     * 
     * @return static Instancia de factory con email verificado
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => now(),
        ]);
    }
    
    /**
     * Indica que el comentarista es de confianza.
     * 
     * Este estado configura el comentarista como confiable,
     * útil para testing de moderación automática, bypass de
     * filtros de spam y comentarios que no requieren aprobación.
     * 
     * @return static Instancia de factory con comentarista de confianza
     */
    public function trusted(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_trusted' => true,
        ]);
    }
}
