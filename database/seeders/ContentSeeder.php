<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Models\Page;
use App\Models\Commenter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Seeder ContentSeeder - Creación de contenido completo y realista del CMS
 * 
 * Este seeder es el núcleo del sistema de generación de contenido, creando
 * una experiencia completa y realista del CMS con posts detallados, páginas
 * informativas, comentarios interactivos y contenido específico para diferentes
 * tipos de usuarios. Proporciona la base de datos más completa para demos y testing.
 * 
 * Funcionalidades principales:
 * - Creación de contenido completo para administradores y usuarios regulares
 * - Generación de posts con HTML rico y capturas de pantalla reales
 * - Sistema avanzado de gestión de imágenes con fallbacks inteligentes
 * - Creación automática de comentarios realistas con diferentes perfiles
 * - Configuración de páginas informativas con diseño responsivo
 * - Asignación inteligente de categorías y etiquetas por temática
 * - Fechas de publicación realistas distribuidas en el tiempo
 * 
 * Características técnicas:
 * - Extiende Seeder de Laravel para funcionalidad estándar
 * - Utiliza transacciones de BD para integridad de datos completa
 * - Implementa sistema de fallback avanzado para imágenes
 * - Configuración de tipos estrictos con declare(strict_types=1)
 * - Manejo de errores con logging detallado y rollback automático
 * - Verificación de existencia para evitar duplicados
 * - Creación automática de directorios de recursos
 * 
 * Contenido generado por tipo de usuario:
 * 
 * **Administrador:**
 * - Página: Configuración Avanzada y Mantenimiento (HTML completo con Alpine.js)
 * - Post: Gestión de Perfiles de Usuario (guía técnica detallada)
 * - Categoría: Administración de ZapCMS
 * - Etiquetas: ZapCMS, administración, usuarios
 * 
 * **Usuarios Regulares (contenido variado por usuario):**
 * - Posts de Perfil: Personalización, 2FA, SEO (rotación por usuario)
 * - Posts de Blog: Editor, Comentarios, Traducciones (rotación por usuario)
 * - Categorías: Guías de usuario, Tutoriales, SEO y analíticas
 * - Comentarios: Automáticos con diferentes perfiles de comentaristas
 * 
 * Sistema de imágenes avanzado:
 * - Validación automática de existencia de archivos
 * - Fallbacks inteligentes por categoría de contenido
 * - Mapeo de imágenes alternativas por temática
 * - Creación automática de directorios necesarios
 * - URLs optimizadas para diferentes contextos
 * 
 * Categorías del sistema:
 * - Guías de usuario de ZapCMS: Tutoriales para usuarios finales
 * - Administración de ZapCMS: Contenido técnico para administradores
 * - Tutoriales: Guías paso a paso y explicaciones técnicas
 * - SEO y analíticas: Optimización y métricas del sitio
 * 
 * Etiquetas del sistema:
 * - ZapCMS: Etiqueta principal del sistema
 * - Administración: Contenido administrativo y técnico
 * - Usuarios: Gestión de usuarios y perfiles
 * - Dashboard: Panel de control y métricas
 * - API: Desarrollo y integración de APIs
 * - Tutoriales: Contenido educativo y guías
 * - Edición: Herramientas de edición y creación
 * - Blog: Funcionalidades del blog y publicación
 * - SEO: Optimización para motores de búsqueda
 * - Seguridad: Aspectos de seguridad y protección
 * - Traducciones: Sistema multiidioma
 * - Comentarios: Sistema de interacción y moderación
 * - Perfil: Gestión de perfiles personales
 * 
 * Temas de contenido por categoría:
 * 
 * **Temas de Perfil (rotación automática):**
 * 1. Personalización de perfil en ZapCMS
 * 2. Configuración de autenticación de dos factores
 * 3. Optimización SEO del sitio
 * 
 * **Temas de Blog (rotación automática):**
 * 1. Dominio del editor de contenido
 * 2. Gestión efectiva de comentarios
 * 3. Sistema de traducciones multiidioma
 * 
 * Sistema de comentarios automático:
 * - Creación de comentaristas con diferentes perfiles de confianza
 * - Comentarios realistas relacionados con el contenido
 * - Fechas de comentarios distribuidas temporalmente
 * - Estados de aprobación variados para testing
 * 
 * Casos de uso:
 * - Demostración completa del CMS para clientes potenciales
 * - Contenido de ejemplo para nuevas instalaciones
 * - Testing exhaustivo de funcionalidades con datos realistas
 * - Base para training y onboarding de nuevos usuarios
 * - Evaluación de rendimiento con contenido variado
 * - Documentación visual del sistema con capturas reales
 * - Simulación de actividad real de usuarios en el blog
 * 
 * @package Database\Seeders
 * @author Luis Cajigas
 * @version 1.0
 */
class ContentSeeder extends Seeder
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
     * Obtiene la URL de imagen apropiada con sistema de fallback inteligente.
     * 
     * Implementa un sistema avanzado de fallback para imágenes, verificando
     * primero la existencia del archivo solicitado y proporcionando alternativas
     * apropiadas por categoría temática si no existe. Garantiza que siempre
     * se devuelva una URL válida para mantener la integridad visual del contenido.
     * 
     * Sistema de fallback:
     * 1. Verifica la imagen solicitada en el directorio local
     * 2. Busca alternativas por categoría temática usando mapeo inteligente
     * 3. Utiliza imagen por defecto como último recurso
     * 4. Proporciona feedback informativo durante el proceso
     * 
     * @param string $imageName Nombre del archivo de imagen solicitado
     * @return string URL de la imagen (original, alternativa o por defecto)
     */
    protected function getImageUrl(string $imageName): string
    {
        // Verificar si la imagen existe en el directorio local
        if ($this->validateImage($imageName)) {
            $this->command->info("Usando imagen local: {$imageName}");
            return '/images/seed_screenshots/' . $imageName;
        }
        
        // Mapeo de nombres de imágenes para fallback inteligente por categoría temática
        $fallbackImages = [
            'dashboard' => 'panel_de_control.png',                             // Panel de control y métricas
            'api_tokens' => 'gestion_tokens.png',                              // Gestión de tokens de API
            'api_logs' => 'registro_api.png',                                  // Logs y registros de API
            'api' => 'api.png',                                                // Desarrollo de APIs
            'perfil' => 'perfil.png',                                          // Gestión de perfiles
            'blog' => 'blog.png',                                              // Funcionalidades del blog
            'tokens' => 'gestion_tokens.png',                                  // Tokens de autenticación
            'registro' => 'registro_api.png',                                  // Registros del sistema
            'traduccion' => 'traducciones.png',                               // Sistema de traducciones
            'claves_traduccion' => 'traducciones_2.png',                      // Claves de traducción
            'edicion_traduccion' => 'traducciones.png',                       // Edición de traducciones
            'traducciones' => 'traducciones.png',                             // Gestión de idiomas
            'comentarios' => 'gestion_comentarios.png',                       // Sistema de comentarios
            'gestion_comentarios' => 'gestion_comentarios.png',               // Moderación de comentarios
            'seo' => 'gestión_seo.png',                                       // Optimización SEO
            'seo_config' => 'gestión_seo.png'                                 // Configuración SEO
        ];
        
        // Buscar la categoría en el nombre de la imagen para usar una alternativa adecuada
        foreach ($fallbackImages as $key => $fallbackImage) {
            if (stripos($imageName, $key) !== false && $this->validateImage($fallbackImage)) {
                $this->command->info("Usando imagen alternativa para {$imageName}: {$fallbackImage}");
                return '/images/seed_screenshots/' . $fallbackImage;
            }
        }
        
        // Si no hay coincidencias, usar una imagen por defecto disponible
        $defaultImage = 'panel_de_control.png';
        $this->command->info("Usando imagen por defecto para {$imageName}: {$defaultImage}");
        return '/images/seed_screenshots/' . $defaultImage;
    }
    
    /**
     * Ejecuta el seeding completo de contenido de la base de datos.
     * 
     * Método principal que coordina la creación de todo el contenido del CMS,
     * incluyendo categorías, etiquetas, posts, páginas y comentarios. Crea
     * una experiencia completa y realista del sistema con contenido específico
     * para diferentes tipos de usuarios y casos de uso.
     * 
     * Proceso de creación completo:
     * 1. Verificación y creación de directorios de recursos
     * 2. Creación de categorías base organizadas por temáticas
     * 3. Generación de etiquetas fundamentales para clasificación
     * 4. Obtención y verificación de usuarios del sistema
     * 5. Creación de contenido específico para administradores
     * 6. Generación de contenido variado para usuarios regulares
     * 7. Creación automática de comentarios realistas
     * 8. Asignación de categorías y etiquetas apropiadas
     * 
     * Contenido para administradores:
     * - Página técnica del Administrador con HTML completo y Alpine.js
     * - Post sobre gestión de perfiles con capturas de pantalla
     * - Configuración avanzada y mantenimiento del sistema
     * 
     * Contenido para usuarios regulares:
     * - Posts rotativos sobre personalización de perfiles
     * - Posts rotativos sobre funcionalidades del blog
     * - Comentarios automáticos con diferentes perfiles
     * - Fechas de publicación distribuidas temporalmente
     * 
     * Manejo de errores:
     * - Transacciones de BD con rollback automático
     * - Logging detallado de errores para debugging
     * - Verificaciones de integridad antes de proceder
     * - Feedback informativo durante todo el proceso
     * - Manejo de excepciones con información contextual
     * 
     * @return void
     * @throws \Exception Si ocurre un error durante la creación del contenido
     */
    public function run(): void
    {
        try {
            // Verificar y registrar las imágenes disponibles en el sistema
            $imageDir = public_path('images/seed_screenshots');
            if (!File::exists($imageDir)) {
                $this->command->info("Creando directorio para imágenes en: {$imageDir}");
                File::makeDirectory($imageDir, 0755, true, true);
            }
            
            $availableImages = File::exists($imageDir) ? File::files($imageDir) : [];
            $this->command->info('Imágenes disponibles: ' . count($availableImages));
            
            // Iniciar transacción de base de datos para asegurar consistencia completa
            DB::beginTransaction();
            $this->command->info('Iniciando ContentSeeder...');
            
            // 1. Creación de Categorías Base organizadas por temáticas del CMS
            $this->command->info('Creando categorías base...');
            $categoryNames = [
                "Guías de usuario de ZapCMS" => "guias-usuario-ZapCMS",          // Tutoriales para usuarios finales
                "Administración de ZapCMS" => "administracion-ZapCMS",           // Contenido técnico para administradores
                "Tutoriales" => "tutoriales",                                    // Guías paso a paso y explicaciones
                "SEO y analíticas" => "seo-y-analiticas",                       // Optimización y métricas del sitio
            ];
            
            $categories = [];
            foreach ($categoryNames as $name => $slug) {
                $categories[$slug] = Category::firstOrCreate(['slug' => $slug], ['name' => $name]);
            }
            $this->command->info('Categorías base creadas/verificadas.');
            
            // 2. Creación de Etiquetas Base para clasificación detallada de contenido
            $this->command->info('Creando etiquetas base...');
            $tagNames = [
                "ZapCMS" => "ZapCMS",                                           // Etiqueta principal del sistema
                "Administración" => "administracion",                          // Contenido administrativo y técnico
                "Usuarios" => "usuarios",                                      // Gestión de usuarios y perfiles
                "Dashboard" => "dashboard",                                     // Panel de control y métricas
                "API" => "api",                                                 // Desarrollo y integración de APIs
                "Tutoriales" => "tutoriales",                                  // Contenido educativo y guías
                "Edición" => "editor",                                          // Herramientas de edición y creación
                "Blog" => "blog",                                               // Funcionalidades del blog
                "SEO" => "seo",                                                 // Optimización para motores de búsqueda
                "Seguridad" => "seguridad",                                     // Aspectos de seguridad y protección
                "Traducciones" => "traducciones",                              // Sistema multiidioma
                "Comentarios" => "comentarios",                                // Sistema de interacción y moderación
                "Perfil" => "perfil"                                           // Gestión de perfiles personales
            ];
            
            $tags = [];
            foreach ($tagNames as $name => $slug) {
                $tags[$slug] = Tag::firstOrCreate(['slug' => $slug], ['name' => $name]);
            }
            $this->command->info('Etiquetas base creadas/verificadas.');
            
            // 3. Obtener usuarios del sistema para asignación de contenido
            $this->command->info('Obteniendo usuarios...');
            $adminUser = User::where('is_admin', true)->first();
            
            if (!$adminUser) {
                $this->command->warn('No se encontró un usuario administrador.');
                DB::rollBack();
                return;
            }
            
            $this->command->info('Usuario administrador encontrado.');
            
            $regularUsers = User::where('is_admin', false)->get();
            $this->command->info('Se encontraron ' . $regularUsers->count() . ' usuarios regulares.');
            
            // Acceso rápido a categorías relevantes para asignación de contenido
            $userGuideCategory = $categories['guias-usuario-ZapCMS'];
            $adminCategory = $categories['administracion-ZapCMS'];
            $tutorialCategory = $categories['tutoriales'];
            $seoCategory = $categories['seo-y-analiticas'];

            // 4. Creación de contenido específico para el Administrador
            $this->command->info('Creando contenido para el usuario administrador...');
            
            // 4.1. Página técnica del Administrador con HTML completo y Alpine.js
            $adminPage = Page::updateOrCreate(
                ['slug' => 'configuracion-avanzada-mantenimiento-ZapCMS'],
                [
                    'user_id' => $adminUser->id,                                // Autor: usuario administrador
                    'title' => 'Configuración avanzada ZapCMS',
                    'content' => <<<HTML
<!-- Nota: Este contenido se renderiza dentro del layout del blog de ZapCMS -->

<div style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
  <!-- Encabezado principal -->
  <div style="background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 0.5rem; padding: 1.5rem; margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; font-weight: bold; color: #0369a1; margin-bottom: 1rem;">Afinando ZapCMS: configuración esencial para administradores</h1>
    <p style="font-size: 1.125rem; margin-bottom: 1rem;">Para un rendimiento y funcionalidad óptimos, es crucial conocer las herramientas de configuración avanzada que ZapCMS ofrece.</p>
  </div>

  <!-- Secciones principales -->
  <div style="display: grid; gap: 2rem; grid-template-columns: repeat(2, 1fr);">
    <!-- Sección 1: API y Tokens -->
    <div style="background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
      <div style="border-bottom: 1px solid #e5e7eb; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 1.25rem; font-weight: 600; color: #0284c7;">Gestión de la API y tokens</h2>
      </div>
      <div style="padding: 1.5rem;">
        <p style="margin-bottom: 1rem;">Controla el acceso programático a tu CMS mediante la gestión de la API y los tokens de acceso. Revisa el estado y los registros de la API:</p>
        
        <!-- Tarjetas para imágenes -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
          <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
            <img src="/images/seed_screenshots/panel_de_control.png" alt="Dashboard de API en ZapCMS" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
          <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
            <img src="/images/seed_screenshots/gestion_tokens.png" alt="Gestión de Tokens de API en ZapCMS" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        </div>
        
        <p style="margin-bottom: 1rem;">El registro de la API te permite monitorear las interacciones:</p>
        
        <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
            <img src="/images/seed_screenshots/registro_api.png" alt="Registros de API en ZapCMS" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>
    </div>

    <!-- Sección 2: Traducciones -->
    <div style="background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
      <div style="border-bottom: 1px solid #e5e7eb; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 1.25rem; font-weight: 600; color: #0284c7;">Internacionalización: gestión de traducciones</h2>
      </div>
      <div style="padding: 1.5rem;">
        <p style="margin-bottom: 1rem;">Llega a una audiencia global gestionando las traducciones de tu sitio. ZapCMS facilita la edición y adición de nuevos idiomas.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
          <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
            <img src="/images/seed_screenshots/traducciones.png" alt="Listado de Traducciones en ZapCMS" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
          <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
            <img src="/images/seed_screenshots/edicion_traducciones.png" alt="Edición de Archivos de Traducción en ZapCMS" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        </div>
        
        <p style="margin-bottom: 1rem;">Incluso puedes gestionar las claves de traducción específicas de manera sencilla:</p>
        
        <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
          <img src="/images/seed_screenshots/traducciones_2.png" alt="Detalle de Claves de Traducción" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>
    </div>

    <!-- Sección 3: Comentarios -->
    <div style="background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
      <div style="border-bottom: 1px solid #e5e7eb; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 1.25rem; font-weight: 600; color: #0284c7;">Interacción y comunidad: gestión de comentarios</h2>
      </div>
      <div style="padding: 1.5rem;">
        <p style="margin-bottom: 1rem;">Modera y gestiona los comentarios de tus entradas para fomentar una comunidad activa y saludable. ZapCMS ofrece herramientas completas para la moderación.</p>
        
        <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
          <img src="/images/seed_screenshots/gestion_comentarios.png" alt="Gestión de Comentarios en ZapCMS" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>
    </div>

    <!-- Sección 4: SEO -->
    <div style="background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
      <div style="border-bottom: 1px solid #e5e7eb; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 1.25rem; font-weight: 600; color: #0284c7;">Optimización para motores de búsqueda (SEO)</h2>
      </div>
      <div style="padding: 1.5rem;">
        <p style="margin-bottom: 1rem;">Mejora la visibilidad de tu sitio con las herramientas SEO integradas en ZapCMS. Configura metadatos y verifica el estado de tus URLs de manera efectiva:</p>
        
        <div style="background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 16/9; transition: box-shadow 0.3s ease;">
          <img src="/images/seed_screenshots/gestión_seo.png" alt="Configuración SEO en ZapCMS" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>
    </div>
  </div>

  <!-- Pie de página con información adicional -->
  <div style="margin-top: 3rem; padding: 1.5rem; background: #f3f4f6; border-radius: 0.5rem; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">
    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #0284c7;">Recursos adicionales</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
      <a href="#" style="display: block; padding: 1rem; background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-decoration: none; color: inherit; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
        <h4 style="font-weight: 500; margin-bottom: 0.5rem;">Documentación completa</h4>
        <p style="font-size: 0.875rem; color: #6b7280;">Accede a la documentación oficial de ZapCMS para detalles técnicos.</p>
      </a>
      <a href="#" style="display: block; padding: 1rem; background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-decoration: none; color: inherit; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
        <h4 style="font-weight: 500; margin-bottom: 0.5rem;">Comunidad y soporte</h4>
        <p style="font-size: 0.875rem; color: #6b7280;">Únete a la comunidad para obtener ayuda y compartir tus experiencias.</p>
      </a>
      <a href="#" style="display: block; padding: 1rem; background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-decoration: none; color: inherit; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
        <h4 style="font-weight: 500; margin-bottom: 0.5rem;">Actualizaciones</h4>
        <p style="font-size: 0.875rem; color: #6b7280;">Mantente al día con las últimas actualizaciones y mejoras de ZapCMS.</p>
      </a>
    </div>
  </div>
</div>
HTML,
                    'published' => true,                                       // Página publicada
                ]
            );

            // 4.2. Post técnico del Administrador sobre gestión de perfiles
            $adminPost = Post::updateOrCreate(
                ['slug' => 'gestion-perfiles-usuario-ZapCMS'],
                [
                    'user_id' => $adminUser->id,                                // Autor: usuario administrador
                    'category_id' => $adminCategory->id,                        // Categoría: Administración
                    'title' => 'Gestión de perfiles ZapCMS',
                    'content' => <<<HTML
<h2><strong>Administrando tu perfil en ZapCMS</strong></h2>
<p>La gestión eficiente de tu perfil de usuario es fundamental para sacar el máximo provecho de ZapCMS.</p>
<p>Accede a la sección de perfil desde el menú principal o el icono de usuario en la parte superior derecha de la interfaz:</p>
<img src="{$this->getImageUrl('perfil.png')}" alt="Vista principal del Perfil de Usuario en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Explora las diferentes pestañas para completar tu información personal y gestionar opciones de seguridad avanzadas como la autenticación de dos factores (2FA).</p>
<img src="{$this->getImageUrl('perfil_2.png')}" alt="Opciones avanzadas del Perfil de Usuario en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
HTML,
                    'is_published' => true,                                     // Post publicado
                    'comments_enabled' => true,                                 // Comentarios habilitados
                    'published_at' => Carbon::now()->subDays(15),              // Fecha de publicación realista
                ]
            );
            
            // Asignar etiquetas al post del administrador
            $adminPost->tags()->sync([
                $tags['ZapCMS']->id,                                            // Etiqueta principal del sistema
                $tags['administracion']->id,                                    // Contenido administrativo
                $tags['usuarios']->id                                           // Gestión de usuarios
            ]);
            
            $this->command->info('Contenido para el usuario administrador creado/verificado.');
            
            // 5. Creación de contenido variado para Usuarios Regulares
            if ($regularUsers->isNotEmpty()) {
                $this->command->info('Creando contenido para usuarios regulares...');
                
                // Definir temas de perfil disponibles con rotación automática
                $temasPerfiles = [
                    [
                        'title' => "Personalizar perfil ZapCMS",
                        'content' => <<<HTML
<h2><strong>Personalizando mi perfil en ZapCMS</strong></h2>
<p>Como usuario de ZapCMS, tienes acceso a diversas herramientas para personalizar tu experiencia y gestionar tu información personal de manera segura y efectiva.</p>
<h3><strong>Configuración de preferencias personales</strong></h3>
<p>Navega al área de perfil haciendo clic en tu nombre de usuario o avatar en la esquina superior derecha de cualquier página de la plataforma:</p>
<img src="{$this->getImageUrl('perfil.png')}" alt="Vista principal del Perfil de Usuario en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Desde aquí puedes personalizar tu experiencia ajustando opciones como:</p>
<ul>
  <li>Tema de la interfaz (claro/oscuro)</li>
  <li>Idioma preferido</li>
  <li>Notificaciones por correo electrónico</li>
  <li>Formato de fecha y hora</li>
</ul>
HTML,
                        'category' => $userGuideCategory->id,                   // Categoría: Guías de Usuario
                        'tags' => [$tags['perfil']->id, $tags['usuarios']->id] // Etiquetas: perfil, usuarios
                    ],
                    [
                        'title' => "Configurar 2FA en ZapCMS",
                        'content' => <<<HTML
<h2><strong>Configurando la autenticación de dos factores en ZapCMS</strong></h2>
<p>La seguridad de tu cuenta es primordial. ZapCMS ofrece autenticación de dos factores (2FA) para proteger tu cuenta y los datos que gestionas.</p>
<h3><strong>¿Qué es la autenticación de dos factores?</strong></h3>
<p>La autenticación de dos factores añade una capa adicional de seguridad a tu cuenta, requiriendo dos tipos diferentes de verificación:</p>
<ol>
  <li>Algo que conoces (tu contraseña)</li>
  <li>Algo que tienes (un dispositivo con una aplicación de autenticación)</li>
</ol>
<h3><strong>Activando 2FA en tu cuenta</strong></h3>
<p>Navega a la sección de seguridad en tu perfil:</p>
<img src="{$this->getImageUrl('perfil_2.png')}" alt="Sección de seguridad del perfil en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
HTML,
                        'category' => $tutorialCategory->id,                    // Categoría: Tutoriales
                        'tags' => [$tags['seguridad']->id, $tags['usuarios']->id] // Etiquetas: seguridad, usuarios
                    ],
                    [
                        'title' => "Optimizar SEO con ZapCMS",
                        'content' => <<<HTML
<h2><strong>Optimizando el SEO de tu sitio con ZapCMS</strong></h2>
<p>El posicionamiento en buscadores es crucial para el éxito de cualquier sitio web. ZapCMS incluye herramientas específicas para optimizar el SEO de tu contenido.</p>
<h3><strong>Configuración SEO a nivel de sitio</strong></h3>
<p>Accede a la configuración general de SEO desde el panel de administración:</p>
<img src="{$this->getImageUrl('seo_config.png')}" alt="Configuración SEO en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Aquí puedes configurar elementos fundamentales como:</p>
<ul>
  <li>Título del sitio y separador</li>
  <li>Descripción general</li>
  <li>Robots.txt y reglas de indexación</li>
  <li>Integración con Google Search Console y otras herramientas de análisis</li>
</ul>
<h3><strong>Optimización a nivel de página</strong></h3>
<p>Para cada página o entrada, ZapCMS te permite personalizar:</p>
<ul>
  <li>Meta título (diferente del título visible)</li>
  <li>Meta descripción</li>
  <li>URL amigable (slug)</li>
  <li>Etiquetas Open Graph para redes sociales</li>
</ul>
HTML,
                        'category' => $seoCategory->id,                         // Categoría: SEO y Analíticas
                        'tags' => [$tags['seo']->id, $tags['administracion']->id] // Etiquetas: seo, administración
                    ]
                ];
                
                // Definir temas de blog disponibles con rotación automática
                $temasBlogs = [
                    [
                        'title' => "Editor de contenido ZapCMS",
                        'content' => <<<HTML
<h2><strong>Dominando el editor de contenido de ZapCMS</strong></h2>
<p>El editor de contenido es el corazón de cualquier CMS moderno. ZapCMS ofrece una experiencia de edición rica y flexible que se adapta tanto a principiantes como a expertos.</p>
<h3><strong>Herramientas de formato avanzadas</strong></h3>
<p>El editor de ZapCMS incluye numerosas opciones de formato que van más allá del texto básico:</p>
<img src="{$this->getImageUrl('nueva_entrada_blog.png')}" alt="Editor de ZapCMS para una nueva entrada de blog" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<ul>
  <li><strong>Bloques de código</strong> con resaltado de sintaxis para más de 20 lenguajes</li>
  <li><strong>Tablas</strong> con opciones de formato completas</li>
  <li><strong>Citas</strong> y bloques de texto destacados</li>
  <li><strong>Listas</strong> numeradas y con viñetas, con múltiples niveles de anidación</li>
</ul>
<h3><strong>Componentes integrados</strong></h3>
<p>El editor también incluye componentes predefinidos que puedes insertar fácilmente:</p>
<ul>
  <li>Galerías de imágenes responsivas</li>
  <li>Botones de llamada a la acción</li>
  <li>Tarjetas de contenido</li>
  <li>Separadores y espaciadores</li>
</ul>
HTML,
                        'category' => $tutorialCategory->id,                    // Categoría: Tutoriales
                        'tags' => [$tags['editor']->id, $tags['blog']->id]     // Etiquetas: editor, blog
                    ],
                    [
                        'title' => "Gestión comentarios ZapCMS",
                        'content' => <<<HTML
<h2><strong>Gestión efectiva de comentarios en ZapCMS</strong></h2>
<p>Los comentarios son fundamentales para crear una comunidad activa alrededor de tu contenido. ZapCMS ofrece herramientas potentes para gestionar y moderar estos comentarios de manera eficiente.</p>
<h3><strong>Panel de moderación de comentarios</strong></h3>
<p>Accede al panel de moderación desde el menú principal:</p>
<img src="{$this->getImageUrl('gestion_comentarios.png')}" alt="Panel de moderación de comentarios en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<h3><strong>Filtros y acciones masivas</strong></h3>
<p>ZapCMS te permite filtrar comentarios por diferentes criterios:</p>
<ul>
  <li>Estado (pendientes, aprobados, spam)</li>
  <li>Fecha de publicación</li>
  <li>Contenido específico (búsqueda por palabras clave)</li>
  <li>Autor del comentario</li>
</ul>
<h3><strong>Gestión de notificaciones</strong></h3>
<p>Configura cómo quieres recibir notificaciones sobre nuevos comentarios:</p>
<ul>
  <li>Notificaciones por correo electrónico</li>
  <li>Notificaciones en el panel de administración</li>
  <li>Frecuencia de resúmenes de actividad</li>
</ul>
HTML,
                        'category' => $adminCategory->id,                       // Categoría: Administración
                        'tags' => [$tags['comentarios']->id, $tags['administracion']->id] // Etiquetas: comentarios, administración
                    ],
                    [
                        'title' => "Traducciones ZapCMS",
                        'content' => <<<HTML
<h2><strong>Sistema de traducciones y multiidioma en ZapCMS</strong></h2>
<p>Llegar a una audiencia global requiere un sitio web multilingüe. ZapCMS ofrece un sistema completo de gestión de traducciones que facilita la creación y mantenimiento de contenido en múltiples idiomas.</p>
<h3><strong>Configuración de idiomas</strong></h3>
<p>Configura los idiomas disponibles en tu sitio desde el panel de administración:</p>
<img src="{$this->getImageUrl('traducciones.png')}" alt="Listado de idiomas en ZapCMS" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px; margin-top:10px; margin-bottom:10px;">
<p>Para cada idioma puedes definir:</p>
<ul>
  <li>Código ISO (es, en, fr, etc.)</li>
  <li>Nombre mostrado en el selector de idiomas</li>
  <li>Dirección del texto (LTR o RTL para idiomas como árabe o hebreo)</li>
  <li>Estado (activo/inactivo)</li>
</ul>
HTML,
                        'category' => $adminCategory->id,                       // Categoría: Administración
                        'tags' => [$tags['traducciones']->id, $tags['ZapCMS']->id] // Etiquetas: traducciones, ZapCMS
                    ]
                ];
                
                // Crear contenido para cada usuario regular con rotación de temas
                foreach ($regularUsers as $index => $user) {
                    // Seleccionar el tema de perfil para este usuario (rotación automática)
                    $perfilIndex = $index % count($temasPerfiles);
                    $perfilData = $temasPerfiles[$perfilIndex];
                    $perfilSlug = Str::slug("{$perfilData['title']} - {$user->name}");
                    
                    // Crear post de perfil para este usuario
                    $post = Post::updateOrCreate(
                        [
                            'slug' => $perfilSlug,
                            'user_id' => $user->id,
                        ],
                        [
                            'user_id' => $user->id,                             // Autor: usuario regular
                            'category_id' => $perfilData['category'],           // Categoría según el tema
                            'title' => "{$perfilData['title']} - {$user->name}",
                            'content' => $perfilData['content'],                // Contenido del tema
                            'is_published' => true,                             // Post publicado
                            'comments_enabled' => true,                         // Comentarios habilitados
                            'published_at' => Carbon::now()->subDays(rand(1, 30)), // Fecha realista
                        ]
                    );
                    
                    // Obtener o crear commenter para el administrador
                    $adminCommenter = Commenter::firstOrCreate(
                        ['email' => $adminUser->email],
                        [
                            'name' => $adminUser->name,                         // Nombre del administrador
                            'is_trusted' => true,                               // Comentarista de confianza
                            'email_verified_at' => now(),                       // Email verificado
                            'token' => Str::random(64),                         // Token único
                        ]
                    );
                    
                    // Obtener o crear commenter para un usuario regular aleatorio
                    $randomUser = $regularUsers->random();
                    $randomCommenter = Commenter::firstOrCreate(
                        ['email' => $randomUser->email],
                        [
                            'name' => $randomUser->name,                        // Nombre del usuario
                            'is_trusted' => true,                               // Comentarista de confianza
                            'email_verified_at' => now(),                       // Email verificado
                            'token' => Str::random(64),                         // Token único
                        ]
                    );
                    
                    // Añadir comentarios realistas relacionados con el contenido del post de perfil
                    $post->comments()->createMany([
                        [
                            'commenter_id' => $adminCommenter->id,              // Comentarista: administrador
                            'content' => "¡Excelente artículo {$user->name}! La autenticación de dos factores es fundamental para garantizar la seguridad de nuestras cuentas. Yo la tengo activada y me da mucha tranquilidad.",
                            'status' => 'approved',                             // Comentario aprobado
                            'approved_at' => Carbon::now()->subDays(rand(1, 20)),
                            'created_at' => Carbon::now()->subDays(rand(1, 20))
                        ],
                        [
                            'commenter_id' => $randomCommenter->id,             // Comentarista: usuario aleatorio
                            'content' => "Gracias por la explicación tan clara. No sabía que era tan sencillo configurar el 2FA en ZapCMS. Definitivamente lo voy a implementar en mi cuenta.",
                            'status' => 'approved',                             // Comentario aprobado
                            'approved_at' => Carbon::now()->subDays(rand(1, 15)),
                            'created_at' => Carbon::now()->subDays(rand(1, 15))
                        ]
                    ]);
                    
                    // Asignar etiquetas al post de perfil
                    $post->tags()->sync($perfilData['tags']);
                    
                    // Seleccionar el tema de blog para este usuario (rotación automática)
                    $blogIndex = $index % count($temasBlogs);
                    $blogData = $temasBlogs[$blogIndex];
                    $blogSlug = Str::slug("{$blogData['title']} - {$user->name}");
                    
                    // Crear post de blog para este usuario
                    $post = Post::updateOrCreate(
                        [
                            'slug' => $blogSlug,
                            'user_id' => $user->id,
                        ],
                        [
                            'user_id' => $user->id,                             // Autor: usuario regular
                            'category_id' => $blogData['category'],             // Categoría según el tema
                            'title' => "{$blogData['title']} - {$user->name}",
                            'content' => $blogData['content'],                  // Contenido del tema
                            'is_published' => true,                             // Post publicado
                            'comments_enabled' => true,                         // Comentarios habilitados
                            'published_at' => Carbon::now()->subDays(rand(1, 30)), // Fecha realista
                        ]
                    );
                    
                    // Obtener o crear commenters adicionales si no existen ya
                    $randomUser1 = $regularUsers->random();
                    $randomCommenter1 = Commenter::firstOrCreate(
                        ['email' => $randomUser1->email],
                        [
                            'name' => $randomUser1->name,                       // Nombre del usuario
                            'is_trusted' => true,                               // Comentarista de confianza
                            'email_verified_at' => now(),                       // Email verificado
                            'token' => Str::random(64),                         // Token único
                        ]
                    );
                    
                    $randomUser2 = $regularUsers->random();
                    $randomCommenter2 = Commenter::firstOrCreate(
                        ['email' => $randomUser2->email],
                        [
                            'name' => $randomUser2->name,                       // Nombre del usuario
                            'is_trusted' => true,                               // Comentarista de confianza
                            'email_verified_at' => now(),                       // Email verificado
                            'token' => Str::random(64),                         // Token único
                        ]
                    );
                    
                    // Añadir comentarios realistas relacionados con el contenido del post de blog
                    $post->comments()->createMany([
                        [
                            'commenter_id' => $randomCommenter1->id,            // Comentarista: usuario aleatorio 1
                            'content' => "Me encanta el editor de ZapCMS. Las opciones de formato son realmente útiles, especialmente los bloques de código con resaltado de sintaxis. ¡Gran artículo!",
                            'status' => 'approved',                             // Comentario aprobado
                            'approved_at' => Carbon::now()->subDays(rand(1, 25)),
                            'created_at' => Carbon::now()->subDays(rand(1, 25))
                        ],
                        [
                            'commenter_id' => $adminCommenter->id,              // Comentarista: administrador
                            'content' => "Excelente explicación sobre las características avanzadas del editor. Quizás podrías añadir también información sobre los atajos de teclado disponibles. ¡Facilitan mucho el trabajo!",
                            'status' => 'approved',                             // Comentario aprobado
                            'approved_at' => Carbon::now()->subDays(rand(1, 18)),
                            'created_at' => Carbon::now()->subDays(rand(1, 18))
                        ],
                        [
                            'commenter_id' => $randomCommenter2->id,            // Comentarista: usuario aleatorio 2
                            'content' => "¿Alguien sabe si hay alguna extensión disponible para añadir más opciones al editor? Me gustaría poder insertar diagramas de flujo directamente.",
                            'status' => 'approved',                             // Comentario aprobado
                            'approved_at' => Carbon::now()->subDays(rand(1, 10)),
                            'created_at' => Carbon::now()->subDays(rand(1, 10))
                        ]
                    ]);
                    
                    // Asignar etiquetas al post de blog
                    $post->tags()->sync($blogData['tags']);
                    
                    $this->command->info("Contenido para {$user->name} creado/verificado.");
                }
            }
            
            $this->command->info('ContentSeeder completado exitosamente.');
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en ContentSeeder: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            $this->command->error('Error al ejecutar ContentSeeder: ' . $e->getMessage());
            throw $e; // Re-lanzar la excepción para debugging
        }
    }
} 