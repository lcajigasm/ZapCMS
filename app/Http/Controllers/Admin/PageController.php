<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Rules\NoReservedWords;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Importar Rule para validación unique
use Illuminate\Support\Str; // Aunque el slug se genera en JS, lo validamos aquí
use Illuminate\Support\Facades\DB; // Importar DB para transacciones
use Illuminate\Support\Facades\Auth; // Importar Auth

/**
 * Controlador PageController - Gestiona las páginas estáticas desde el panel de administración
 * 
 * Este controlador maneja todas las operaciones CRUD para las páginas estáticas
 * del sitio web desde el panel de administración. Incluye funcionalidades especiales
 * como establecimiento de página de inicio, control de autorización granular y
 * validación avanzada de títulos con protección contra palabras reservadas.
 * 
 * Funcionalidades principales:
 * - Listado paginado de páginas con búsqueda avanzada
 * - Creación de páginas estáticas con validación de slugs únicos
 * - Edición completa de páginas con autorización por usuario
 * - Eliminación con protecciones especiales para página de inicio
 * - Establecimiento de página de inicio con transacciones atómicas
 * - Control de autorización diferenciado entre admins y usuarios regulares
 * - Validación robusta de slugs con caracteres permitidos
 * - Búsqueda en múltiples campos (título, slug, contenido)
 * - Validación de títulos contra palabras reservadas del sistema
 * 
 * Validaciones de seguridad implementadas:
 * - NoReservedWords: Previene uso de palabras reservadas en títulos
 * - Protección de rutas administrativas (/admin, /dashboard)
 * - Protección de rutas del sistema (/api, /config, /blog)
 * - Validación insensible a mayúsculas y caracteres especiales
 * - Prevención de conflictos con rutas existentes del sitio
 * 
 * Palabras reservadas protegidas incluyen:
 * - Rutas administrativas: admin, dashboard, settings, config
 * - Rutas de autenticación: login, logout, register, auth
 * - Rutas del sistema: api, blog, system, storage, cache
 * - Rutas técnicas: assets, uploads, logs, debug, error
 * - Rutas de servicios: mail, support, search, feed, sitemap
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.1
 * @see App\Rules\NoReservedWords Para la regla de validación de palabras reservadas
 * @updated 2024 - Añadida validación de palabras reservadas en títulos
 */
class PageController extends Controller
{
    /**
     * Muestra una lista paginada de páginas con funcionalidad de búsqueda.
     * 
     * Presenta todas las páginas del sistema para administradores, o solo
     * las páginas del usuario actual para usuarios regulares. Incluye
     * búsqueda avanzada en título, slug y contenido.
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros de búsqueda
     * @return \Illuminate\View\View Vista del listado de páginas con resultados paginados
     */
    public function index(Request $request)
    {
        // Verificar autorización para ver páginas
        $this->authorize('viewAny', Page::class);
        
        $query = $request->input('search', '');
        $user = Auth::user();
        
        // Iniciar la consulta base con relación de usuario para optimizar consultas
        $pagesQuery = Page::with('user');
        
        // Filtrar por usuario si no es administrador (control de acceso granular)
        if (!$user->is_admin) {
            $pagesQuery->where('user_id', $user->id);
        }
        
        // Aplicar búsqueda avanzada si se proporciona un término
        if ($query) {
            $pagesQuery->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")        // Buscar en título
                  ->orWhere('slug', 'like', "%{$query}%")       // Buscar en slug
                  ->orWhere('content', 'like', "%{$query}%");   // Buscar en contenido
            });
        }
        
        // Ejecutar la consulta ordenada por fecha de creación descendente y paginar
        $pages = $pagesQuery->latest()
                   ->paginate(10)
                   ->withQueryString();
        
        return view('admin.pages.index', compact('pages', 'query'));
    }

    /**
     * Muestra el formulario para crear una nueva página estática.
     * 
     * Presenta el formulario de creación de páginas para usuarios autenticados.
     * Incluye campos para título, slug y contenido con editor rich text.
     * 
     * @return \Illuminate\View\View Vista del formulario de creación de página
     */
    public function create()
    {
        // Verificar autorización para crear páginas
        $this->authorize('create', Page::class);
        
        return view('admin.pages.create');
    }

    /**
     * Almacena una nueva página estática en el sistema.
     * 
     * Procesa la creación de una nueva página con validación completa
     * de datos, incluyendo verificación de unicidad del slug, caracteres
     * permitidos y protección contra títulos con palabras reservadas.
     * 
     * Validaciones aplicadas:
     * - Título: requerido, máximo 255 caracteres, sin palabras reservadas
     * - Slug: requerido, único, solo caracteres alfanuméricos y guiones
     * - Contenido: opcional, tipo string
     * - Palabras reservadas bloqueadas: admin, blog, api, dashboard, etc.
     * 
     * @param Request $request Solicitud HTTP con datos de la nueva página
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     * @throws \Illuminate\Validation\ValidationException Si el título contiene palabras reservadas
     */
    public function store(Request $request)
    {
        // Verificar autorización para crear páginas
        $this->authorize('create', Page::class);
        
        // Validar datos de entrada con reglas específicas
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255', new NoReservedWords()],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pages'),          // Slug debe ser único en toda la tabla
                'alpha_dash'                    // Solo letras, números, guiones y guiones bajos
            ],
            'content' => 'nullable|string',
        ]);

        // Asignar automáticamente el usuario actual como creador
        $validatedData['user_id'] = Auth::id();
        Page::create($validatedData);

        return redirect()->route('admin.pages.index')->with('success', 'Página creada correctamente.');
    }

    /**
     * Muestra una página específica en el panel de administración.
     * 
     * Presenta la vista detallada de una página para revisión.
     * Generalmente no se utiliza en el flujo normal del admin.
     * 
     * @param Page $page Instancia de la página a mostrar
     * @return \Illuminate\View\View Vista de detalle de la página
     */
    public function show(Page $page)
    {
        // Verificar autorización para ver esta página específica
        $this->authorize('view', $page);
        
        return view('admin.pages.show', compact('page'));
    }

    /**
     * Muestra el formulario para editar una página específica.
     * 
     * Presenta el formulario de edición con los datos actuales de la página.
     * Solo administradores o el creador de la página pueden acceder.
     * 
     * @param Page $page Instancia de la página a editar
     * @return \Illuminate\View\View Vista del formulario de edición
     */
    public function edit(Page $page)
    {
        // Verificar autorización para editar esta página específica
        $this->authorize('update', $page);
        
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Actualiza una página específica en el sistema.
     * 
     * Procesa la actualización de datos de la página con validación
     * completa, incluyendo verificación de unicidad del slug excluyendo
     * la página actual y protección contra títulos con palabras reservadas.
     * 
     * Validaciones aplicadas:
     * - Título: requerido, máximo 255 caracteres, sin palabras reservadas
     * - Slug: requerido, único (excluyendo página actual), solo caracteres alfanuméricos
     * - Contenido: opcional, tipo string
     * - Prevención de conflictos con rutas del sistema mediante NoReservedWords
     * 
     * @param Request $request Solicitud HTTP con datos actualizados
     * @param Page $page Instancia de la página a actualizar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     * @throws \Illuminate\Validation\ValidationException Si el título contiene palabras reservadas
     */
    public function update(Request $request, Page $page)
    {
        // Verificar autorización para actualizar esta página específica
        $this->authorize('update', $page);

        // Validar datos con regla de unicidad que excluye la página actual
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255', new NoReservedWords()],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pages')->ignore($page->id),   // Excluir página actual de validación de unicidad
                'alpha_dash'                                // Solo caracteres permitidos en URLs
            ],
            'content' => 'nullable|string',
        ]);

        // Actualizar página con datos validados
        $page->update($validatedData);

        return redirect()->route('admin.pages.index')->with('success', 'Página actualizada correctamente.');
    }

    /**
     * Elimina una página específica del sistema.
     * 
     * Elimina permanentemente una página con protecciones especiales
     * para evitar la eliminación de la página de inicio del sitio.
     * Solo administradores pueden eliminar páginas.
     * 
     * @param Page $page Instancia de la página a eliminar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de estado
     */
    public function destroy(Page $page)
    {
        // Verificar autorización para eliminar esta página específica
        $this->authorize('delete', $page);
        
        // Protección especial: no permitir eliminar la página de inicio
        if ($page->is_homepage) {
            return redirect()->route('admin.pages.index')->with('error', 'No se puede eliminar la página de inicio.');
        }

        // Eliminar página (las relaciones se manejan según configuración del modelo)
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Página eliminada correctamente.');
    }

    /**
     * Establece una página específica como la página de inicio del sitio.
     * 
     * Cambia la configuración de página de inicio de manera atómica,
     * desactivando la página de inicio actual y activando la nueva.
     * Solo administradores pueden realizar esta acción.
     * 
     * @param Page $page Instancia de la página a establecer como inicio
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function setHomepage(Page $page)
    {
        // Verificar autorización para establecer página como inicio
        $this->authorize('setAsHomepage', $page);
        
        // Usar transacción para garantizar consistencia de datos
        DB::transaction(function () use ($page) {
            // Desactivar todas las páginas de inicio actuales
            Page::where('is_homepage', true)->update(['is_homepage' => false]);
            // Activar la página seleccionada como nueva página de inicio
            $page->update(['is_homepage' => true]);
        });

        return redirect()->route('admin.pages.index')->with('success', '\"' . $page->title . '\" establecida como página de inicio.');
    }
}
