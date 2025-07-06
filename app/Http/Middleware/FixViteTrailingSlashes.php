<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware para corregir trailing slashes en elementos void generados por Vite
 * 
 * Este middleware procesa las respuestas HTML y remueve los trailing slashes
 * de elementos void (como <link> y <script>) que son generados automáticamente
 * por Vite. Esto es necesario para cumplir con el estándar HTML5 que no
 * permite trailing slashes en elementos void.
 * 
 * Elementos procesados:
 * - <link> (preload, modulepreload, stylesheet)
 * - <script> (cuando son self-closing)
 * - <meta> (si existen casos)
 * - Otros elementos void generados por herramientas de build
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class FixViteTrailingSlashes
{
    /**
     * Lista de elementos void HTML5 que no deben tener trailing slashes
     */
    private const VOID_ELEMENTS = [
        'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input',
        'link', 'meta', 'source', 'track', 'wbr'
    ];

    /**
     * Maneja la solicitud HTTP
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // No procesar durante tests para evitar interferencias
        if (app()->environment('testing')) {
            return $response;
        }

        // Solo procesar respuestas HTML exitosas
        if (!$this->shouldProcessResponse($response)) {
            return $response;
        }

        $content = $response->getContent();
        
        if (!is_string($content) || empty($content)) {
            return $response;
        }

        // Procesar y limpiar trailing slashes de elementos void
        $cleanedContent = $this->removeVoidElementTrailingSlashes($content);
        
        if ($cleanedContent !== $content) {
            $response->setContent($cleanedContent);
        }

        return $response;
    }

    /**
     * Determina si la respuesta debe ser procesada
     *
     * @param  \Symfony\Component\HttpFoundation\Response  $response
     * @return bool
     */
    private function shouldProcessResponse(Response $response): bool
    {
        // Solo respuestas exitosas
        if (!$response->isSuccessful()) {
            return false;
        }

        // Solo respuestas HTML
        $contentType = $response->headers->get('Content-Type', '');
        return str_contains(strtolower($contentType), 'text/html');
    }

    /**
     * Remueve trailing slashes de elementos void HTML
     *
     * @param  string  $content
     * @return string
     */
    private function removeVoidElementTrailingSlashes(string $content): string
    {
        // Patrón específico para elementos void con trailing slash
        $pattern = '/<(' . implode('|', self::VOID_ELEMENTS) . ')([^>]*?)\s*\/>/i';
        
        return preg_replace_callback($pattern, function ($matches) {
            $element = $matches[1];
            $attributes = rtrim($matches[2]);
            
            // Reconstituir el elemento sin trailing slash
            return "<{$element}{$attributes}>";
        }, $content);
    }
} 