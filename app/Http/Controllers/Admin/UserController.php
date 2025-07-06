<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules;

/**
 * Controlador UserController - Gestiona los usuarios del sistema desde el panel de administración
 * 
 * Este controlador maneja todas las operaciones CRUD para la gestión de usuarios
 * desde el panel de administración. Incluye funcionalidades especiales como
 * creación de usuarios con envío automático de emails de bienvenida y tokens
 * para establecimiento de contraseñas.
 * 
 * Funcionalidades principales:
 * - Listado paginado de usuarios con búsqueda
 * - Creación de usuarios con envío automático de email de bienvenida
 * - Edición de perfiles de usuario y permisos de administrador
 * - Eliminación de usuarios con protecciones de seguridad
 * - Gestión de tokens para establecimiento de contraseñas iniciales
 * - Sistema de logs detallado para auditoría
 * - Transacciones de base de datos para integridad de datos
 * - Validación robusta con reglas personalizadas
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class UserController extends Controller
{
    /**
     * Muestra una lista paginada de usuarios con funcionalidad de búsqueda.
     * 
     * Presenta todos los usuarios del sistema con capacidades de búsqueda
     * por nombre y email. Los resultados se paginan para mejorar el rendimiento
     * y la experiencia de usuario.
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros de búsqueda
     * @return \Illuminate\View\View Vista del listado de usuarios con resultados paginados
     */
    public function index(Request $request)
    {
        $query = $request->input('search');
        
        // Construir consulta base para usuarios
        $users = User::query();
        
        // Aplicar filtros de búsqueda si se proporciona un término
        if ($query) {
            $users->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")      // Buscar en nombre
                  ->orWhere('email', 'like', "%{$query}%");  // Buscar en email
            });
        }
        
        // Ordenar por ID descendente (más recientes primero) y paginar
        $users = $users->orderBy('id', 'desc')->paginate(10);
        
        return view('admin.users.index', compact('users', 'query'));
    }

    /**
     * Muestra el formulario para crear un nuevo usuario.
     * 
     * Presenta el formulario de creación de usuarios para administradores.
     * El formulario incluye campos para información básica y permisos.
     * 
     * @return \Illuminate\View\View Vista del formulario de creación de usuario
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Almacena un usuario recién creado y envía email de bienvenida con token.
     * 
     * Crea un nuevo usuario en el sistema con una contraseña temporal y genera
     * un token único para que el usuario pueda establecer su contraseña inicial.
     * Envía automáticamente un email de bienvenida con el enlace de activación.
     * 
     * @param Request $request Solicitud HTTP con datos del nuevo usuario
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de estado
     */
    public function store(Request $request)
    {
        // Verificar integridad del esquema de base de datos antes de proceder
        try {
            if (!Schema::hasColumn('users', 'password_set_token') || !Schema::hasColumn('users', 'password_set_token_expires_at')) {
                Log::error('Las columnas password_set_token o password_set_token_expires_at no existen en la tabla users', [
                    'action' => 'UserController@store',
                ]);
                return redirect()->route('admin.users.index')
                    ->with('error', 'Error de configuración: Faltan columnas en la base de datos. Por favor, contacte al administrador del sistema.');
            }
        } catch (\Exception $e) {
            Log::error('Error al verificar esquema de base de datos: ' . $e->getMessage());
        }
        
        // Validar datos de entrada con reglas específicas
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'is_admin' => ['boolean'],
        ]);
        
        try {
            // Iniciar transacción para garantizar integridad de datos
            DB::beginTransaction();
            
            // Generar token único para establecimiento de contraseña
            $token = Str::random(64);
            
            // Crear usuario con contraseña temporal y token de activación
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(Str::random(32)),                    // Contraseña temporal aleatoria
                'is_admin' => $request->has('is_admin'),
                'password_set_token' => $token,
                'password_set_token_expires_at' => now()->addHours(48),      // Token válido por 48 horas
                'preferred_locale' => $request->preferred_locale ?? config('app.locale'),
            ]);
            
            try {
                // Generar URL de activación con token y email
                $url = URL::route('password.set', [
                    'token' => $token,
                    'email' => $user->email,
                ]);
                
                // Enviar email de bienvenida con enlace de activación
                Mail::send('emails.welcome', ['user' => $user, 'url' => $url], function ($message) use ($user) {
                    $message->to($user->email, $user->name)
                            ->subject('Bienvenido al Sistema - Establece tu contraseña');
                });
                
                // Registrar información detallada para auditoría y diagnóstico
                Log::info('Usuario creado y email de bienvenida enviado', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'admin_id' => Auth::id(),
                    'token' => $token,
                    'mail_config' => [
                        'driver' => config('mail.default'),
                        'host' => config('mail.mailers.smtp.host'),
                        'port' => config('mail.mailers.smtp.port'),
                        'from' => config('mail.from.address')
                    ]
                ]);
            } catch (\Exception $e) {
                // Log detallado de errores de email sin interrumpir la creación del usuario
                Log::error('Error al enviar la notificación: ' . $e->getMessage(), [
                    'user_id' => $user->id,
                    'exception' => get_class($e),
                    'trace' => $e->getTraceAsString()
                ]);
            }
            
            // Confirmar transacción si todo salió bien
            DB::commit();
            
            return redirect()->route('admin.users.index')
                ->with('success', __('users.created_with_email'));
                
        } catch (\Exception $e) {
            // Revertir transacción en caso de error
            DB::rollBack();
            
            // Log detallado del error para debugging
            Log::error('Error al crear usuario: ' . $e->getMessage(), [
                'email' => $request->email,
                'admin_id' => Auth::id(),
                'exception' => get_class($e),
            ]);
            
            return redirect()->route('admin.users.index')
                ->with('error', __('users.creation_error'));
        }
    }

    /**
     * Muestra el formulario para editar un usuario específico.
     * 
     * Presenta el formulario de edición con los datos actuales del usuario.
     * Permite modificar información personal y permisos de administrador.
     * 
     * @param User $user Instancia del usuario a editar
     * @return \Illuminate\View\View Vista del formulario de edición
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Actualiza la información de un usuario específico.
     * 
     * Procesa la actualización de datos del usuario, incluyendo cambio
     * opcional de contraseña. Valida que el email siga siendo único
     * excluyendo el usuario actual.
     * 
     * @param Request $request Solicitud HTTP con datos actualizados
     * @param User $user Instancia del usuario a actualizar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function update(Request $request, User $user)
    {
        // Validar datos con regla de unicidad que excluye el usuario actual
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'is_admin' => ['boolean'],
        ]);

        // Actualizar contraseña solo si se proporciona una nueva
        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->password = Hash::make($request->password);
        }

        // Actualizar campos básicos del usuario
        $user->name = $request->name;
        $user->email = $request->email;
        $user->is_admin = $request->has('is_admin');
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Elimina un usuario específico del sistema.
     * 
     * Elimina permanentemente un usuario con protecciones de seguridad
     * para evitar que un administrador elimine su propia cuenta.
     * 
     * @param User $user Instancia del usuario a eliminar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de estado
     */
    public function destroy(User $user)
    {
        // Protección de seguridad: evitar auto-eliminación
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // Eliminar usuario (las relaciones se manejan según configuración del modelo)
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
} 