<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ApiLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory ApiLogFactory - Generación de datos de prueba para logs de API del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo ApiLog,
 * proporcionando métodos para crear registros de actividad de API con
 * diferentes estados y configuraciones. Es fundamental para testing del
 * sistema de logging, auditoría de API y monitoreo de actividad.
 * 
 * Funcionalidades principales:
 * - Generación de logs de API con datos realistas usando Faker
 * - Estados específicos para requests exitosos y fallidos
 * - Configuración opcional de usuario autenticado
 * - Métodos HTTP variados (GET, POST, PUT, DELETE)
 * - Códigos de estado HTTP realistas
 * - Endpoints de API simulados
 * - Direcciones IP y timestamps realistas
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para datos realistas y variados
 * - Implementa estados para diferentes tipos de respuesta
 * - Configuración opcional de relaciones con User
 * - Generación de datos técnicos realistas (IP, timestamps)
 * - Códigos de estado HTTP apropiados por contexto
 * 
 * Estados disponibles:
 * - withUser(): Log asociado a un usuario autenticado
 * - successful(): Log con códigos de estado exitosos (200, 201)
 * - failed(): Log con códigos de estado de error (400, 404, 500)
 * 
 * Campos generados:
 * - user_id: ID del usuario (por defecto null, opcional)
 * - token_id: ID del token de autenticación (por defecto null)
 * - method: Método HTTP (GET, POST, PUT, DELETE)
 * - endpoint: Endpoint de API simulado (/api/palabra)
 * - ip_address: Dirección IP realista (IPv4)
 * - status_code: Código de estado HTTP variado
 * - requested_at: Timestamp de request (último mes)
 * 
 * Casos de uso:
 * - Testing de sistema de logging de API
 * - Seeding de logs para desarrollo y análisis
 * - Generación de datos para demos de auditoría
 * - Testing de monitoreo y métricas
 * - Pruebas de análisis de actividad de API
 * - Testing de seguridad y detección de patrones
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApiLog>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class ApiLogFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo ApiLog
     */
    protected $model = ApiLog::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo ApiLog,
     * utilizando Faker para generar datos realistas de actividad de API. Configura
     * un log de API anónimo con datos técnicos variados y realistas.
     * 
     * Configuración por defecto:
     * - Log anónimo sin usuario asociado
     * - Método HTTP aleatorio entre los más comunes
     * - Endpoint de API simulado realista
     * - Dirección IP y timestamp realistas
     * - Código de estado HTTP variado
     * - Fecha de request dentro del último mes
     *
     * @return array<string, mixed> Array con los atributos por defecto del log de API
     */
    public function definition(): array
    {
        return [
            'user_id' => null,                                                  // Sin usuario por defecto (anónimo)
            'token_id' => null,                                                 // Sin token por defecto
            'method' => $this->faker->randomElement(['GET', 'POST', 'PUT', 'DELETE']), // Método HTTP aleatorio
            'endpoint' => '/api/' . $this->faker->word,                        // Endpoint de API simulado
            'ip_address' => $this->faker->ipv4,                                // Dirección IP realista
            'status_code' => $this->faker->randomElement([200, 201, 400, 404, 500]), // Código de estado variado
            'requested_at' => $this->faker->dateTimeBetween('-1 month', 'now'), // Timestamp del último mes
        ];
    }

    /**
     * Configura la factory para crear un log con usuario asociado.
     * 
     * Este estado asocia el log de API con un usuario autenticado,
     * útil para testing de actividad de usuarios registrados,
     * auditoría de acciones y análisis de comportamiento de usuarios.
     * 
     * @return static Instancia de factory con usuario asociado
     */
    public function withUser(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'user_id' => User::factory(),                                   // Usuario usando UserFactory
            ];
        });
    }

    /**
     * Configura la factory para crear un log exitoso.
     * 
     * Este estado configura el log con códigos de estado exitosos,
     * útil para testing de funcionalidades correctas de API,
     * análisis de requests exitosos y verificación de operaciones válidas.
     * 
     * @return static Instancia de factory con respuesta exitosa
     */
    public function successful(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status_code' => $this->faker->randomElement([200, 201]),       // Códigos de éxito
            ];
        });
    }

    /**
     * Configura la factory para crear un log fallido.
     * 
     * Este estado configura el log con códigos de estado de error,
     * útil para testing de manejo de errores, análisis de fallos
     * y verificación de respuestas de error de la API.
     * 
     * @return static Instancia de factory con respuesta fallida
     */
    public function failed(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status_code' => $this->faker->randomElement([400, 404, 500]),  // Códigos de error
            ];
        });
    }
}
