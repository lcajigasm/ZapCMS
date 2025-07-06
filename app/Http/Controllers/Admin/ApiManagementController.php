<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use App\Models\ApiLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Exception;

/**
 * Controlador ApiManagementController - Gestión completa de la API REST del sistema
 * 
 * Este controlador proporciona herramientas administrativas completas para la gestión
 * de la API REST del CMS, incluyendo configuración de estado, gestión de tokens de
 * acceso, monitoreo de logs de solicitudes y configuración de políticas de throttling.
 * Es fundamental para el control y seguridad del acceso programático al sistema.
 * 
 * Funcionalidades principales:
 * - Panel de configuración general de la API (habilitar/deshabilitar)
 * - Gestión completa de tokens de acceso personal (Sanctum)
 * - Monitoreo y análisis de logs de solicitudes API
 * - Configuración de políticas de throttling y rate limiting
 * - Gestión de retención de logs con limpieza automática
 * - Creación y revocación de tokens con permisos granulares
 * - Filtrado avanzado de logs por múltiples criterios
 * - Auditoría completa de accesos y operaciones API
 * 
 * Características de seguridad:
 * - Autorización granular mediante Gates y Policies
 * - Validación robusta de datos de entrada
 * - Logging detallado de todas las operaciones administrativas
 * - Transacciones de base de datos para integridad
 * - Manejo de errores con fallbacks seguros
 * - Protección contra ataques de enumeración
 * - Verificación de permisos por operación
 * 
 * Gestión de tokens:
 * - Creación de tokens con nombres descriptivos
 * - Asignación de tokens a usuarios específicos
 * - Revocación inmediata de tokens comprometidos
 * - Visualización de tokens activos con metadatos
 * - Tracking de último uso y estadísticas
 * 
 * Monitoreo y análisis:
 * - Logs detallados de todas las solicitudes API
 * - Filtrado por método HTTP, código de estado, usuario
 * - Análisis de patrones de uso y endpoints populares
 * - Detección de intentos de acceso no autorizado
 * - Métricas de rendimiento y tiempo de respuesta
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class ApiManagementController extends Controller
{
    /**
     * Muestra la página principal de gestión de configuración de la API.
     * 
     * Presenta el panel de control principal para la configuración de la API
     * incluyendo el estado actual (habilitada/deshabilitada) y opciones de
     * configuración general. Punto de entrada para todas las operaciones
     * de gestión de la API.
     *
     * @return View Vista del panel principal de gestión API
     */
    public function index(): View
    {
        // Obtener estado actual de la API desde configuraciones del sistema
        $apiEnabledSetting = Setting::where('key', 'api_enabled')->first();
        $apiEnabled = $apiEnabledSetting ? (bool) $apiEnabledSetting->value : false; // Por defecto deshabilitada por seguridad

        return view('admin.api.index', compact('apiEnabled'));
    }

    /**
     * Muestra la página de gestión de tokens de acceso personal.
     * 
     * Presenta una interfaz completa para la gestión de tokens de acceso
     * personal de Sanctum, incluyendo listado de tokens existentes,
     * creación de nuevos tokens y asignación a usuarios específicos.
     *
     * @return View Vista de gestión de tokens con listado paginado
     */
    public function tokens(): View
    {
        // Cargar tokens con relación de usuario para evitar consultas N+1
        $tokens = PersonalAccessToken::with('tokenable')->latest()->paginate(15);
        $users = User::orderBy('name')->get(); // Usuarios disponibles para asignación de tokens
        return view('admin.api.tokens', compact('tokens', 'users'));
    }

    /**
     * Muestra el listado de logs de solicitudes API con filtrado avanzado.
     * 
     * Proporciona una interfaz completa para el monitoreo y análisis de
     * solicitudes API incluyendo filtrado por múltiples criterios, paginación
     * y visualización de detalles de cada solicitud para auditoría y debugging.
     *
     * @param Request $request Solicitud HTTP con parámetros de filtrado
     * @return View Vista de logs con resultados filtrados y paginados
     * @throws ValidationException Cuando los datos de filtrado no son válidos
     */
    public function logs(Request $request): View
    {
        // Verificar autorización para ver logs de API
        $this->authorize('viewAny', ApiLog::class);
        
        try {
            // Validar parámetros de filtrado con reglas específicas
            $validated = $request->validate([
                'method' => ['nullable', 'string', 'in:GET,POST,PUT,PATCH,DELETE'],    // Métodos HTTP válidos
                'status_code' => ['nullable', 'integer'],                              // Código de estado HTTP
                'date_from' => ['nullable', 'date'],                                   // Fecha inicio del rango
                'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],        // Fecha fin (posterior a inicio)
                'user_id' => ['nullable', 'integer', 'exists:users,id'],              // Usuario existente
                'endpoint' => ['nullable', 'string'],                                  // Endpoint o ruta
            ]);
            
            // Construir consulta base para logs de API
            $query = ApiLog::query();

            // Aplicar filtros condicionalmente según parámetros proporcionados
            if ($request->filled('method')) {
                $query->where('method', $validated['method']);
            }

            if ($request->filled('status_code')) {
                $query->where('status_code', $validated['status_code']);
            }
            
            if ($request->filled('endpoint')) {
                $query->where('endpoint', 'like', '%' . $validated['endpoint'] . '%');
            }
            
            // Filtros de rango de fechas para análisis temporal
            if ($request->filled('date_from')) {
                $query->whereDate('requested_at', '>=', $validated['date_from']);
            }
            
            if ($request->filled('date_to')) {
                $query->whereDate('requested_at', '<=', $validated['date_to']);
            }
            
            // Filtro por usuario solo si está autorizado para ver usuarios
            if ($request->filled('user_id') && Gate::allows('viewAny', User::class)) {
                $query->where('user_id', $validated['user_id']);
            }

            // Cargar relaciones para evitar problemas de consultas N+1
            $query->with(['user:id,name', 'token']); 

            // Ejecutar consulta con ordenamiento y paginación
            $logs = $query->orderBy('requested_at', 'desc')                    // Más recientes primero
                          ->paginate(15)                                       // 15 logs por página
                          ->withQueryString();                                 // Preservar parámetros de filtrado en paginación
            
            // Obtener usuarios para desplegable de filtrado
            $users = User::orderBy('name')->get();
            
            // Construir array de filtros activos para mantener estado en la vista
            $filters = [];
            if ($request->filled('method')) $filters['method'] = $request->method;
            if ($request->filled('status_code')) $filters['status_code'] = $request->status_code;
            if ($request->filled('date_from')) $filters['date_from'] = $request->date_from;
            if ($request->filled('date_to')) $filters['date_to'] = $request->date_to;
            if ($request->filled('user_id')) $filters['user_id'] = $request->user_id;
            if ($request->filled('endpoint')) $filters['endpoint'] = $request->endpoint;
            
            return view('admin.api.logs', compact('logs', 'users', 'filters'));
        } catch (ValidationException $e) {
            // Registrar error de validación para debugging
            Log::warning('Invalid API log filter parameters', [
                'errors' => $e->errors(),
                'user_id' => $request->user()?->id
            ]);
            
            throw $e;
        } catch (Exception $e) {
            // Registrar errores inesperados para diagnóstico
            Log::error('Unexpected error in API logs view', [
                'exception' => $e->getMessage(),
                'user_id' => $request->user()?->id
            ]);
            
            // Fallback seguro con vista básica sin filtros
            return view('admin.api.logs', [
                'logs' => ApiLog::orderBy('requested_at', 'desc')->paginate(15),
                'users' => User::orderBy('name')->get(),
                'filters' => [],
                'error' => __('api.error_fetching_logs')
            ]);
        }
    }

    /**
     * Actualiza la configuración general de la API del sistema.
     * 
     * Procesa la actualización de configuraciones críticas de la API incluyendo
     * estado de habilitación, políticas de retención de logs y configuraciones
     * de throttling. Utiliza transacciones para garantizar consistencia.
     *
     * @param Request $request Solicitud HTTP con datos de configuración
     * @return RedirectResponse Redirección con mensaje de confirmación
     * @throws ValidationException Si los datos de entrada no son válidos
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        try {
            // Verificar permisos - solo usuarios con permisos de administración
            $this->authorize('updateAny', Setting::class);

            // Validar datos de configuración con reglas específicas
            $validated = $request->validate([
                'api_enabled' => ['required', 'boolean'],                                      // Estado de la API
                'api_log_retention_days' => ['required', 'integer', 'min:1', 'max:365'],     // Retención de logs (1-365 días)
                'api_throttle_max_attempts' => ['sometimes', 'nullable', 'integer', 'min:10', 'max:1000'], // Límite de intentos
                'api_throttle_decay_minutes' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:60'],   // Tiempo de decay
            ]);

            // Usar transacción para asegurar que todas las configuraciones se actualicen atómicamente
            DB::transaction(function () use ($validated, $request) {
                // Actualizar configuración principal de API habilitada/deshabilitada
                Setting::updateOrCreate(
                    ['key' => 'api_enabled'],
                    ['value' => $validated['api_enabled']]
                );

                // Configuración de retención de logs para limpieza automática
                Setting::updateOrCreate(
                    ['key' => 'api_log_retention_days'],
                    ['value' => $validated['api_log_retention_days']]
                );

                // Configuraciones opcionales de throttling si se proporcionan
                if (isset($validated['api_throttle_max_attempts'])) {
                    Setting::updateOrCreate(
                        ['key' => 'api_throttle_max_attempts'],
                        ['value' => $validated['api_throttle_max_attempts']]
                    );
                }

                if (isset($validated['api_throttle_decay_minutes'])) {
                    Setting::updateOrCreate(
                        ['key' => 'api_throttle_decay_minutes'],
                        ['value' => $validated['api_throttle_decay_minutes']]
                    );
                }
                
                // Registrar cambio en configuración para auditoría
                Log::info('API settings updated', [
                    'user_id' => $request->user() ? $request->user()->id : null,
                    'api_enabled' => (bool) $validated['api_enabled'],
                    'retention_days' => $validated['api_log_retention_days']
                ]);
            });

            return redirect()->route('admin.api.index')
                ->with('success', __('api.settings_updated'));
        } catch (ValidationException $e) {
            // Redirigir con los errores de validación
            return redirect()->route('admin.api.index')
                ->withErrors($e->errors())
                ->withInput();
        } catch (AuthorizationException $e) {
            Log::warning('Unauthorized attempt to update API settings', [
                'user_id' => $request->user() ? $request->user()->id : null
            ]);
            
            return redirect()->route('admin.api.index')
                ->with('error', __('No estás autorizado para modificar la configuración de la API.'));
        } catch (Exception $e) {
            Log::error('Error updating API settings', [
                'exception' => $e->getMessage(),
                'user_id' => $request->user() ? $request->user()->id : null
            ]);
            
            return redirect()->route('admin.api.index')
                ->with('error', __('Ha ocurrido un error al actualizar la configuración de la API.'));
        }
    }

    /**
     * Revoke (delete) an API token.
     *
     * @param int $tokenId ID del token a revocar
     * @return RedirectResponse
     */
    public function revokeToken(Request $request, int $tokenId): RedirectResponse
    {
        try {
            // Verificar si existe el token
            $token = PersonalAccessToken::findOrFail($tokenId);
            
            // Verificar si el usuario es administrador o el dueño del token (simplificación)
            if (!$request->user()->is_admin && $request->user()->id !== $token->tokenable_id) {
                abort(403, 'No tienes permisos para revocar este token API.');
            }
            
            DB::transaction(function() use ($token, $request) {
                // Registrar información antes de eliminar el token
                $tokenData = [
                    'id' => $token->id,
                    'name' => $token->name,
                    'user_id' => $token->tokenable_id,
                    'user_type' => $token->tokenable_type,
                    'revoked_by' => $request->user() ? $request->user()->id : null,
                ];
                
                // Eliminar el token
                $token->delete();
                
                // Registrar la acción en el log del sistema
                Log::info('API token revoked', $tokenData);
            });
            
            return redirect()->route('admin.api.tokens')
                ->with('success', __('api.token_revoked'));
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Attempted to revoke non-existent API token', [
                'token_id' => $tokenId,
                'user_id' => $request->user() ? $request->user()->id : null,
            ]);
            
            // Devolver un 404 para tokens no existentes
            abort(404, __('El token solicitado no existe.'));
                
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            Log::warning('Unauthorized attempt to revoke API token', [
                'token_id' => $tokenId, 
                'user_id' => $request->user() ? $request->user()->id : null,
            ]);
            
            return redirect()->route('admin.api.tokens')
                ->with('error', __('No estás autorizado para revocar este token.'));
                
        } catch (Exception $e) {
            Log::error('Error revoking API token', [
                'token_id' => $tokenId,
                'user_id' => $request->user() ? $request->user()->id : null,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.api.tokens')
                ->with('error', __('Ha ocurrido un error al revocar el token.'));
        }
    }

    /**
     * Create a new API token for a specified user.
     * 
     * @throws ValidationException Si los datos de entrada no son válidos
     */
    public function storeToken(Request $request): RedirectResponse
    {
        // Validar los datos de entrada primero
        try {
            $validated = $request->validate([
                'user_id' => ['required', 'integer', 'exists:users,id'],
                'name' => ['required', 'string', 'max:255'],
                'abilities' => ['sometimes', 'array'],
                'abilities.*' => ['string', 'in:read,write,delete,admin']
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.api.tokens')
                ->withErrors($e->errors())
                ->withInput();
        }
        
        try {
            // Verificar si el usuario es administrador (simplificamos la autorización)
            if (!$request->user()->is_admin) {
                abort(403, 'No tienes permisos para crear tokens API.');
            }

            // Verificar primero si la API está habilitada
            $apiEnabled = (bool) Setting::where('key', 'api_enabled')->value('value') ?? false;
            
            if (!$apiEnabled) {
                return redirect()->route('admin.api.tokens')
                    ->with('error', __('api.cannot_create_tokens_api_disabled'));
            }

            // Iniciar una transacción de base de datos
            return DB::transaction(function () use ($validated, $request) {
                // Encontrar el usuario
                $user = User::findOrFail($validated['user_id']);
                
                // Verificar si el usuario actual puede crear tokens para el usuario solicitado
                if ($request->user()->id !== $user->id && !$request->user()->hasRole('admin')) {
                    throw new Exception('No autorizado para crear tokens para otros usuarios');
                }

                // Determinar permisos - Usar los pasados o default a 'sólo lectura'
                $abilities = $validated['abilities'] ?? ['read'];
                
                // Si el usuario es admin, permitir todos los permisos (*)
                if ($request->user()->hasRole('admin')) {
                    $abilities = ['*'];
                }
                
                // Generar un nombre único para el token si no se proporciona
                $tokenName = trim($validated['name']) ?: 'API Token ' . Str::random(8);
                
                // Crear el token con los permisos específicos
                $newToken = $user->createToken($tokenName, $abilities);
                
                // El token en texto plano sólo está disponible en este momento
                $plainTextToken = $newToken->plainTextToken;

                // Registrar la creación del token en el log de sistema
                Log::info('API token created', [
                    'creator_id' => $request->user()->id,
                    'user_id' => $user->id,
                    'token_name' => $tokenName,
                    'abilities' => $abilities,
                    'token_id' => explode('|', $plainTextToken)[0] // Guardar solo el ID, no el token
                ]);

                // Redirigir con mensaje de éxito, usando 'status' y 'token' como espera la vista
                return redirect()->route('admin.api.tokens')
                    ->with('status', 'token-created')
                    ->with('token', $plainTextToken);
            });
        } catch (Exception $e) {
            Log::error('Error creating API token', [
                'exception' => $e->getMessage(),
                'user_id' => $request->user()?->id
            ]);
            
            return redirect()->route('admin.api.tokens')
                ->with('error', __('api.error_creating_token'));
        }
    }
}
