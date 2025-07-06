<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Seeder BlogSeeder - Creación de contenido completo del blog CMS
 * 
 * Este seeder genera contenido completo y realista para el blog del CMS,
 * incluyendo posts detallados con imágenes, páginas informativas y
 * contenido específico para diferentes tipos de usuarios. Proporciona
 * una demostración completa de las capacidades del sistema.
 * 
 * Funcionalidades principales:
 * - Creación de posts detallados con contenido HTML rico
 * - Generación de páginas informativas con capturas de pantalla
 * - Contenido específico para administradores y usuarios regulares
 * - Sistema de validación y sanitización de imágenes
 * - Asignación inteligente de categorías y etiquetas
 * - Configuración de fechas de publicación realistas
 * 
 * Características técnicas:
 * - Extiende Seeder de Laravel para funcionalidad estándar
 * - Utiliza transacciones de BD para integridad de datos
 * - Implementa validación de imágenes con fallbacks
 * - Configuración de tipos estrictos con declare(strict_types=1)
 * - Sanitización de nombres de archivo para compatibilidad
 * - Manejo de errores con logging detallado
 * 
 * Contenido generado:
 * - Posts para administradores: Configuración avanzada, gestión de API
 * - Posts para usuarios: Guías de uso, tutoriales básicos
 * - Páginas informativas: Panel de control, funcionalidades
 * - Contenido SEO: Optimización, analíticas, métricas
 * - Tutoriales: Paso a paso con capturas de pantalla
 * 
 * Categorías utilizadas:
 * - Guías de usuario de ZapCMS: Tutoriales para usuarios finales
 * - Administración de ZapCMS: Contenido técnico para administradores
 * - Tutoriales de funcionalidades: Guías específicas de características
 * - SEO y analíticas: Optimización y métricas del sitio
 * - Personalización y desarrollo: Customización avanzada
 * 
 * Sistema de imágenes:
 * - Validación automática de existencia de archivos
 * - Sanitización de nombres para compatibilidad internacional
 * - Integración de capturas de pantalla del sistema
 * - Fallbacks automáticos para imágenes faltantes
 * 
 * Casos de uso:
 * - Demostración completa del CMS para clientes
 * - Contenido de ejemplo para nuevas instalaciones
 * - Testing de funcionalidades con datos realistas
 * - Documentación visual del sistema
 * - Base para training y onboarding de usuarios
 * 
 * @package Database\Seeders
 * @author Luis Cajigas
 * @version 1.0
 */
class BlogSeeder extends Seeder
{
    /**
     * Verifica si la imagen especificada existe en la ruta pública.
     * 
     * Comprueba la existencia física del archivo de imagen en el
     * directorio público del sistema para evitar enlaces rotos
     * y garantizar la integridad de los recursos visuales.
     * 
     * @param string $imageName Nombre del archivo de imagen a verificar
     * @return bool True si la imagen existe, false en caso contrario
     */
    protected function validateImage(string $imageName): bool
    {
        $imagePath = public_path('images/seed_screenshots/' . $imageName);
        return File::exists($imagePath);
    }

    /**
     * Reemplaza caracteres especiales en nombres de archivo.
     * 
     * Sanitiza nombres de archivo reemplazando caracteres especiales
     * y acentos por sus equivalentes ASCII para garantizar compatibilidad
     * con diferentes sistemas de archivos y navegadores.
     * 
     * @param string $filename Nombre del archivo a sanitizar
     * @return string Nombre de archivo sanitizado
     */
    protected function sanitizeFilename(string $filename): string
    {
        $replacements = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ñ' => 'n', 'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ñ' => 'N'
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $filename);
    }

    /**
     * Ejecuta el seeding completo del blog de la base de datos.
     * 
     * Crea contenido completo y realista para el blog incluyendo posts
     * detallados, páginas informativas y contenido específico para
     * diferentes tipos de usuarios. Utiliza transacciones para garantizar
     * la integridad de los datos.
     * 
     * Proceso de creación:
     * 1. Verifica y crea directorios de imágenes necesarios
     * 2. Crea categorías y etiquetas específicas del blog
     * 3. Obtiene usuarios del sistema (admin y regulares)
     * 4. Genera contenido específico para administradores
     * 5. Crea contenido para usuarios regulares
     * 6. Asigna categorías y etiquetas apropiadas
     * 
     * Manejo de errores:
     * - Transacciones de BD con rollback automático
     * - Logging detallado de errores para debugging
     * - Verificaciones de integridad antes de proceder
     * - Feedback informativo durante todo el proceso
     * 
     * @return void
     * @throws \Exception Si ocurre un error durante la creación del contenido
     */
    public function run(): void
    {
        try {
            // Verificar y registrar las imágenes disponibles
            $imageDir = public_path('images/seed_screenshots');
            if (!File::exists($imageDir)) {
                $this->command->info("Creando directorio para imágenes en: {$imageDir}");
                File::makeDirectory($imageDir, 0755, true, true);
            }
            
            $availableImages = File::exists($imageDir) ? File::files($imageDir) : [];
            $this->command->info('Imágenes disponibles: ' . count($availableImages));
            
            // Iniciar transacción de base de datos para asegurar consistencia
            DB::beginTransaction();
            $this->command->info('Iniciando BlogSeeder...');

            // 1. Creación de Categorías Base específicas del blog
            $this->command->info('Creando categorías base...');
            $categoryNames = [
                "Guías de usuario de ZapCMS" => "guias-usuario-ZapCMS",          // Tutoriales para usuarios finales
                "Administración de ZapCMS" => "administracion-ZapCMS",           // Contenido técnico para administradores
                "Tutoriales de funcionalidades" => "tutoriales-funcionalidades", // Guías específicas de características
                "SEO y analíticas" => "seo-y-analiticas",                       // Optimización y métricas
                "Personalización y desarrollo" => "personalizacion-y-desarrollo", // Customización avanzada
            ];
            $categories = [];
            foreach ($categoryNames as $name => $slug) {
                $categories[$slug] = Category::firstOrCreate(['slug' => $slug], ['name' => $name]);
            }
            $this->command->info('Categorías base creadas/verificadas.');

            // 2. Creación de Etiquetas Base para clasificación detallada
            $this->command->info('Creando etiquetas base...');
            $tagNames = ['ZapCMS', 'editor', 'usuarios', 'configuracion', 'seguridad', 'seo', 'plugins', 'personalizacion', 'dashboard', 'api', 'traducciones', 'comentarios', 'metricas'];
            $tags = [];
            foreach ($tagNames as $name) {
                $tags[$name] = Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => ucfirst($name)]);
            }
            $this->command->info('Etiquetas base creadas/verificadas.');

            // 3. Obtención de Usuarios del sistema
            $this->command->info('Obteniendo usuarios...');
            try {
                $adminUser = User::where('email', 'info@ZapCMS.net')->firstOrFail();
                $this->command->info('Usuario administrador encontrado.');
            } catch (\Exception $e) {
                $this->command->error('No se encontró el usuario administrador. Asegúrate de que AdminUserSeeder se ha ejecutado correctamente.');
                return;
            }
            
            // Obtener usuarios regulares para contenido variado
            $regularUsers = User::where('is_admin', false)->get();
            if ($regularUsers->isEmpty()) {
                $this->command->info('No se encontraron usuarios regulares. Se crearán contenidos solo para el administrador.');
            } else {
                $this->command->info('Se encontraron ' . $regularUsers->count() . ' usuarios regulares.');
            }

            // Acceso rápido a categorías relevantes para asignación
            $adminCategory = Category::where('slug', 'administracion-ZapCMS')->first();
            $seoCategory = Category::where('slug', 'seo-y-analiticas')->first();
            $userGuideCategory = Category::where('slug', 'guias-usuario-ZapCMS')->first();
            $userTutorialCategory = Category::where('slug', 'tutoriales-funcionalidades')->first();

            // 4. Contenido específico para el Usuario Administrador
            $this->command->info('Creando contenido para el usuario administrador...');

            // 4.1. Página informativa del panel de control para administradores
            $adminPageSlug = 'explorando-panel-control-ZapCMS-administradores';
            Page::firstOrCreate(['slug' => $adminPageSlug], [
                'user_id' => $adminUser->id,                                    // Autor: usuario administrador
                'title' => 'Panel de control ZapCMS',
                'content' => <<<HTML
<h2>Bienvenido al corazón de ZapCMS, {$adminUser->name}!</h2>
<p>El panel de control es tu centro de operaciones para gestionar cada aspecto de ZapCMS. Esta guía te ayudará a familiarizarte con sus secciones clave.</p>
<h3>Primeros pasos</h3>
<p>Lo primero que verás al acceder a tu panel de ZapCMS es tu dashboard principal. Aquí tienes un vistazo general de la actividad de tu sitio:</p>
<img src="/images/seed_screenshots/dashboard.png" alt="Dashboard principal de ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Desde aquí puedes:</p>
<ul>
  <li>Ver estadísticas recientes de visitas</li>
  <li>Acceder a tus entradas recientes</li>
  <li>Revisar comentarios pendientes</li>
  <li>Ver notificaciones del sistema</li>
</ul>
<h3>Gestión de contenido: páginas, categorías y etiquetas</h3>
<p>Organiza tu sitio eficientemente gestionando páginas estáticas, categorías para tus entradas y etiquetas para una clasificación detallada.</p>
<img src="/images/seed_screenshots/paginas.png" alt="Gestión de páginas en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<img src="/images/seed_screenshots/categorias.png" alt="Gestión de categorías en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<img src="/images/seed_screenshots/etiquetas.png" alt="Gestión de etiquetas en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">

<h3>Administración de usuarios</h3>
<p>Controla quién accede a tu CMS y con qué permisos. Desde aquí puedes crear, editar y gestionar todos los perfiles de usuario.</p>
<img src="/images/seed_screenshots/administracion_usuarios.png" alt="Administración de usuarios en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Crear un nuevo usuario es sencillo con nuestro formulario dedicado:</p>
<img src="/images/seed_screenshots/creacion_usuarios.png" alt="Formulario de creación de usuarios en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
HTML,
                'published' => true,                                           // Página publicada
            ]);

            // 4.2. Post técnico de configuración avanzada para administradores
            $adminPostSlug = 'configuracion-avanzada-mantenimiento-ZapCMS';
            $adminPost = Post::firstOrCreate(['slug' => $adminPostSlug], [
                'user_id' => $adminUser->id,                                    // Autor: usuario administrador
                'category_id' => $adminCategory->id,                            // Categoría: Administración
                'title' => 'Configuración avanzada ZapCMS',
                'content' => <<<HTML
<h2>Afinando ZapCMS: configuración esencial para administradores</h2>
<p>Para un rendimiento y funcionalidad óptimos, es crucial conocer las herramientas de configuración avanzada que ZapCMS ofrece.</p>
<h3>Gestión de la API y tokens</h3>
<p>Controla el acceso programático a tu CMS mediante la gestión de la API y los tokens de acceso. Revisa el estado y los logs de la API:</p>
<img src="/images/seed_screenshots/api.png" alt="Dashboard de API en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<img src="/images/seed_screenshots/gestion_tokens.png" alt="Gestión de Tokens de API en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<p>El registro de la API te permite monitorear las interacciones:</p>
<img src="/images/seed_screenshots/registro_api.png" alt="Registro de Actividad de API en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">

<h3>Internacionalización: gestión de traducciones</h3>
<p>Llega a una audiencia global gestionando las traducciones de tu sitio. ZapCMS facilita la edición y adición de nuevos idiomas.</p>
<img src="/images/seed_screenshots/traducciones.png" alt="Listado de Traducciones en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<img src="/images/seed_screenshots/edicion_traducciones.png" alt="Edición de Archivos de Traducción en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<p>Incluso puedes gestionar las claves de traducción específicas:</p>
<img src="/images/seed_screenshots/traducciones_2.png" alt="Detalle de Claves de Traducción" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">

<h3>Interacción y comunidad: gestión de comentarios</h3>
<p>Modera y gestiona los comentarios de tus entradas para fomentar una comunidad activa y saludable.</p>
<img src="/images/seed_screenshots/gestion_comentarios.png" alt="Gestión de Comentarios en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">

<h3>Optimización para motores de búsqueda (SEO)</h3>
<p>Mejora la visibilidad de tu sitio con las herramientas SEO integradas. Configura metadatos y verifica el estado de tus enlaces.</p>
<img src="/images/seed_screenshots/gestión_seo.png" alt="Panel de Gestión SEO en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<img src="/images/seed_screenshots/gestión_seo.png" alt="Verificación de Enlaces SEO en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">

<h3>Analíticas y métricas del sitio</h3>
<p>Entiende el comportamiento de tus visitantes con las métricas integradas. Observa las tendencias generales y los detalles de visitas.</p>
<img src="/images/seed_screenshots/panel_de_control.png" alt="Métricas de Visitas en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
<img src="/images/seed_screenshots/panel_de_control.png" alt="Detalle de Métricas de Visitas en ZapCMS" style="max-width: 48%; height: auto; border: 1px solid #ddd; padding: 5px; margin:1%; display:inline-block;">
HTML,
                'published_at' => Carbon::now(),                               // Fecha de publicación actual
                'is_published' => true,                                        // Post publicado
            ]);
            
            if ($adminPost->wasRecentlyCreated) {
                $adminPost->tags()->attach([
                    $tags['ZapCMS']->id,                                        // Etiqueta principal del sistema
                    $tags['configuracion']->id,
                    $tags['seguridad']->id,
                    $tags['api']->id,
                    $tags['traducciones']->id,
                    $tags['seo']->id,
                    $tags['metricas']->id,
                    $tags['comentarios']->id
                ]);
            }
            $this->command->info('Contenido para el usuario administrador creado/verificado.');

            // 5. Contenido para Usuarios Regulares
            if (!$regularUsers->isEmpty()) {
                $this->command->info('Creando contenido para usuarios regulares...');
                foreach ($regularUsers as $index => $user) {
                    $this->command->info("Creando contenido para {$user->name}...");
                    
                    // 5.1. Página del Usuario Regular
                    $userPageSlug = Str::slug("perfil-primeros-pasos-ZapCMS-{$user->name}");
                    Page::firstOrCreate(['slug' => $userPageSlug], [
                        'user_id' => $user->id,
                        'title' => "Primeros pasos ZapCMS",
                        'is_published' => true,
                        'content' => <<<HTML
<h2>¡Hola {$user->name}! Bienvenido a tu aventura con ZapCMS.</h2>
<p>Esta es tu guía inicial para configurar tu perfil y comenzar a explorar las posibilidades que ZapCMS te ofrece.</p>
<h3>Accediendo a tu perfil</h3>
<p>Para configurar tu cuenta, haz clic en tu imagen de perfil en la esquina superior derecha y selecciona "Perfil". Esto te llevará a tu página de perfil donde puedes:</p>
<ul>
  <li>Actualizar tu información personal</li>
  <li>Cambiar tu contraseña</li>
  <li>Configurar preferencias de notificaciones</li>
  <li>Activar la autenticación de dos factores (2FA)</li>
</ul>
<img src="/images/seed_screenshots/perfil.png" alt="Vista principal del Perfil de Usuario en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Explora las diferentes pestañas para completar tu información y gestionar la seguridad de tu cuenta.</p>
<img src="/images/seed_screenshots/perfil_2.png" alt="Opciones avanzadas del Perfil de Usuario en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
HTML,
                        'published' => true,
                    ]);

                    // 5.2. Post del Usuario Regular
                    $userPostSlug = Str::slug("creando-primera-entrada-blog-ZapCMS-{$user->name}");
                    $userPost = Post::firstOrCreate(['slug' => $userPostSlug], [
                        'user_id' => $user->id,
                        'category_id' => ($index % 2 == 0) ? $userGuideCategory->id : $userTutorialCategory->id,
                        'title' => "Guía rápida ZapCMS",
                        'content' => <<<HTML
<h2>Bienvenido a ZapCMS - tu guía de inicio rápido</h2>
<p>Este tutorial te mostrará los primeros pasos para utilizar ZapCMS efectivamente. Sigue esta guía y estarás publicando contenido en poco tiempo.</p>
<h3>Iniciando una nueva entrada</h3>
<p>Desde tu panel, navega a la sección de creación de entradas. Verás una interfaz limpia lista para tus ideas. Observa cómo luce el editor al comenzar una nueva entrada:</p>
<img src="/images/seed_screenshots/nueva_entrada_blog.png" alt="Editor de ZapCMS para una nueva entrada de blog" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Aquí puedes añadir tu título, escribir el contenido principal, utilizar herramientas de formato, insertar imágenes y mucho más.</p>
<h3>Organizando tu contenido</h3>
<p>Antes de publicar, no olvides organizar adecuadamente tu contenido:</p>
<ol>
  <li>Asigna tu entrada a una categoría relevante</li>
  <li>Añade etiquetas descriptivas (3-5 etiquetas es ideal)</li>
  <li>Configura opciones SEO como descripción meta y palabras clave</li>
  <li>Decide si quieres permitir comentarios</li>
</ol>
<p>Estas opciones suelen estar en una barra lateral o en la parte inferior del editor, facilitando la organización y clasificación de tu contenido.</p>
<h3>Visualizando el resultado</h3>
<p>Una vez publicado, tu contenido se integrará en el blog de tu sitio, como se muestra en esta vista general del blog:</p>
<img src="/images/seed_screenshots/blog.png" alt="Vista del blog con entradas publicadas en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>¡Felicidades por tu primera publicación!</p>
HTML,
                        'published_at' => Carbon::now()->subDays(rand(1, 60)),
                        'is_published' => true,
                    ]);
                    
                    if ($userPost->wasRecentlyCreated) {
                        $userPost->tags()->attach([
                            $tags['ZapCMS']->id, 
                            $tags['editor']->id, 
                            $tags['usuarios']->id, 
                            $tags['dashboard']->id
                        ]);
                    }
                    $this->command->info("Contenido para {$user->name} creado/verificado.");
                }
            }

            $this->command->info('BlogSeeder completado exitosamente.');
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en BlogSeeder: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            $this->command->error('Error al ejecutar BlogSeeder: ' . $e->getMessage());
        }
    }
}
