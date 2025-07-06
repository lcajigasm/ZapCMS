<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\PageVisit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * Factory PageVisitFactory - Generación de datos de prueba para visitas de páginas del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo PageVisit,
 * proporcionando métodos para crear registros de visitas con diferentes
 * configuraciones de dispositivos, usuarios y contextos. Es fundamental
 * para testing del sistema de analytics, métricas web y análisis de tráfico.
 * 
 * Funcionalidades principales:
 * - Generación de visitas con datos técnicos realistas usando Faker
 * - Estados específicos para diferentes tipos de dispositivos
 * - Configuración de usuarios autenticados y anónimos
 * - Datos de navegador y sistema operativo variados
 * - Información geográfica y de resolución de pantalla
 * - Métricas de tiempo de permanencia y referencia
 * - Configuración de visitas únicas y recurrentes
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para datos realistas y variados
 * - Implementa estados para diferentes configuraciones de dispositivo
 * - Generación de datos técnicos completos (User Agent, IP, etc.)
 * - Configuración opcional de relaciones con User
 * - Timestamps realistas con variación temporal
 * 
 * Estados disponibles:
 * - anonymous(): Visita sin usuario autenticado
 * - byUser(): Visita de usuario específico o generado
 * - unique(): Visita marcada como única (primera vez)
 * - mobile(): Visita desde dispositivo móvil
 * - desktop(): Visita desde dispositivo de escritorio
 * 
 * Campos generados:
 * - url: URL visitada realista
 * - route_name: Nombre de ruta (home, page, post, null)
 * - visitable_type/id: Polimórfico para contenido visitado
 * - ip_address: Dirección IP realista (IPv4)
 * - user_agent: User Agent del navegador realista
 * - referer_url: URL de referencia (opcional)
 * - duration_seconds: Duración de visita (1-600 segundos)
 * - device_data: Datos adicionales del dispositivo
 * - browser: Navegador (Chrome, Firefox, Safari, Edge)
 * - browser_version: Versión del navegador (formato x.x.x)
 * - operating_system: SO (Windows, macOS, Linux, iOS, Android)
 * - device_type: Tipo de dispositivo (Desktop, Mobile, Tablet)
 * - screen_width/height: Resolución de pantalla realista
 * - country/city: Ubicación geográfica
 * - user_id: ID del usuario (opcional)
 * - is_unique: Indicador de visita única
 * - visited_at: Timestamp de visita (últimos 30 días)
 * 
 * Casos de uso:
 * - Testing de sistema de analytics web
 * - Seeding de métricas para desarrollo
 * - Generación de datos para demos de estadísticas
 * - Testing de detección de dispositivos
 * - Pruebas de análisis de comportamiento de usuarios
 * - Testing de geolocalización y segmentación
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PageVisit>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class PageVisitFactory extends Factory
{
    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo PageVisit,
     * utilizando Faker para generar datos realistas de visitas web. Configura
     * una visita anónima con datos técnicos completos y variados.
     * 
     * Configuración por defecto:
     * - Visita anónima sin usuario asociado
     * - URL y datos técnicos realistas
     * - Información completa de dispositivo y navegador
     * - Datos geográficos y de resolución variados
     * - Duración de visita realista (1-10 minutos)
     * - Timestamp de visita dentro de los últimos 30 días
     *
     * @return array<string, mixed> Array con los atributos por defecto de la visita
     */
    public function definition(): array
    {
        return [
            'url' => $this->faker->url(),                                       // URL visitada realista
            'route_name' => $this->faker->randomElement([null, 'home', 'page', 'post']), // Ruta opcional
            'visitable_type' => null,                                           // Tipo polimórfico (opcional)
            'visitable_id' => null,                                             // ID polimórfico (opcional)
            'ip_address' => $this->faker->ipv4(),                              // Dirección IP realista
            'user_agent' => $this->faker->userAgent(),                         // User Agent del navegador
            'referer_url' => $this->faker->randomElement([null, $this->faker->url()]), // URL de referencia opcional
            'duration_seconds' => $this->faker->numberBetween(1, 600),         // Duración 1-10 minutos
            'device_data' => null,                                              // Datos adicionales del dispositivo
            'browser' => $this->faker->randomElement(['Chrome', 'Firefox', 'Safari', 'Edge']), // Navegador popular
            'browser_version' => $this->faker->numerify('#.#.#'),              // Versión del navegador
            'operating_system' => $this->faker->randomElement(['Windows', 'macOS', 'Linux', 'iOS', 'Android']), // SO común
            'device_type' => $this->faker->randomElement(['Desktop', 'Mobile', 'Tablet']), // Tipo de dispositivo
            'screen_width' => $this->faker->numberBetween(320, 2560),          // Ancho de pantalla realista
            'screen_height' => $this->faker->numberBetween(480, 1600),         // Alto de pantalla realista
            'country' => $this->faker->country(),                              // País de origen
            'city' => $this->faker->city(),                                    // Ciudad de origen
            'user_id' => null,                                                  // Sin usuario por defecto (anónimo)
            'is_unique' => $this->faker->boolean(),                            // Visita única aleatoria
            'visited_at' => Carbon::now()->subHours($this->faker->numberBetween(1, 720)), // Últimos 30 días
        ];
    }

    /**
     * Configura la visita como anónima (sin usuario autenticado).
     * 
     * Este estado configura explícitamente la visita como anónima,
     * útil para testing de analytics de visitantes no registrados,
     * métricas de tráfico público y análisis de audiencia general.
     *
     * @return static Instancia de factory con visita anónima
     */
    public function anonymous(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
        ]);
    }

    /**
     * Configura la visita para un usuario autenticado.
     * 
     * Este estado asocia la visita con un usuario específico o genera uno nuevo,
     * útil para testing de analytics de usuarios registrados, seguimiento
     * de comportamiento y análisis de engagement de usuarios.
     *
     * @param User|null $user Usuario específico o null para generar uno nuevo
     * @return static Instancia de factory con usuario asociado
     */
    public function byUser(?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user ? $user->id : User::factory(),                  // Usuario específico o generado
        ]);
    }

    /**
     * Configura la visita como única (primera visita).
     * 
     * Este estado marca la visita como única del visitante,
     * útil para testing de métricas de nuevos visitantes,
     * análisis de adquisición y cálculo de tasas de conversión.
     *
     * @return static Instancia de factory con visita única
     */
    public function unique(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_unique' => true,
        ]);
    }

    /**
     * Configura la visita como dispositivo móvil.
     * 
     * Este estado configura la visita con características de dispositivo móvil,
     * útil para testing de analytics móviles, responsive design
     * y análisis de comportamiento en dispositivos móviles.
     *
     * @return static Instancia de factory con configuración móvil
     */
    public function mobile(): static
    {
        return $this->state(fn (array $attributes) => [
            'device_type' => 'Mobile',                                          // Tipo móvil
            'screen_width' => $this->faker->numberBetween(320, 480),           // Ancho móvil típico
            'screen_height' => $this->faker->numberBetween(480, 900),          // Alto móvil típico
        ]);
    }

    /**
     * Configura la visita como dispositivo de escritorio.
     * 
     * Este estado configura la visita con características de dispositivo de escritorio,
     * útil para testing de analytics de desktop, interfaces tradicionales
     * y análisis de comportamiento en pantallas grandes.
     *
     * @return static Instancia de factory con configuración de escritorio
     */
    public function desktop(): static
    {
        return $this->state(fn (array $attributes) => [
            'device_type' => 'Desktop',                                         // Tipo escritorio
            'screen_width' => $this->faker->numberBetween(1024, 2560),         // Ancho desktop típico
            'screen_height' => $this->faker->numberBetween(768, 1600),         // Alto desktop típico
        ]);
    }
}
