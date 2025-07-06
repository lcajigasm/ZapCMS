<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Facades\Image;

/**
 * Controlador ProfileAvatarController - Gestión avanzada de avatares de usuario
 * 
 * Este controlador maneja todas las operaciones relacionadas con la subida,
 * procesamiento y eliminación de avatares de usuario. Implementa múltiples
 * capas de seguridad, validaciones robustas y optimización de imágenes
 * para garantizar un sistema seguro y eficiente.
 * 
 * Funcionalidades principales:
 * - Subida segura de imágenes con validaciones múltiples
 * - Detección de archivos maliciosos y contenido sospechoso
 * - Procesamiento automático de imágenes (redimensionado y optimización)
 * - Eliminación segura de avatares anteriores
 * - Generación de nombres de archivo únicos y seguros
 * - Logging completo de operaciones para auditoría
 * - Soporte para múltiples formatos de imagen (JPEG, PNG, GIF, WebP)
 * - Validación de dimensiones y tamaño de archivo
 * - Verificación de integridad mediante múltiples métodos
 * 
 * Seguridad implementada:
 * - Validación de tipo MIME real mediante finfo
 * - Verificación de extensiones permitidas
 * - Análisis de contenido para detectar código malicioso
 * - Validación de dimensiones y tamaño de archivo
 * - Verificación de integridad de imagen mediante exif_imagetype
 * - Detección de archivos ejecutables disfrazados
 * - Límites estrictos de tamaño y dimensiones
 * 
 * Optimización:
 * - Redimensionado automático a 200x200 píxeles
 * - Compresión JPEG con calidad optimizada (85%)
 * - Almacenamiento eficiente en disco público
 * - Eliminación automática de avatares anteriores
 * 
 * @package App\Http\Controllers
 * @author Luis Cajigas
 * @version 1.0
 */
class ProfileAvatarController extends Controller
{
    /**
     * Almacena o actualiza el avatar del usuario con validaciones de seguridad avanzadas.
     * 
     * Procesa la subida de un nuevo avatar aplicando múltiples capas de validación
     * de seguridad, optimización de imagen y almacenamiento seguro. Elimina
     * automáticamente el avatar anterior y registra todas las operaciones.
     *
     * @param Request $request Solicitud HTTP con el archivo de avatar
     * @return RedirectResponse Redirección con estado de la operación
     */
    public function store(Request $request): RedirectResponse
    {
        // Validación estricta del archivo con múltiples criterios
        $request->validate([
            'avatar' => [
                'required',
                'image',
                'max:2048', // Máximo 2MB
                'mimes:jpeg,jpg,png,gif,webp',
                'dimensions:min_width=50,min_height=50,max_width=2000,max_height=2000'
            ],
        ]);

        try {
            $user = $request->user();
            $file = $request->file('avatar');
            
            // Verificaciones de seguridad adicionales más allá de la validación básica
            $this->validateImageSecurity($file);
            
            // Eliminar avatar anterior si existe para evitar acumulación de archivos
            $this->deleteOldAvatar($user);
            
            // Generar nombre de archivo seguro y único para evitar conflictos
            $fileName = $this->generateSecureFileName($file);
            
            // Procesar y guardar la imagen con optimización automática
            $path = $this->processAndStoreImage($file, $fileName);
            
            // Actualizar registro de usuario con nueva ruta de avatar
            $user->update(['avatar' => $path]);
            
            // Registrar operación exitosa para auditoría
            Log::info('Avatar actualizado', ['user_id' => $user->id, 'avatar_path' => $path]);
            
            return redirect()->route('admin.profile.edit')
                ->with('status', 'avatar-updated')
                ->with('message', __('admin.profile.avatar.updated_success'));
                
        } catch (ValidationException $e) {
            // Re-lanzar excepciones de validación sin modificar
            throw $e;
        } catch (\Exception $e) {
            // Registrar errores inesperados para debugging
            Log::error('Error al subir avatar', [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.profile.edit')
                ->withErrors(['avatar' => __('admin.profile.avatar.upload_error')]);
        }
    }
    
    /**
     * Elimina el avatar del usuario y limpia los archivos asociados.
     * 
     * Procesa la eliminación completa del avatar del usuario, incluyendo
     * la eliminación del archivo físico del almacenamiento y la limpieza
     * del campo avatar en la base de datos.
     *
     * @param Request $request Solicitud HTTP del usuario autenticado
     * @return RedirectResponse Redirección con estado de la operación
     */
    public function destroy(Request $request): RedirectResponse
    {
        try {
            $user = $request->user();
            
            // Eliminar archivo de avatar del almacenamiento si existe
            $this->deleteOldAvatar($user);
            
            // Limpiar campo avatar en base de datos
            $user->update(['avatar' => null]);
            
            // Registrar operación exitosa para auditoría
            Log::info('Avatar eliminado', ['user_id' => $user->id]);
            
            return redirect()->route('admin.profile.edit')
                ->with('status', 'avatar-deleted')
                ->with('message', __('admin.profile.avatar.deleted_success'));
                
        } catch (\Exception $e) {
            // Registrar errores para debugging
            Log::error('Error al eliminar avatar', [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.profile.edit')
                ->withErrors(['avatar' => __('admin.profile.avatar.delete_error')]);
        }
    }
    
    /**
     * Valida la seguridad de la imagen mediante múltiples métodos de verificación.
     * 
     * Implementa un sistema robusto de validación de seguridad que incluye
     * verificación de tipo MIME real, análisis de contenido, validación de
     * dimensiones y detección de archivos maliciosos disfrazados.
     *
     * @param \Illuminate\Http\UploadedFile $file Archivo de imagen a validar
     * @return void
     * @throws ValidationException Si la imagen no pasa las validaciones de seguridad
     */
    private function validateImageSecurity($file): void
    {
        // Verificar tipo MIME real del archivo usando finfo (más confiable que extensión)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file->getPathname());
        finfo_close($finfo);
        
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($mimeType, $allowedMimes)) {
            throw ValidationException::withMessages([
                'avatar' => __('admin.profile.avatar.invalid_type')
            ]);
        }
        
        // Verificar que no sea un archivo ejecutable disfrazado
        $extension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($extension, $allowedExtensions)) {
            throw ValidationException::withMessages([
                'avatar' => __('admin.profile.avatar.invalid_extension')
            ]);
        }
        
        // Verificar que la imagen sea válida usando exif_imagetype para doble verificación
        try {
            $imageType = @exif_imagetype($file->getPathname());
            if ($imageType === false) {
                throw new \Exception('Invalid image type');
            }
            
            // Mapear tipos IMAGETYPE_* a MIME types para consistencia
            $validImageTypes = [
                IMAGETYPE_JPEG => 'image/jpeg',
                IMAGETYPE_PNG => 'image/png',
                IMAGETYPE_GIF => 'image/gif',
                IMAGETYPE_WEBP => 'image/webp'
            ];
            
            if (!array_key_exists($imageType, $validImageTypes)) {
                throw new \Exception('Unsupported image type');
            }
            
            // Verificar consistencia entre exif y finfo para detectar manipulación
            if ($validImageTypes[$imageType] !== $mimeType) {
                throw new \Exception('MIME type mismatch');
            }
            
        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'avatar' => __('admin.profile.avatar.corrupted_image')
            ]);
        }
        
        // Verificar dimensiones de la imagen para cumplir requisitos
        try {
            $imageInfo = getimagesize($file->getPathname());
            if (!$imageInfo) {
                throw new \Exception('Cannot get image info');
            }
            
            $width = $imageInfo[0];
            $height = $imageInfo[1];
            
            // Límites de dimensiones para optimización y usabilidad
            $maxWidth = 2000;
            $maxHeight = 2000;
            $minWidth = 50;
            $minHeight = 50;
            
            if ($width > $maxWidth || $height > $maxHeight) {
                throw ValidationException::withMessages([
                    'avatar' => __('admin.profile.avatar.dimensions_too_large', [
                        'max_width' => $maxWidth,
                        'max_height' => $maxHeight
                    ])
                ]);
            }
            
            if ($width < $minWidth || $height < $minHeight) {
                throw ValidationException::withMessages([
                    'avatar' => __('admin.profile.avatar.dimensions_too_small', [
                        'min_width' => $minWidth,
                        'min_height' => $minHeight
                    ])
                ]);
            }
            
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'avatar' => __('admin.profile.avatar.invalid_dimensions')
            ]);
        }
        
        // Verificar tamaño del archivo (más estricto que la validación inicial)
        $maxSizeKB = 1024; // 1MB máximo para optimización
        $fileSizeKB = $file->getSize() / 1024;
        
        if ($fileSizeKB > $maxSizeKB) {
            throw ValidationException::withMessages([
                'avatar' => __('admin.profile.avatar.file_too_large', [
                    'max_size' => $maxSizeKB . 'KB'
                ])
            ]);
        }
        
        // Verificar contenido del archivo buscando patrones sospechosos de código malicioso
        $content = file_get_contents($file->getPathname(), false, null, 0, 1024);
        $suspiciousPatterns = [
            '<?php',        // Código PHP
            '<script',      // JavaScript
            '<iframe',      // Iframes maliciosos
            'eval(',        // Evaluación de código
            'base64_decode', // Decodificación de payloads
            'system(',      // Comandos del sistema
            'exec(',        // Ejecución de comandos
            'shell_exec('   // Ejecución de shell
        ];
        
        foreach ($suspiciousPatterns as $pattern) {
            if (stripos($content, $pattern) !== false) {
                throw ValidationException::withMessages([
                    'avatar' => __('admin.profile.avatar.suspicious_content')
                ]);
            }
        }
    }
    
    /**
     * Genera un nombre de archivo seguro y único para evitar conflictos.
     * 
     * Crea un nombre de archivo único basado en timestamp y cadena aleatoria
     * para prevenir conflictos de nombres y ataques de path traversal.
     *
     * @param \Illuminate\Http\UploadedFile $file Archivo para generar nombre
     * @return string Nombre de archivo seguro y único
     */
    private function generateSecureFileName($file): string
    {
        // Generar nombre único basado en tiempo y hash para evitar conflictos
        $extension = strtolower($file->getClientOriginalExtension());
        $timestamp = time();
        $randomString = Str::random(10);
        
        return "avatar_{$timestamp}_{$randomString}.{$extension}";
    }
    
    /**
     * Procesa y almacena la imagen de avatar con optimización automática.
     * 
     * Redimensiona y optimiza la imagen usando Intervention Image si está
     * disponible, o almacena la imagen original como fallback. Aplica
     * compresión y redimensionado para optimizar el rendimiento.
     *
     * @param \Illuminate\Http\UploadedFile $file Archivo de imagen a procesar
     * @param string $fileName Nombre de archivo generado
     * @return string Ruta del archivo almacenado
     */
    private function processAndStoreImage($file, string $fileName): string
    {
        $avatarPath = 'avatars/' . $fileName;
        
        // Si Intervention Image está disponible, redimensionar y optimizar imagen
        if (class_exists('Intervention\Image\Facades\Image')) {
            $image = Image::make($file->getPathname())
                ->fit(200, 200) // Redimensionar a 200x200 píxeles para consistencia
                ->encode('jpg', 85); // Convertir a JPG con calidad 85% para optimización
            
            Storage::disk('public')->put($avatarPath, $image->__toString());
        } else {
            // Fallback: guardar imagen sin procesamiento si Intervention no está disponible
            Storage::disk('public')->putFileAs('avatars', $file, $fileName);
        }
        
        return $avatarPath;
    }
    
    /**
     * Elimina el avatar anterior del usuario del almacenamiento.
     * 
     * Verifica la existencia del archivo de avatar anterior y lo elimina
     * del almacenamiento para evitar acumulación de archivos no utilizados.
     *
     * @param \App\Models\User $user Usuario cuyo avatar se va a eliminar
     * @return void
     */
    private function deleteOldAvatar($user): void
    {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
    }
}
