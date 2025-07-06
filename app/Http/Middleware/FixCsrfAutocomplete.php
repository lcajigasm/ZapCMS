<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware para corregir autocomplete en tokens CSRF
 * 
 * Este middleware soluciona el problema de validación HTML donde Laravel
 * automáticamente agrega autocomplete="off" a los campos hidden del token CSRF,
 * lo cual viola los estándares HTML ya que los campos hidden no deben tener
 * atributos de autocomplete.
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class FixCsrfAutocomplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Solo procesar respuestas HTML válidas, evitar tests e interferencia
        if ($this->shouldProcessResponse($response)) {
            $content = $response->getContent();
            
            // Solo procesar si hay tokens CSRF específicos con autocomplete="off"
            if ($this->needsCsrfFix($content)) {
                $newContent = $this->fixCsrfAutocomplete($content);
                
                // Solo actualizar si hubo cambios válidos
                if ($newContent !== null && $newContent !== $content) {
                    $response->setContent($newContent);
                }
            }
        }

        return $response;
    }

    /**
     * Determina si la respuesta debe ser procesada por el middleware.
     */
    private function shouldProcessResponse($response): bool
    {
        return !app()->runningInConsole() && 
               !app()->runningUnitTests() &&
               $response instanceof \Illuminate\Http\Response &&
               $response->headers->get('content-type') && 
               str_contains($response->headers->get('content-type'), 'text/html');
    }

    /**
     * Verifica si el contenido necesita corrección de CSRF autocomplete.
     */
    private function needsCsrfFix(string $content): bool
    {
        return str_contains($content, 'name="_token"') && 
               str_contains($content, 'autocomplete="off"');
    }

    /**
     * Corrige el autocomplete="off" solo en tokens CSRF.
     */
    private function fixCsrfAutocomplete(string $content): ?string
    {
        // Patrón ultra específico: solo inputs hidden con name="_token" y autocomplete="off"
        // Captura todo antes del autocomplete y todo después para reconstruir sin él
        return preg_replace(
            '/(<input[^>]*type=["\']hidden["\'][^>]*name=["\']_token["\'][^>]*?)autocomplete=["\']off["\']([^>]*>)/i',
            '$1$2',
            $content
        );
    }
} 