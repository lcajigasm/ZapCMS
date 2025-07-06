<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Commenter;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Seeder CommentSeeder - Creación de comentarios realistas para el blog
 * 
 * Este seeder genera comentarios realistas y variados para los posts
 * del blog, creando comentaristas con diferentes niveles de confianza
 * y contenido diverso que simula interacciones reales de usuarios.
 * Proporciona una base sólida para testing del sistema de comentarios.
 * 
 * Funcionalidades principales:
 * - Creación de comentaristas con diferentes perfiles de confianza
 * - Generación de comentarios realistas y variados por categorías
 * - Asignación inteligente de comentarios a posts publicados
 * - Configuración de fechas realistas para los comentarios
 * - Manejo de transacciones para integridad de datos
 * - Sistema de logging para debugging y monitoreo
 * 
 * Características técnicas:
 * - Extiende Seeder de Laravel para funcionalidad estándar
 * - Utiliza transacciones de BD para integridad de datos
 * - Implementa manejo de errores con try-catch y rollback
 * - Configuración de tipos estrictos con declare(strict_types=1)
 * - Logging detallado para debugging y monitoreo
 * - Verificación de existencia para evitar duplicados
 * 
 * Comentaristas creados:
 * - Ana Martínez (confiable): Comentarios automáticamente aprobados
 * - Carlos Rodríguez (confiable): Sin moderación requerida
 * - Laura Sánchez (regular): Requiere moderación
 * - Javier López (regular): Comentarios pendientes de aprobación
 * - Elena García (confiable): Comentarios automáticamente aprobados
 * - Miguel Fernández (regular): Requiere moderación
 * 
 * Categorías de comentarios:
 * - Positivos: Elogios y agradecimientos por el contenido
 * - Preguntas: Consultas técnicas y solicitudes de información
 * - Sugerencias: Propuestas de mejora y nuevas funcionalidades
 * - Problemas/Soluciones: Experiencias y resolución de issues
 * 
 * Casos de uso:
 * - Testing del sistema de comentarios y moderación
 * - Generación de interacciones realistas para demos
 * - Simulación de actividad de usuarios en el blog
 * - Testing de notificaciones y workflows de comentarios
 * - Evaluación de rendimiento con contenido variado
 * 
 * @package Database\Seeders
 * @author Luis Cajigas
 * @version 1.0
 */
class CommentSeeder extends Seeder
{
    /**
     * Ejecuta el seeding de comentarios de la base de datos.
     * 
     * Crea comentaristas con diferentes perfiles y genera comentarios
     * realistas para los posts publicados del blog. Utiliza transacciones
     * para garantizar la integridad de los datos y proporciona feedback
     * detallado del proceso de creación.
     * 
     * Proceso de creación:
     * 1. Obtiene posts publicados disponibles para comentar
     * 2. Crea comentaristas con diferentes niveles de confianza
     * 3. Selecciona posts aleatoriamente para añadir comentarios
     * 4. Genera comentarios variados por categorías temáticas
     * 5. Asigna fechas realistas a los comentarios
     * 
     * Manejo de errores:
     * - Transacciones de BD con rollback automático
     * - Logging detallado de errores para debugging
     * - Verificaciones de integridad antes de proceder
     * - Feedback informativo durante todo el proceso
     * 
     * @return void
     * @throws \Exception Si ocurre un error durante la creación de comentarios
     */
    public function run(): void
    {
        try {
            DB::beginTransaction();
            $this->command->info('Iniciando CommentSeeder...');
            
            // Obtener todos los posts publicados disponibles para comentar
            $posts = Post::where('is_published', true)->get();
            
            if ($posts->isEmpty()) {
                $this->command->error('No se encontraron posts publicados para añadir comentarios.');
                return;
            }
            
            // Crear comentaristas con diferentes perfiles de confianza
            $commenters = [
                ['name' => 'Ana Martínez', 'email' => 'ana.martinez@example.com', 'is_trusted' => true],
                ['name' => 'Carlos Rodríguez', 'email' => 'carlos.rodriguez@example.com', 'is_trusted' => true],
                ['name' => 'Laura Sánchez', 'email' => 'laura.sanchez@example.com', 'is_trusted' => false],
                ['name' => 'Javier López', 'email' => 'javier.lopez@example.com', 'is_trusted' => false],
                ['name' => 'Elena García', 'email' => 'elena.garcia@example.com', 'is_trusted' => true],
                ['name' => 'Miguel Fernández', 'email' => 'miguel.fernandez@example.com', 'is_trusted' => false],
            ];
            
            $commenterObjects = [];
            foreach ($commenters as $commenterData) {
                // Verificar si el comentarista ya existe para evitar duplicados
                $commenter = Commenter::where('email', $commenterData['email'])->first();
                
                if (!$commenter) {
                    // Crear nuevo comentarista con configuración completa
                    $commenter = new Commenter();
                    $commenter->name = $commenterData['name'];                   // Nombre del comentarista
                    $commenter->email = $commenterData['email'];                // Email único
                    $commenter->is_trusted = $commenterData['is_trusted'];      // Nivel de confianza
                    $commenter->token = Str::random(64);                        // Token único de verificación
                    $commenter->save();
                }
                
                $commenterObjects[] = $commenter;
            }
            
            $this->command->info('Comentaristas creados: ' . count($commenterObjects));
            
            // Verificar que haya suficientes posts para añadir comentarios
            if ($posts->count() < 1) {
                $this->command->warn('No hay suficientes posts para añadir comentarios. Se necesita al menos 1 post.');
                DB::commit();
                return;
            }
            
            // Seleccionar posts aleatoriamente para añadir comentarios (máximo 4)
            $postsToSelect = min(4, $posts->count());
            $selectedPosts = $posts->random($postsToSelect);
            $this->command->info('Seleccionados ' . $selectedPosts->count() . ' posts para añadir comentarios');
            
            // Contenido de comentarios organizados por categorías temáticas
            $commentContents = [
                // Comentarios positivos - Elogios y agradecimientos
                [
                    'Me ha encantado este artículo. Explica de manera muy clara cómo configurar las diferentes funcionalidades de zapcms. ¡Muchas gracias por compartir esta información!',
                    'Excelente guía paso a paso. Especialmente útil la sección sobre gestión de API y tokens, algo que siempre me resultó complicado de entender.',
                    'Las capturas de pantalla son muy útiles para seguir el proceso. Ojalá hubiera tenido esta guía cuando empecé a usar zapcms.',
                    'Como administrador de varios sitios, encuentro este artículo especialmente valioso. Las explicaciones sobre SEO y traducciones son justo lo que necesitaba.',
                ],
                // Preguntas - Consultas técnicas y solicitudes de información
                [
                    '¿Es posible configurar más de un idioma al mismo tiempo? Me gustaría tener mi sitio en español e inglés simultáneamente.',
                    '¿Cuál es la mejor práctica para gestionar los comentarios cuando tienes mucho tráfico? ¿Existe alguna forma de moderar automáticamente cierto contenido?',
                    'Gran artículo. Me pregunto si hay alguna manera de integrar estas funcionalidades con WordPress o si zapcms ofrece alguna herramienta de migración.',
                    '¿Se pueden personalizar los tokens de API para que expiren después de cierto tiempo? Sería útil para proyectos con requisitos de seguridad específicos.',
                ],
                // Sugerencias - Propuestas de mejora y nuevas funcionalidades
                [
                    'Sería útil tener una sección sobre cómo optimizar el rendimiento cuando el sitio crece. Quizás podrían hacer un artículo específico sobre eso.',
                    'Sugiero añadir más información sobre la parte de seguridad. En estos tiempos, es crucial entender cómo proteger adecuadamente un CMS.',
                    'Me gustaría ver una comparativa entre zapcms y otros CMS populares. Eso ayudaría a los nuevos usuarios a entender mejor sus ventajas específicas.',
                    'El artículo está muy bien, pero echo en falta ejemplos prácticos de uso de la API. Quizás podrían expandir esa sección con algunos casos de uso comunes.',
                ],
                // Problemas/Soluciones - Experiencias y resolución de issues
                [
                    'Estuve teniendo problemas con la configuración de SEO, pero siguiendo estos pasos logré solucionarlo. Un consejo adicional: revisen siempre el sitemap después de cualquier cambio importante.',
                    'Al principio tuve dificultades para entender cómo funcionaban las traducciones, pero este artículo lo explica perfectamente. Gracias por aclararlo.',
                    'Encontré un pequeño error al configurar los tokens de API siguiendo estos pasos. Hay que asegurarse de limpiar la caché después de crear nuevos tokens para que funcionen correctamente.',
                    'Para aquellos que tienen problemas con los comentarios: asegúrense de que la configuración de correo está bien establecida, de lo contrario, las notificaciones no funcionarán.',
                ]
            ];
            
            $commentCount = 0;
            foreach ($selectedPosts as $index => $post) {
                // Seleccionar comentaristas aleatorios para cada post (2-4 comentarios por post)
                $postCommenters = collect($commenterObjects)->random(rand(2, min(4, count($commenterObjects))));
                
                foreach ($postCommenters as $commenterIndex => $commenter) {
                    // Seleccionar contenido de comentario por categoría temática
                    $categoryIndex = $commenterIndex % count($commentContents);
                    $content = $commentContents[$categoryIndex][array_rand($commentContents[$categoryIndex])];
                    
                    Comment::create([
                        'post_id' => $post->id,                                 // Post al que pertenece el comentario
                        'commenter_id' => $commenter->id,                       // Comentarista que escribió
                        'content' => $content,                                  // Contenido del comentario
                        'created_at' => now()->subDays(rand(1, 30))->addHours(rand(1, 23)), // Fecha realista
                    ]);
                    $commentCount++;
                }
                
                $this->command->info("Añadidos comentarios al post: {$post->title}");
            }
            
            $this->command->info("Total de comentarios creados: {$commentCount}");
            $this->command->info('CommentSeeder completado exitosamente.');
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en CommentSeeder: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            $this->command->error('Error al ejecutar CommentSeeder: ' . $e->getMessage());
            throw $e; // Re-lanzar la excepción para debugging
        }
    }
}
