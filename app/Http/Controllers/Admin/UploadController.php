<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Controlador UploadController - Gestión de subida de archivos para el editor TinyMCE
 * 
 * Este controlador maneja la subida de imágenes desde el editor TinyMCE utilizado
 * en el panel de administración para la creación y edición de contenido. Proporciona
 * funcionalidades seguras de subida con validación, procesamiento y almacenamiento
 * optimizado de imágenes.
 * 
 * Funcionalidades principales:
 * - Subida segura de imágenes desde TinyMCE con validación robusta
 * - Generación de nombres de archivo únicos para evitar conflictos
 * - Almacenamiento organizado en directorio público accesible
 * - Validación de tipos de archivo y tamaño máximo
 * - Respuestas JSON compatibles con el formato requerido por TinyMCE
 * - Sanitización de nombres de archivo para URLs seguras
 * - Manejo de errores con respuestas HTTP apropiadas
 * 
 * Características de seguridad:
 * - Validación estricta de tipos de archivo (solo imágenes)
 * - Límite de tamaño de archivo (2MB máximo)
 * - Sanitización de nombres de archivo con Str::slug()
 * - Generación de nombres únicos con timestamp
 * - Almacenamiento en directorio controlado
 * 
 * Integración con TinyMCE:
 * - Respuesta JSON en formato esperado por TinyMCE
 * - Campo 'location' con URL pública de la imagen
 * - Manejo de errores compatible con el editor
 * - URLs públicas accesibles desde el frontend
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class UploadController extends Controller
{
    /**
     * Maneja la subida de imágenes desde el editor TinyMCE con validación y procesamiento seguro.
     * 
     * Procesa la subida de imágenes desde el editor TinyMCE aplicando validaciones
     * de seguridad, generando nombres de archivo únicos y almacenando las imágenes
     * en un directorio público accesible. Devuelve la URL pública en el formato
     * requerido por TinyMCE para su inserción automática en el contenido.
     *
     * @param Request $request Solicitud HTTP con el archivo de imagen a subir
     * @return \Illuminate\Http\JsonResponse Respuesta JSON con URL de la imagen o error
     */
    public function uploadImage(Request $request)
    {
        // Validación estricta del archivo subido
        $request->validate([
            'file' => 'required|image|max:2048', // Requerido, debe ser imagen, máximo 2MB
        ]);

        // Verificar que el archivo fue subido correctamente
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // Generar nombre de archivo único y seguro basado en tiempo y nombre original
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // Extraer nombre sin extensión
            $safeName = Str::slug($originalName);                                        // Sanitizar nombre para URL segura
            $fileName = $safeName . '_' . time() . '.' . $file->getClientOriginalExtension(); // Nombre único con timestamp
            
            // Guardar archivo en storage/app/public/images para acceso público
            $path = $file->storeAs('images', $fileName, 'public');
            
            // Generar URL pública accesible desde el frontend
            $url = Storage::url($path);
            
            // Retornar respuesta en formato requerido por TinyMCE
            return response()->json([
                'location' => $url, // Campo 'location' requerido por TinyMCE para inserción automática
            ]);
        }
        
        // Retornar error si no se pudo procesar el archivo
        return response()->json([
            'error' => 'No se pudo procesar la imagen.'
        ], 400);
    }
} 