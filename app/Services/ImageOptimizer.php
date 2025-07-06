<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;

/**
 * Servicio ImageOptimizer - Optimización y procesamiento de imágenes
 * 
 * Este servicio maneja la optimización automática de imágenes subidas al CMS,
 * generando múltiples versiones en diferentes tamaños, aplicando compresión
 * inteligente y creando nombres de archivo SEO-friendly. Utiliza la librería
 * Intervention Image para el procesamiento avanzado de imágenes.
 * 
 * Funcionalidades principales:
 * - Optimización automática de imágenes con compresión inteligente
 * - Generación de múltiples tamaños (thumbnail, medium, large)
 * - Nombres de archivo SEO-friendly basados en títulos
 * - Preservación de relación de aspecto en redimensionado
 * - Generación automática de texto alternativo
 * - Organización por fecha en estructura de directorios
 * - Manejo de errores con logging detallado
 * - Configuración flexible de calidad y tamaños
 * 
 * Características técnicas:
 * - Utiliza Intervention Image para procesamiento avanzado
 * - Preserva relación de aspecto con constraint aspectRatio()
 * - Evita upscaling con constraint upsize()
 * - Organización automática por año/mes
 * - Nombres únicos con sufijos aleatorios
 * - Calidad JPEG configurable (80% por defecto)
 * - Manejo de excepciones con logging
 * 
 * Tamaños predeterminados:
 * - thumbnail: 200x200px (para previsualizaciones)
 * - medium: 600x600px (para contenido web)
 * - large: 1200x1200px (para visualización completa)
 * - original: Tamaño original optimizado
 * 
 * Casos de uso:
 * - Optimización de avatares de usuario
 * - Procesamiento de imágenes de posts del blog
 * - Generación de thumbnails para galerías
 * - Optimización automática en subida de archivos
 * - Creación de imágenes responsive para web
 * 
 * @package App\Services
 * @author Luis Cajigas
 * @version 1.0
 */
class ImageOptimizer
{
    /**
     * Tamaños predeterminados para la optimización de imágenes.
     * 
     * Define los diferentes tamaños que se generarán automáticamente
     * para cada imagen subida, optimizados para diferentes usos:
     * - thumbnail: Para previsualizaciones y listados
     * - medium: Para contenido web estándar
     * - large: Para visualización completa en alta resolución
     */
    protected $sizes = [
        'thumbnail' => [200, 200],      // Miniatura para previsualizaciones
        'medium' => [600, 600],         // Tamaño medio para contenido web
        'large' => [1200, 1200]         // Tamaño grande para visualización completa
    ];
    
    /**
     * Calidad de compresión JPEG (0-100).
     * 
     * Define el nivel de compresión aplicado a las imágenes JPEG.
     * 80% ofrece un buen balance entre calidad visual y tamaño de archivo.
     */
    protected $quality = 80;
    
    /**
     * Directorio base para almacenar imágenes optimizadas.
     * 
     * Ruta relativa desde public_path() donde se almacenarán todas
     * las imágenes procesadas, organizadas por fecha (año/mes).
     */
    protected $baseDirectory = 'storage/app/public/images';
    
    /**
     * Optimiza una imagen subida y genera versiones para diferentes tamaños.
     * 
     * Método principal que procesa una imagen subida, generando múltiples
     * versiones optimizadas en diferentes tamaños. Aplica compresión inteligente,
     * crea nombres SEO-friendly y organiza los archivos por fecha.
     * 
     * Proceso de optimización:
     * 1. Generar nombre de archivo SEO-friendly
     * 2. Crear estructura de directorios por fecha
     * 3. Procesar y guardar imagen original optimizada
     * 4. Generar versiones en diferentes tamaños
     * 5. Preservar relación de aspecto en redimensionado
     * 6. Aplicar compresión según calidad configurada
     * 
     * @param \Illuminate\Http\UploadedFile $image Archivo de imagen subido
     * @param string|null $title Título para usar en el nombre de archivo SEO-friendly
     * @param string|null $altText Texto alternativo para la imagen
     * @return array Información de las imágenes generadas con rutas y dimensiones
     */
    public function optimize($image, $title = null, $altText = null)
    {
        try {
            // Generar nombre de archivo SEO-friendly
            $filename = $this->generateSeoFilename($image, $title);
            $extension = $image->getClientOriginalExtension();
            $relativePath = date('Y/m');
            
            // Crear directorios si no existen
            $directory = public_path($this->baseDirectory . '/' . $relativePath);
            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            
            // Guardar imagen original
            $originalImage = Image::make($image);
            $originalPath = $this->baseDirectory . '/' . $relativePath . '/' . $filename . '.' . $extension;
            $originalImage->save(public_path($originalPath), $this->quality);
            
            // Generar versiones de diferentes tamaños
            $versions = [
                'original' => [
                    'path' => $originalPath,
                    'width' => $originalImage->width(),
                    'height' => $originalImage->height(),
                    'alt' => $altText ?? $this->generateAltText($title, $filename)
                ]
            ];
            
            foreach ($this->sizes as $sizeName => $dimensions) {
                $resizedImage = Image::make($image);
                $resizedImage->resize($dimensions[0], $dimensions[1], function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                
                $resizedPath = $this->baseDirectory . '/' . $relativePath . '/' . $filename . '-' . $sizeName . '.' . $extension;
                $resizedImage->save(public_path($resizedPath), $this->quality);
                
                $versions[$sizeName] = [
                    'path' => $resizedPath,
                    'width' => $resizedImage->width(),
                    'height' => $resizedImage->height(),
                    'alt' => $altText ?? $this->generateAltText($title, $filename)
                ];
            }
            
            return [
                'success' => true,
                'versions' => $versions
            ];
        } catch (\Exception $e) {
            Log::error('Error optimizando imagen: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Genera un nombre de archivo SEO-friendly basado en el título o el nombre original.
     * 
     * Crea nombres de archivo optimizados para SEO utilizando el título proporcionado
     * o el nombre original del archivo. Aplica slug para crear URLs amigables y
     * añade un sufijo aleatorio para evitar colisiones de nombres.
     * 
     * Proceso de generación:
     * 1. Usar título si está disponible, sino usar nombre original
     * 2. Aplicar Str::slug() para crear formato URL-friendly
     * 3. Añadir sufijo aleatorio de 6 caracteres para unicidad
     * 
     * @param \Illuminate\Http\UploadedFile $image Archivo de imagen subido
     * @param string|null $title Título opcional para usar como base del nombre
     * @return string Nombre de archivo SEO-friendly sin extensión
     */
    protected function generateSeoFilename($image, $title = null)
    {
        if ($title) {
            // Usar el título como base para el nombre de archivo
            $filename = Str::slug($title);
        } else {
            // Usar el nombre original sin extensión
            $filename = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME));
        }
        
        // Añadir un sufijo único para evitar colisiones
        return $filename . '-' . Str::random(6);
    }
    
    /**
     * Genera texto alternativo para la imagen si no se proporciona.
     * 
     * Crea texto alternativo descriptivo para la imagen basado en el título
     * proporcionado o el nombre del archivo. El texto alternativo es crucial
     * para accesibilidad y SEO de imágenes.
     * 
     * @param string|null $title Título de la imagen si está disponible
     * @param string $filename Nombre del archivo como fallback
     * @return string Texto alternativo descriptivo para la imagen
     */
    protected function generateAltText($title, $filename)
    {
        if ($title) {
            return $title;
        }
        
        // Convertir el nombre de archivo a un formato legible
        return str_replace(['-', '_'], ' ', $filename);
    }
    
    /**
     * Establece la calidad de compresión para las imágenes JPEG.
     * 
     * Permite configurar dinámicamente el nivel de compresión aplicado
     * a las imágenes JPEG. Valores más altos mantienen mejor calidad
     * pero generan archivos más grandes.
     * 
     * @param int $quality Calidad de compresión (0-100, recomendado 70-90)
     * @return $this Instancia actual para method chaining
     */
    public function setQuality($quality)
    {
        $this->quality = $quality;
        return $this;
    }
    
    /**
     * Establece los tamaños personalizados para la optimización.
     * 
     * Permite configurar dinámicamente los tamaños de imagen que se
     * generarán durante el proceso de optimización. Útil para diferentes
     * tipos de contenido que requieren dimensiones específicas.
     * 
     * @param array $sizes Array asociativo con nombre => [ancho, alto]
     * @return $this Instancia actual para method chaining
     */
    public function setSizes($sizes)
    {
        $this->sizes = $sizes;
        return $this;
    }
    
    /**
     * Establece el directorio base para almacenar imágenes.
     * 
     * Permite configurar dinámicamente la ubicación donde se almacenarán
     * las imágenes optimizadas. Útil para organizar diferentes tipos de
     * imágenes en directorios separados.
     * 
     * @param string $directory Ruta relativa desde public_path()
     * @return $this Instancia actual para method chaining
     */
    public function setBaseDirectory($directory)
    {
        $this->baseDirectory = $directory;
        return $this;
    }
}
