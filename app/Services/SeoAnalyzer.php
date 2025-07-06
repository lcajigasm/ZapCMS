<?php

namespace App\Services;

/**
 * Servicio SeoAnalyzer - Análisis y optimización SEO de contenido
 * 
 * Este servicio proporciona análisis completo de SEO para posts y páginas
 * del CMS, evaluando múltiples factores de optimización y generando
 * sugerencias específicas para mejorar el posicionamiento en buscadores.
 * Incluye análisis de contenido, estructura, palabras clave y elementos técnicos.
 * 
 * Funcionalidades principales:
 * - Análisis de longitud y calidad del contenido
 * - Evaluación de títulos y meta descriptions
 * - Análisis de densidad de palabras clave
 * - Verificación de estructura de encabezados (H1, H2, etc.)
 * - Análisis de enlaces internos y externos
 * - Verificación de atributos alt en imágenes
 * - Generación de vista previa SERP
 * - Sugerencias categorizadas por importancia
 * 
 * Características técnicas:
 * - Análisis basado en mejores prácticas SEO actuales
 * - Procesamiento de contenido HTML con strip_tags
 * - Cálculo de densidad de palabras clave
 * - Expresiones regulares para análisis de estructura
 * - Validación de longitudes según estándares de Google
 * - Categorización de sugerencias (success, warning, info)
 * 
 * Métricas analizadas:
 * - Longitud de contenido (mínimo 300-500 palabras)
 * - Longitud de título (50-60 caracteres óptimo)
 * - Longitud de meta description (120-160 caracteres)
 * - Densidad de palabras clave (0.5-3% recomendado)
 * - Presencia de encabezados estructurales
 * - Enlaces internos y externos
 * - Atributos alt en imágenes
 * 
 * Casos de uso:
 * - Análisis automático al crear/editar posts
 * - Auditoría SEO de contenido existente
 * - Sugerencias en tiempo real en editor
 * - Reportes de optimización SEO
 * - Vista previa de resultados en buscadores
 * 
 * @package App\Services
 * @author Luis Cajigas
 * @version 1.0
 */
class SeoAnalyzer
{
    /**
     * Analiza el contenido para SEO y devuelve sugerencias de mejora.
     * 
     * Realiza un análisis completo del contenido evaluando múltiples factores
     * de SEO y genera sugerencias específicas categorizadas por importancia.
     * Incluye análisis de longitud, estructura, palabras clave, enlaces e imágenes.
     * 
     * Análisis realizados:
     * - Longitud del contenido (mínimo 300-500 palabras)
     * - Longitud del título (50-60 caracteres óptimo)
     * - Longitud de meta description (120-160 caracteres)
     * - Presencia de palabras clave en título
     * - Densidad de palabras clave (0.5-3% recomendado)
     * - Estructura de encabezados (H1, H2)
     * - Enlaces internos y externos
     * - Atributos alt en imágenes
     * 
     * @param string $content Contenido HTML del post a analizar
     * @param string $title Título del post
     * @param string|null $metaDescription Meta description opcional
     * @param array|null $keywords Array de palabras clave para análisis
     * @return array Sugerencias de mejora categorizadas (success, warning, info)
     */
    public function analyzeContent($content, $title, $metaDescription = null, $keywords = [])
    {
        $suggestions = [];
        $plainContent = strip_tags($content);
        $wordCount = str_word_count($plainContent);
        $contentLength = strlen($plainContent);
        
        // Verificar longitud del contenido
        if ($wordCount < 300) {
            $suggestions[] = [
                'type' => 'warning',
                'message' => 'El contenido tiene menos de 300 palabras (tiene ' . $wordCount . '). Para SEO, recomendamos al menos 500 palabras.'
            ];
        } elseif ($wordCount < 500) {
            $suggestions[] = [
                'type' => 'info',
                'message' => 'El contenido tiene ' . $wordCount . ' palabras. Para un mejor SEO, considera expandirlo a más de 500 palabras.'
            ];
        } else {
            $suggestions[] = [
                'type' => 'success',
                'message' => 'Buena longitud de contenido (' . $wordCount . ' palabras).'
            ];
        }
        
        // Verificar longitud del título
        $titleLength = strlen($title);
        if ($titleLength < 30) {
            $suggestions[] = [
                'type' => 'warning',
                'message' => 'El título es demasiado corto (' . $titleLength . ' caracteres). Para SEO, recomendamos entre 50-60 caracteres.'
            ];
        } elseif ($titleLength > 70) {
            $suggestions[] = [
                'type' => 'warning',
                'message' => 'El título es demasiado largo (' . $titleLength . ' caracteres). Para SEO, recomendamos máximo 60 caracteres.'
            ];
        } else {
            $suggestions[] = [
                'type' => 'success',
                'message' => 'Buena longitud de título (' . $titleLength . ' caracteres).'
            ];
        }
        
        // Verificar meta description
        if ($metaDescription) {
            $metaLength = strlen($metaDescription);
            if ($metaLength < 120) {
                $suggestions[] = [
                    'type' => 'warning',
                    'message' => 'La meta description es demasiado corta (' . $metaLength . ' caracteres). Recomendamos entre 120-160 caracteres.'
                ];
            } elseif ($metaLength > 160) {
                $suggestions[] = [
                    'type' => 'warning',
                    'message' => 'La meta description es demasiado larga (' . $metaLength . ' caracteres). Recomendamos máximo 160 caracteres.'
                ];
            } else {
                $suggestions[] = [
                    'type' => 'success',
                    'message' => 'Buena longitud de meta description (' . $metaLength . ' caracteres).'
                ];
            }
        } else {
            $suggestions[] = [
                'type' => 'warning',
                'message' => 'No hay meta description definida. Recomendamos añadir una entre 120-160 caracteres.'
            ];
        }
        
        // Verificar palabras clave en el título
        if (!empty($keywords)) {
            $keywordInTitle = false;
            foreach ($keywords as $keyword) {
                if (stripos($title, $keyword) !== false) {
                    $keywordInTitle = true;
                    break;
                }
            }
            
            if (!$keywordInTitle) {
                $suggestions[] = [
                    'type' => 'warning',
                    'message' => 'Ninguna palabra clave aparece en el título. Considera incluir al menos una para mejorar el SEO.'
                ];
            } else {
                $suggestions[] = [
                    'type' => 'success',
                    'message' => 'Bien! Al menos una palabra clave está incluida en el título.'
                ];
            }
            
            // Verificar densidad de palabras clave
            foreach ($keywords as $keyword) {
                $keywordCount = substr_count(strtolower($plainContent), strtolower($keyword));
                $keywordDensity = ($contentLength > 0) ? ($keywordCount * strlen($keyword) / $contentLength) * 100 : 0;
                
                if ($keywordDensity < 0.5) {
                    $suggestions[] = [
                        'type' => 'info',
                        'message' => 'La palabra clave "' . $keyword . '" tiene una densidad baja (' . number_format($keywordDensity, 2) . '%). Intenta aumentarla, pero evita el keyword stuffing.'
                    ];
                } elseif ($keywordDensity > 3) {
                    $suggestions[] = [
                        'type' => 'warning',
                        'message' => 'La palabra clave "' . $keyword . '" tiene una densidad muy alta (' . number_format($keywordDensity, 2) . '%). Podría considerarse keyword stuffing.'
                    ];
                } else {
                    $suggestions[] = [
                        'type' => 'success',
                        'message' => 'La palabra clave "' . $keyword . '" tiene buena densidad (' . number_format($keywordDensity, 2) . '%).'
                    ];
                }
            }
        } else {
            $suggestions[] = [
                'type' => 'warning',
                'message' => 'No hay palabras clave definidas. Considera añadir etiquetas o palabras clave meta.'
            ];
        }
        
        // Verificar estructura de encabezados
        if (strpos($content, '<h1') === false) {
            $suggestions[] = [
                'type' => 'info',
                'message' => 'No se encontró ningún encabezado H1 en el contenido.'
            ];
        }
        
        $h2Count = substr_count($content, '<h2');
        if ($h2Count === 0 && $wordCount > 300) {
            $suggestions[] = [
                'type' => 'warning',
                'message' => 'No se encontraron encabezados H2. Para artículos largos, recomendamos utilizar H2 para estructurar el contenido.'
            ];
        }
        
        // Verificar enlaces internos y externos
        $internalLinkCount = preg_match_all('/<a[^>]+href="' . preg_quote(config('app.url'), '/') . '[^"]*"[^>]*>/', $content, $matches);
        $externalLinkCount = preg_match_all('/<a[^>]+href="(https?:\/\/|www\.)[^"]*"[^>]*>/', $content, $matches) - $internalLinkCount;
        
        if ($internalLinkCount === 0 && $wordCount > 300) {
            $suggestions[] = [
                'type' => 'info',
                'message' => 'No hay enlaces internos. Considera añadir links a otros contenidos relacionados de tu sitio.'
            ];
        }
        
        // Verificar imágenes y atributos alt
        $imageCount = preg_match_all('/<img[^>]+>/', $content, $imageMatches);
        $imagesWithAlt = preg_match_all('/<img[^>]+alt="[^"]*"[^>]*>/', $content, $altMatches);
        
        if ($imageCount > 0 && $imagesWithAlt < $imageCount) {
            $suggestions[] = [
                'type' => 'warning',
                'message' => 'Hay ' . ($imageCount - $imagesWithAlt) . ' imágenes sin atributo alt. Asegúrate de añadir texto alternativo a todas las imágenes.'
            ];
        }
        
        return $suggestions;
    }
    
    /**
     * Genera una vista previa de SERP (Search Engine Results Page).
     * 
     * Crea una representación de cómo aparecería el contenido en los
     * resultados de búsqueda de Google, aplicando los límites de caracteres
     * que utilizan los motores de búsqueda para mostrar títulos y descripciones.
     * 
     * Características de la vista previa:
     * - Título truncado a 70 caracteres máximo
     * - URL completa del contenido
     * - Meta description truncada a 160 caracteres máximo
     * - Formato similar al de Google Search Results
     * 
     * @param string $title Título del contenido
     * @param string $url URL completa del contenido
     * @param string $metaDescription Meta description del contenido
     * @return array Vista previa formateada para SERP
     */
    public function generateSerpPreview($title, $url, $metaDescription)
    {
        return [
            'title' => mb_strlen($title) > 70 ? mb_substr($title, 0, 67) . '...' : $title,
            'url' => $url,
            'description' => mb_strlen($metaDescription) > 160 ? mb_substr($metaDescription, 0, 157) . '...' : $metaDescription
        ];
    }
}
