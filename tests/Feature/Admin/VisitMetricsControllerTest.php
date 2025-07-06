<?php

/*
============================================================================
Tests de Controlador de Métricas de Visitas - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos para el controlador de métricas de
visitas del panel de administración. Cubre el seguimiento de visitas a
páginas y posts, análisis de métricas de tráfico, control de acceso
administrativo y funcionalidades de reporting del sistema.

Funcionalidades principales:
- Tests de control de acceso a métricas (solo administradores)
- Verificación de existencia del controlador de métricas
- Seguimiento de visitas a páginas y posts
- Registro de datos de dispositivos y ubicaciones
- Métricas de duración de visitas
- Diferenciación entre visitas únicas y repetidas
- Análisis de tráfico por país y ciudad
- Seguimiento de tipos de navegadores

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Factory y creación manual de modelos
- Tests de relaciones polimórficas (visitable)
- Verificación de existencia de clases
- Tests de control de acceso por roles
- Datos de prueba realistas para métricas
- Verificación de integridad de datos

Tests de métricas incluidos:
- Usuarios no autorizados no pueden acceder a métricas
- Clase VisitMetricsController existe
- Modelo PageVisit rastrea métricas correctamente
- Seguimiento de múltiples tipos de datos de métricas

Casos de uso:
- Administradores analizando tráfico del sitio
- Reportes de visitas por páginas y posts
- Análisis de audiencia por dispositivos
- Métricas de engagement y duración
- Análisis geográfico de visitantes
- Optimización de contenido basada en métricas

Configuración de testing:
- Usuario administrador creado manualmente en setUp
- Verificación de rutas existentes
- Datos de prueba con variedad de dispositivos
- Métricas realistas de duración y ubicación
- Tests de relaciones polimórficas

Integración con el sistema:
- Controlador: Admin\VisitMetricsController
- Modelo: PageVisit, Page, Post, User, Category
- Rutas: admin.metrics.index
- Relaciones: visitable (polimórfica)
- Middleware: Admin access control
- Vistas: Panel de métricas administrativo

@package Tests\Feature\Admin
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group admin
@group metrics
@group analytics
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\PageVisit;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;
use Illuminate\Support\Facades\Route;

class VisitMetricsControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuario administrador manualmente
        $this->adminUser = new User([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
        $this->adminUser->save();
    }

    public function test_unauthorized_users_cannot_access_metrics(): void
    {
        // Omitir si la ruta no está definida
        if (!Route::has('admin.metrics.index')) {
            $this->markTestSkipped('Ruta admin.metrics.index no definida');
            return;
        }
        
        // Crear usuario regular manualmente
        $regularUser = new User([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);
        $regularUser->save();
        
        $response = $this->actingAs($regularUser)
            ->get(route('admin.metrics.index'));
            
        $response->assertStatus(403);
    }
    
    public function test_metrics_controller_class_exists(): void
    {
        $this->assertTrue(class_exists('App\\Http\\Controllers\\Admin\\VisitMetricsController'), 
            'La clase VisitMetricsController debe existir');
    }
    
    public function test_page_visit_model_tracks_metrics(): void
    {
        // Crear una página y un usuario para la prueba
        $page = new Page([
            'title' => 'Página de prueba',
            'slug' => 'pagina-de-prueba',
            'content' => 'Contenido de prueba para métricas',
            'is_published' => true,
        ]);
        $page->save();
        
        // Crear visita para la página
        $visit = new PageVisit([
            'url' => '/page/' . $page->slug,
            'visitable_type' => Page::class,
            'visitable_id' => $page->id,
            'ip_address' => '192.168.1.1',
            'browser' => 'Chrome',
            'device_type' => 'Desktop',
            'country' => 'Spain',
            'city' => 'Madrid',
            'duration_seconds' => 120,
            'is_unique' => true,
            'visited_at' => Carbon::now(),
        ]);
        $visit->save();
        
        // Verificar que la visita se guardó correctamente
        $this->assertDatabaseHas('page_visits', [
            'url' => '/page/' . $page->slug,
            'visitable_id' => $page->id,
            'country' => 'Spain',
        ]);
        
        // Verificar que la relación funciona correctamente
        $this->assertEquals($page->id, $visit->visitable->id);
        $this->assertEquals(Page::class, $visit->visitable_type);
    }
    
    public function test_page_visit_tracks_multiple_metrics_data(): void
    {
        // Crear una categoría para el post
        $category = new Category([
            'name' => 'Categoría de prueba',
            'slug' => 'categoria-de-prueba',
        ]);
        $category->save();
        
        // Crear post para pruebas
        $post = new Post([
            'title' => 'Post de prueba para métricas',
            'slug' => 'post-prueba-metricas',
            'content' => 'Contenido para probar métricas',
            'excerpt' => 'Extracto de prueba',
            'is_published' => true,
            'user_id' => $this->adminUser->id,
            'category_id' => $category->id, // Añadir la categoría requerida
            'published_at' => now()
        ]);
        $post->save();
        
        // Crear varias visitas con diferentes dispositivos y ubicaciones
        $deviceTypes = ['Desktop', 'Mobile', 'Tablet'];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge'];
        $countries = ['Spain', 'United States', 'France', 'Germany'];
        
        for ($i = 0; $i < 10; $i++) {
            $visit = new PageVisit([
                'url' => '/post/' . $post->slug,
                'visitable_type' => Post::class,
                'visitable_id' => $post->id,
                'ip_address' => '192.168.1.' . $i,
                'browser' => $browsers[$i % count($browsers)],
                'device_type' => $deviceTypes[$i % count($deviceTypes)],
                'country' => $countries[$i % count($countries)],
                'city' => 'City ' . $i,
                'duration_seconds' => rand(10, 300),
                'is_unique' => ($i % 3 == 0), // Algunas visitas únicas, otras repetidas
                'visited_at' => Carbon::now()->subHours($i),
            ]);
            $visit->save();
        }
        
        // Verificar que se guardaron correctamente los diferentes tipos de dispositivos
        $this->assertEquals(3, PageVisit::select('device_type')->distinct()->count('device_type'));
        
        // Verificar que se guardaron correctamente los diferentes países
        $this->assertEquals(4, PageVisit::select('country')->distinct()->count('country'));
        
        // Verificar conteo de visitas únicas
        $uniqueVisits = PageVisit::where('is_unique', true)->count();
        $this->assertEquals(4, $uniqueVisits);
    }
}
