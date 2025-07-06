<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Commenter;
use App\Models\Post;
use App\Enums\CommentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory CommentFactory - Generación de datos de prueba para comentarios del CMS
 * 
 * Esta factory genera datos de prueba realistas para el modelo Comment,
 * proporcionando métodos para crear comentarios con diferentes estados
 * de moderación y configuraciones. Es esencial para testing del sistema
 * de comentarios, moderación y interacción de usuarios.
 * 
 * Funcionalidades principales:
 * - Generación de comentarios con contenido realista usando Faker
 * - Estados específicos para diferentes niveles de moderación
 * - Asociación automática con posts y comentaristas
 * - Datos de contacto realistas para comentaristas
 * - Contenido variado y apropiado para comentarios
 * - Estado de moderación configurable
 * 
 * Características técnicas:
 * - Extiende Factory de Laravel para funcionalidad estándar
 * - Utiliza Faker para contenido realista y variado
 * - Implementa estados para diferentes configuraciones de moderación
 * - Relaciones automáticas con Post y Commenter factories
 * - Generación de datos de contacto seguros
 * - Estado por defecto pendiente de moderación
 * 
 * Estados disponibles:
 * - pending(): Comentario pendiente de moderación (por defecto)
 * - approved(): Comentario aprobado y visible
 * - rejected(): Comentario rechazado por moderación
 * - spam(): Comentario marcado como spam
 * 
 * Campos generados:
 * - post_id: ID del post (usando PostFactory)
 * - commenter_id: ID del comentarista (usando CommenterFactory)
 * - name: Nombre del comentarista usando Faker
 * - email: Email seguro del comentarista
 * - content: Contenido del comentario realista
 * - status: Estado de moderación (por defecto 'pending')
 * 
 * Casos de uso:
 * - Testing de sistema de comentarios
 * - Seeding de interacciones para desarrollo
 * - Generación de datos para demos
 * - Testing de moderación de contenido
 * - Pruebas de notificaciones de comentarios
 * - Testing de relaciones entre modelos
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 * @package Database\Factories
 * @author Luis Cajigas
 * @version 1.0
 */
class CommentFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     * 
     * Define explícitamente qué modelo será creado por esta factory,
     * asegurando la correcta asociación entre factory y modelo.
     *
     * @var string Clase del modelo Comment
     */
    protected $model = Comment::class;

    /**
     * Define el estado por defecto del modelo.
     * 
     * Establece los valores por defecto para todos los campos del modelo Comment,
     * utilizando Faker para generar contenido realista y variado. Configura
     * un comentario pendiente de moderación con relaciones automáticas.
     * 
     * Configuración por defecto:
     * - Comentario pendiente de moderación
     * - Contenido realista generado con Faker
     * - Datos de contacto seguros del comentarista
     * - Relaciones automáticas con Post y Commenter
     * - Estado de moderación configurable
     *
     * @return array<string, mixed> Array con los atributos por defecto del comentario
     */
    public function definition(): array
    {
        // Obtener o crear un Commenter
        $commenter = Commenter::factory()->create();
        
        return [
            'post_id' => Post::factory(),                                       // Post usando PostFactory
            'commenter_id' => Commenter::factory(),                            // Comentarista usando CommenterFactory
            'name' => $this->faker->name(),                                    // Nombre realista del comentarista
            'email' => $this->faker->safeEmail(),                              // Email seguro del comentarista
            'content' => $this->faker->paragraph,                              // Contenido del comentario realista
            'status' => 'pending',                                             // Pendiente de moderación por defecto
        ];
    }

    /**
     * Indica que el comentario está pendiente de moderación.
     * 
     * Este estado configura explícitamente el comentario como pendiente,
     * útil para testing de flujos de moderación y verificación de
     * comentarios que requieren aprobación antes de ser visibles.
     * 
     * @return static Instancia de factory con comentario pendiente
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Indica que el comentario está aprobado.
     * 
     * Este estado configura el comentario como aprobado y visible,
     * útil para testing de funcionalidades de comentarios públicos,
     * listados de comentarios y verificación de visibilidad.
     * 
     * @return static Instancia de factory con comentario aprobado
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    /**
     * Indica que el comentario está rechazado.
     * 
     * Este estado configura el comentario como rechazado por moderación,
     * útil para testing de funcionalidades de moderación, filtros de
     * contenido y verificación de restricciones de visibilidad.
     * 
     * @return static Instancia de factory con comentario rechazado
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    /**
     * Indica que el comentario está marcado como spam.
     * 
     * Este estado configura el comentario como spam detectado,
     * útil para testing de sistemas anti-spam, filtros automáticos
     * y verificación de funcionalidades de protección.
     * 
     * @return static Instancia de factory con comentario marcado como spam
     */
    public function spam(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'spam',
        ]);
    }
}
