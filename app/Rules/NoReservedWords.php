<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Regla de validación personalizada para prevenir el uso de palabras reservadas en títulos de páginas.
 * 
 * Esta regla de validación verifica que los títulos de las páginas no utilicen palabras que están
 * reservadas para rutas del sistema, rutas administrativas, o rutas comunes del sitio web.
 * La validación es insensible a mayúsculas/minúsculas y ignora caracteres especiales.
 * 
 * Funcionalidades principales:
 * - Verifica coincidencias exactas con palabras reservadas
 * - Verifica que los títulos no comiencen con palabras reservadas
 * - Validación insensible a mayúsculas y minúsculas  
 * - Ignora caracteres especiales, espacios y puntuación
 * - Lista completa de palabras reservadas predefinidas
 * 
 * Ejemplos de títulos que fallarán la validación:
 * - "admin" (coincidencia exacta)
 * - "Admin Panel" (comienza con palabra reservada)
 * - "a.d.m.i.n" (caracteres especiales ignorados)
 * - "BLOG" (insensible a mayúsculas)
 * 
 * Ejemplos de títulos válidos:
 * - "Mi página de administración" (no comienza con palabra reservada)
 * - "Sobre nuestro equipo admin" (contiene pero no comienza con palabra reservada)
 * - "Página principal" (no contiene ninguna palabra reservada)
 * 
 * Casos de uso:
 * - Validación de títulos de páginas estáticas
 * - Prevención de conflictos con rutas del sistema
 * - Protección de rutas administrativas
 * - Evitar confusión en la navegación del sitio
 * 
 * @package App\Rules
 * @author Luis Cajigas
 * @version 1.0
 * @see App\Http\Controllers\Admin\PageController Para uso en validación de páginas
 */
class NoReservedWords implements ValidationRule
{
    /**
     * Lista de palabras reservadas que no pueden ser usadas como títulos de páginas.
     * 
     * Esta lista incluye:
     * - Rutas administrativas (admin, dashboard, settings)
     * - Rutas de autenticación (login, logout, register)
     * - Rutas del sistema (api, config, system)
     * - Rutas comunes del sitio (blog, home, about, contact)
     * - Rutas técnicas (assets, storage, cache, logs)
     * - Rutas de desarrollo (dev, test, debug)
     * - Rutas de servicios (mail, support, help, search)
     *
     * @var array<string> Lista de palabras reservadas en minúsculas
     */
    protected array $reservedWords = [
        // Rutas administrativas
        'admin',
        'dashboard',
        'settings',
        'config',
        'system',
        
        // Rutas de autenticación
        'login',
        'logout',
        'register',
        'password',
        'profile',
        'auth',
        'oauth',
        'token',
        'session',
        
        // Rutas principales del sitio
        'blog',
        'home',
        'about',
        'contact',
        'privacy',
        'terms',
        'cookies',
        
        // Rutas de API y servicios
        'api',
        'feed',
        'rss',
        'xml',
        'json',
        'sitemap',
        'robots',
        
        // Rutas de archivos y recursos
        'css',
        'js',
        'images',
        'assets',
        'uploads',
        'storage',
        'public',
        'private',
        'protected',
        'secure',
        
        // Rutas de sistema y logs
        'cache',
        'log',
        'logs',
        'debug',
        'error',
        'errors',
        
        // Rutas de desarrollo
        'test',
        'tests',
        'dev',
        'development',
        'staging',
        'production',
        
        // Rutas de servicios web
        'www',
        'ftp',
        'mail',
        'support',
        'help',
        'search',
        
        // Rutas de marketing
        'newsletter',
        'subscribe',
        'unsubscribe',
        
        // Rutas de usuarios
        'user',
        'users',
    ];

    /**
     * Ejecuta la validación de la regla.
     * 
     * Verifica que el valor proporcionado no sea una palabra reservada
     * ni comience con una palabra reservada. La comparación es insensible
     * a mayúsculas y minúsculas, e ignora caracteres especiales.
     *
     * @param string $attribute Nombre del atributo siendo validado
     * @param mixed $value Valor a validar
     * @param \Closure $fail Closure para marcar la validación como fallida
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Convertir el valor a minúsculas para comparación insensible a mayúsculas
        $normalizedValue = strtolower(trim($value));
        
        // Eliminar caracteres especiales y espacios para comparar solo el texto
        $cleanValue = preg_replace('/[^a-z0-9]/', '', $normalizedValue);
        
        // Verificar si el título contiene alguna palabra reservada
        foreach ($this->reservedWords as $reservedWord) {
            // Verificar coincidencia exacta
            if ($cleanValue === $reservedWord) {
                $fail("El título no puede usar la palabra reservada '{$reservedWord}'.");
                return;
            }
            
            // Verificar si el título comienza con una palabra reservada
            if (str_starts_with($cleanValue, $reservedWord) && strlen($cleanValue) > strlen($reservedWord)) {
                $fail("El título no puede comenzar con la palabra reservada '{$reservedWord}'.");
                return;
            }
        }
    }
}
