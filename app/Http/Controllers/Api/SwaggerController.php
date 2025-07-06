<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

/**
 * Controlador SwaggerController - Definiciones centrales de documentación OpenAPI
 * 
 * Este controlador actúa como punto central para las definiciones globales
 * de la documentación OpenAPI/Swagger de la API de ZapCMS. Contiene las
 * anotaciones principales que definen la información general de la API,
 * servidores, esquemas de seguridad y ejemplos de endpoints.
 * 
 * Funcionalidades principales:
 * - Definición de información general de la API (título, versión, descripción)
 * - Configuración de servidores y URLs base para diferentes entornos
 * - Esquemas de seguridad para autenticación Bearer JWT
 * - Ejemplos de endpoints y respuestas para documentación
 * - Metadatos de contacto y soporte técnico
 * - Configuración centralizada para generación de documentación
 * 
 * Características técnicas:
 * - Utiliza anotaciones OpenAPI 3.0 estándar
 * - Definiciones reutilizables para toda la API
 * - Configuración de autenticación JWT Bearer
 * - Ejemplos de respuestas HTTP estándar
 * - Metadatos de versionado y contacto
 * - Configuración de servidores multi-entorno
 * 
 * Propósito:
 * Este controlador no contiene lógica de negocio real, sino que sirve
 * como contenedor para las anotaciones OpenAPI que definen la estructura
 * general de la documentación de la API. Las anotaciones son procesadas
 * por herramientas de generación de documentación como Swagger.
 * 
 * @package App\Http\Controllers\Api
 * @author Luis Cajigas
 * @version 1.0
 * 
 * @OA\Info(
 *     version="1.0.0",
 *     title="ZapCMS API Documentation",
 *     description="API REST completa para el sistema de gestión de contenidos ZapCMS. Proporciona endpoints para gestionar posts, comentarios, categorías, usuarios y configuraciones del blog con autenticación y autorización robustas.",
 *     @OA\Contact(
 *         name="Luis Cajigas - Desarrollador ZapCMS",
 *         email="support@zapcms.com",
 *         url="https://github.com/luiscajigas/zapcms"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="/api/v1",
 *     description="Servidor API v1 - Producción"
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/api/v1",
 *     description="Servidor API v1 - Desarrollo Local"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     description="Introduce tu token de autenticación (sin 'Bearer')"
 * )
 * 
 * @OA\Security(security={{"bearerAuth": {}}})
 * 
 * @OA\Tag(
 *     name="Posts",
 *     description="Endpoints para gestión de posts del blog - creación, edición, listado y eliminación"
 * )
 * 
 * @OA\Tag(
 *     name="Comments", 
 *     description="Endpoints para gestión de comentarios en posts - creación, moderación y listado"
 * )
 * 
 * @OA\Tag(
 *     name="Categorías",
 *     description="Endpoints para gestión de categorías - organización y clasificación de posts"
 * )
 * 
 * @OA\Tag(
 *     name="Usuarios",
 *     description="Endpoints para gestión de usuarios - autenticación, perfiles y autorización"
 * )
 */
class SwaggerController extends Controller
{

}
