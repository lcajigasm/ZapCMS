<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Page;
use App\Models\User;

/**
 * Seeder PageSeeder - Creación de páginas estáticas del CMS
 * 
 * Este seeder crea las páginas estáticas fundamentales del sistema,
 * incluyendo la página de inicio con contenido HTML completo y
 * diseño responsivo. Establece la estructura base del sitio web
 * con contenido de demostración profesional y atractivo.
 * 
 * Funcionalidades principales:
 * - Creación de la página de inicio (homepage) del sitio
 * - Configuración de contenido HTML completo con Tailwind CSS
 * - Asignación automática del usuario administrador como autor
 * - Verificación de existencia para evitar duplicados
 * - Configuración de página como homepage del sistema
 * - Contenido responsivo y moderno para demostración
 * 
 * Características técnicas:
 * - Extiende Seeder de Laravel para funcionalidad estándar
 * - Utiliza verificación de existencia antes de crear
 * - Trait WithoutModelEvents para optimización
 * - Contenido HTML completo con framework CSS
 * - Configuración automática de relaciones con User
 * - Feedback informativo durante la ejecución
 * 
 * Páginas creadas:
 * - Página de Inicio: slug 'inicio', marcada como homepage
 * - Contenido: HTML completo con secciones hero, características, preview
 * - Diseño: Responsivo con Tailwind CSS
 * - Autor: Usuario administrador del sistema
 * 
 * Contenido de la página de inicio:
 * - Sección Hero con título y descripción del CMS
 * - Características principales del sistema
 * - Preview visual del panel de control
 * - Llamadas a la acción para login y blog
 * - Footer con información de copyright
 * 
 * Casos de uso:
 * - Inicialización de contenido base del sitio
 * - Configuración de página de inicio para demos
 * - Establecimiento de estructura web básica
 * - Creación de contenido de ejemplo profesional
 * - Configuración inicial de nuevas instalaciones
 * 
 * @package Database\Seeders
 * @author Luis Cajigas
 * @version 1.0
 */
class PageSeeder extends Seeder
{
    /**
     * Ejecuta el seeding de páginas estáticas de la base de datos.
     * 
     * Crea la página de inicio del sitio con contenido HTML completo
     * y diseño responsivo. Verifica la existencia del usuario administrador
     * y lo crea si es necesario, luego establece la página como homepage.
     * 
     * Proceso de creación:
     * 1. Obtiene o crea el usuario administrador
     * 2. Verifica si la página de inicio ya existe
     * 3. Crea la página con contenido HTML completo
     * 4. Configura la página como homepage del sistema
     * 5. Asigna el administrador como autor
     * 
     * Configuración de la página:
     * - Título y slug apropiados para SEO
     * - Contenido HTML responsivo con Tailwind CSS
     * - Marcada como página de inicio del sitio
     * - Relación con usuario administrador
     * 
     * @return void
     */
    public function run(): void
    {
        // Obtener el usuario administrador o crearlo si no existe
        $admin = User::where('email', 'info@zapcms.net')->first();
        
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin',                                              // Nombre del administrador
                'email' => 'info@zapcms.net',                                  // Email único del administrador
                'password' => Hash::make('zapCMS'),                            // Contraseña temporal
                'is_admin' => true,                                            // Privilegios administrativos
                'preferred_locale' => 'es',                                    // Idioma preferido español
            ]);
            $this->command->info('Usuario administrador creado para páginas.');
        }

        // Verificar si la página de inicio ya existe
        if (!Page::where('slug', 'inicio')->exists()) {
            Page::create([
                'title' => 'Inicio',                                           // Título de la página
                'slug' => 'inicio',                                            // Slug SEO-friendly
                'user_id' => $admin->id,                                       // Autor: usuario administrador
                'is_homepage' => true,                                         // Marcada como página de inicio
                'content' => '<section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem;">
  <div style="max-width: 800px; margin: 0 auto;">
    <h1 style="font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">CMS Minimalista</h1>
    <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.95;">Un sistema de gestión de contenidos rápido, seguro y simple, desarrollado con Laravel. Diseñado para blogs y sitios one-page.</p>
    <a href="#caracteristicas" style="display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 1rem 2rem; border-radius: 50px; text-decoration: none; font-weight: 600; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3);">Descubre más</a>
  </div>
</section>

<section id="caracteristicas" style="padding: 5rem 0; background: white;">
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
    <h2 style="font-size: 2.5rem; font-weight: 700; text-align: center; margin-bottom: 3rem; color: #374151;">Características principales</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem;">
      <div style="text-align: center; padding: 2rem; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0;">
        <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: #2563eb;">Gestión de páginas</h3>
        <p style="color: #64748b;">Crea, edita y publica páginas estáticas sin complicaciones.</p>
      </div>
      <div style="text-align: center; padding: 2rem; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0;">
        <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: #2563eb;">Blog completo</h3>
        <p style="color: #64748b;">Sistema de blog con categorías, etiquetas y comentarios incluido.</p>
      </div>
      <div style="text-align: center; padding: 2rem; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0;">
        <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: #2563eb;">Panel Admin seguro</h3>
        <p style="color: #64748b;">Accede a un panel exclusivo para administradores con Laravel Breeze.</p>
      </div>
    </div>
  </div>
</section>

<section style="padding: 5rem 0; background: #f1f5f9;">
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; text-align: center;">
    <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 2rem; color: #374151;">Diseño minimalista, enfoque total en el contenido</h2>
    <img src="/images/seed_screenshots/panel_de_control.png" alt="Captura del panel de control del CMS" style="max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); margin-top: 2rem;">
  </div>
</section>

<section style="padding: 5rem 0; background: #2563eb; color: white; text-align: center;">
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
    <h2 style="color: white; margin-bottom: 1rem; font-size: 2.5rem; font-weight: 700;">¿Listo para probarlo?</h2>
    <p style="font-size: 1.125rem; margin-bottom: 2rem; opacity: 0.9;">Este CMS es perfecto para sitios simples, elegantes y sin distracciones.</p>
    <a href="/login" style="display: inline-block; background: white; color: #2563eb; padding: 1rem 2rem; border-radius: 50px; text-decoration: none; font-weight: 600;">Entrar al panel</a>
  </div>
</section>

<section style="padding: 5rem 0; background: #4338ca; color: white; text-align: center;">
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
    <h2 style="color: white; margin-bottom: 1rem; font-size: 2.5rem; font-weight: 700;">Visita nuestro blog</h2>
    <p style="font-size: 1.125rem; margin-bottom: 2rem; opacity: 0.9;">Descubre artículos, tutoriales y las últimas novedades sobre nuestro CMS.</p>
    <a href="/blog" style="display: inline-block; background: white; color: #4338ca; padding: 1rem 2rem; border-radius: 50px; text-decoration: none; font-weight: 600;">Ver artículos</a>
  </div>
</section>

<footer style="padding: 2rem 0; text-align: center; color: #6b7280; font-size: 0.875rem; background: white; border-top: 1px solid #e5e7eb;">
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
    © 2025 Lcm – MIT License
  </div>
</footer>',                                                                       // Contenido HTML completo responsivo
            ]);
            $this->command->info('Página de inicio creada exitosamente.');
        } else {
            $this->command->info('La página de inicio ya existe, omitiendo creación.');
        }
    }
} 