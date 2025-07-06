<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Commenter;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as BaseResponse;

/**
 * Middleware para autenticación de comentaristas anónimos mediante cookies.
 * 
 * Este middleware implementa un sistema de identificación persistente para usuarios
 * no registrados que desean comentar en el blog. Utiliza cookies seguras para
 * mantener la identidad del comentarista entre sesiones, permitiendo funcionalidades
 * como edición de comentarios propios y moderación básica.
 * 
 * Características principales:
 * - Identificación persistente mediante tokens únicos en cookies
 * - Creación automática de comentaristas anónimos
 * - Seguimiento de actividad (IP, user agent, última visita)
 * - Compatibilidad con usuarios registrados (bypass automático)
 * - Cookies seguras con configuración de privacidad
 * 
 * Flujo de funcionamiento:
 * 1. Si el usuario está autenticado, omite el procesamiento
 * 2. Verifica si existe cookie de comentarista
 * 3. Si no existe, crea nuevo comentarista y establece cookie
 * 4. Si existe, valida el token y actualiza actividad
 * 5. Adjunta información del comentarista a la request
 * 
 * El sistema permite que usuarios anónimos tengan una experiencia personalizada
 * sin requerir registro completo, manteniendo la privacidad y seguridad.
 * 
 * @package App\Http\Middleware
 * @author Sistema CMS TFG
 * @version 1.0.0
 */
class CommentAuth
{
    /**
     * Nombre de la cookie utilizada para identificar al comentarista.
     * 
     * Esta constante define el nombre de la cookie que se utiliza para almacenar
     * el token de identificación del comentarista anónimo. La cookie es httpOnly
     * y segura para prevenir acceso desde JavaScript y ataques XSS.
     *
     * @var string
     */
    protected $cookieName = 'commenter_token';

    /**
     * Gestionar una petición entrante para autenticación de comentaristas.
     * 
     * Este método es el punto de entrada principal del middleware. Maneja todo el
     * flujo de autenticación de comentaristas anónimos, desde la verificación de
     * usuarios registrados hasta la creación y validación de tokens de comentaristas.
     * 
     * Flujo detallado:
     * 1. Verifica si hay usuario registrado autenticado (bypass)
     * 2. Obtiene token de comentarista desde cookie
     * 3. Si no hay token: crea nuevo comentarista y establece cookie
     * 4. Si hay token: valida existencia del comentarista
     * 5. Si token inválido: crea nuevo comentarista y actualiza cookie
     * 6. Si token válido: actualiza timestamp de actividad
     * 7. Adjunta comentarista a la request para uso posterior
     * 
     * El middleware asegura que siempre haya un comentarista identificado para
     * usuarios no registrados, permitiendo funcionalidades como moderación y
     * seguimiento de comentarios.
     *
     * @param Request $request La solicitud HTTP entrante
     * @param Closure $next El siguiente middleware en la cadena
     * @return mixed Respuesta HTTP, posiblemente con cookie de comentarista
     * 
     * @example
     * // Para usuario no registrado sin cookie:
     * // 1. Crea nuevo Commenter con token único
     * // 2. Establece cookie 'commenter_token' por 6 meses
     * // 3. Adjunta commenter a $request->attributes
     * // 
     * // Para usuario con cookie válida:
     * // 1. Encuentra Commenter por token
     * // 2. Actualiza last_seen_at
     * // 3. Adjunta commenter a $request->attributes
     */
    public function handle(Request $request, Closure $next)
    {
        // Omitir si ya está autenticado como usuario registrado
        if (Auth::check()) {
            return $next($request);
        }

        // Obtener el token del comentarista desde la cookie
        $token = $request->cookie($this->cookieName);
        
        // Si no existe token, crear un nuevo comentarista
        if (! $token) {
            $commenter = $this->createNewCommenter($request);
            $token = $commenter->token;
            
            // Adjuntar el comentarista a la petición
            $request->attributes->add(['commenter' => $commenter]);
            
            // Obtener la respuesta
            $response = $next($request);
            
            // Establecer la cookie con el token
            return $response->withCookie($this->createCookie($token));
        }
        
        // Intentar encontrar el comentarista por token
        $commenter = Commenter::where('token', $token)->first();
        
        // Si no se encuentra comentarista con este token, crear uno nuevo
        if (! $commenter) {
            $commenter = $this->createNewCommenter($request);
            $token = $commenter->token;
            
            // Actualizar la cookie con el nuevo token
            return $next($request)->withCookie($this->createCookie($token));
        }
        
        // Actualizar timestamp de última visita
        $commenter->update(['last_seen_at' => now()]);
        
        // Adjuntar el comentarista a la petición
        $request->attributes->add(['commenter' => $commenter]);
        
        return $next($request);
    }
    
    /**
     * Crear un nuevo comentarista anónimo con información de la request.
     * 
     * Crea una nueva instancia de Commenter en la base de datos con información
     * básica extraída de la request HTTP. Esta información permite identificar
     * y rastrear la actividad del comentarista sin comprometer su privacidad.
     * 
     * Información almacenada:
     * - IP address: Para moderación y prevención de spam
     * - User agent: Para identificación de dispositivo/navegador
     * - Token único: Para identificación persistente
     * - Timestamps: Para seguimiento de actividad
     * 
     * El token generado es único y seguro, utilizando hash SHA-256 de una
     * cadena aleatoria para prevenir colisiones y ataques de predicción.
     *
     * @param Request $request La solicitud HTTP con información del cliente
     * @return Commenter Nueva instancia de comentarista creada y guardada
     * 
     * @example
     * // Crea registro en tabla 'commenters':
     * // {
     * //   "ip_address": "192.168.1.100",
     * //   "user_agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)...",
     * //   "token": "a1b2c3d4e5f6...",
     * //   "created_at": "2024-01-15 10:30:00",
     * //   "last_seen_at": "2024-01-15 10:30:00"
     * // }
     */
    protected function createNewCommenter(Request $request): Commenter
    {
        return Commenter::create([
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'token' => $this->generateUniqueToken(),
        ]);
    }
    
    /**
     * Generar un token único y seguro para el comentarista.
     * 
     * Genera un token criptográficamente seguro y único para identificar al
     * comentarista. Utiliza un bucle para asegurar que el token generado no
     * exista ya en la base de datos, garantizando unicidad absoluta.
     * 
     * Proceso de generación:
     * 1. Genera cadena aleatoria de 60 caracteres
     * 2. Aplica hash SHA-256 para mayor seguridad
     * 3. Verifica unicidad en base de datos
     * 4. Repite hasta encontrar token único
     * 
     * El uso de SHA-256 proporciona:
     * - Longitud fija y predecible
     * - Resistencia a ataques de colisión
     * - Imposibilidad de reversión
     * - Distribución uniforme de valores
     *
     * @return string Token único de 64 caracteres hexadecimales
     * 
     * @example
     * // Ejemplo de token generado:
     * // "a1b2c3d4e5f67890abcdef1234567890abcdef1234567890abcdef1234567890"
     * // 
     * // El token es único en la tabla commenters y criptográficamente seguro
     */
    protected function generateUniqueToken(): string
    {
        do {
            $token = hash('sha256', Str::random(60));
        } while (Commenter::where('token', $token)->exists());
        
        return $token;
    }

    /**
     * Crear una nueva instancia de cookie para el token del comentarista.
     * 
     * Crea una cookie segura y persistente para almacenar el token de identificación
     * del comentarista. La cookie está configurada con las mejores prácticas de
     * seguridad para prevenir ataques XSS, CSRF y man-in-the-middle.
     * 
     * Configuración de seguridad:
     * - HttpOnly: Previene acceso desde JavaScript
     * - Secure: Solo se envía por HTTPS (en producción)
     * - SameSite: Protección contra CSRF
     * - Duración: 6 meses para persistencia a largo plazo
     * - Path: Disponible en toda la aplicación
     * 
     * La duración de 6 meses permite que los comentaristas mantengan su
     * identidad entre visitas espaciadas, mejorando la experiencia de usuario
     * sin comprometer la seguridad.
     *
     * @param string $token El token único del comentarista a almacenar
     * @return \Symfony\Component\HttpFoundation\Cookie Instancia de cookie configurada
     * 
     * @example
     * // Cookie creada con configuración:
     * // Name: 'commenter_token'
     * // Value: 'a1b2c3d4e5f6...'
     * // Expires: +6 meses
     * // HttpOnly: true
     * // Secure: true (en producción)
     * // SameSite: 'lax'
     */
    protected function createCookie(string $token)
    {
        // Duración de 6 meses (6 * 30 * 24 * 60 minutos)
        $lifetime = 6 * 30 * 24 * 60;
        $secure = config('session.secure', false);
        
        return cookie(
            name: $this->cookieName,
            value: $token,
            minutes: $lifetime,
            path: '/',
            domain: null,
            secure: $secure,
            httpOnly: true,
            sameSite: 'lax',
            raw: false
        );
    }
}
