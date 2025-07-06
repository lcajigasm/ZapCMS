<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Controlador TranslationController - Gestión de traducciones multiidioma
 * 
 * Este controlador maneja la gestión completa del sistema de traducciones
 * del CMS, permitiendo a los administradores editar archivos de idioma
 * directamente desde el panel de administración. Proporciona una interfaz
 * web para modificar traducciones sin necesidad de acceso al servidor.
 * 
 * Funcionalidades principales:
 * - Listado de todos los idiomas y archivos de traducción disponibles
 * - Edición en línea de archivos de traducción PHP
 * - Actualización segura de traducciones con validación
 * - Protección contra path traversal y accesos no autorizados
 * - Organización automática de archivos por categorías
 * - Interfaz amigable para gestión de contenido multiidioma
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Validación robusta de parámetros de entrada
 * - Protección contra ataques de path traversal
 * - Manejo seguro de archivos del sistema
 * - Generación automática de código PHP válido
 * - Mapeo de descripciones para mejor UX
 * 
 * Seguridad implementada:
 * - Validación de nombres de archivos y directorios
 * - Verificación de rutas con realpath()
 * - Protección contra acceso fuera del directorio lang/
 * - Validación de estructura de arrays de traducción
 * - Manejo de errores con mensajes localizados
 * 
 * Archivos de traducción soportados:
 * - auth: Mensajes de autenticación
 * - pagination: Textos de paginación
 * - passwords: Mensajes de contraseñas
 * - validation: Mensajes de validación
 * - messages: Mensajes generales
 * - navbar: Textos de navegación
 * - buttons: Textos de botones
 * 
 * Casos de uso:
 * - Localización de la aplicación a nuevos idiomas
 * - Corrección de traducciones existentes
 * - Personalización de mensajes del sistema
 * - Gestión de contenido multiidioma
 * - Mantenimiento de archivos de idioma
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class TranslationController extends Controller
{
    /**
     * Mapeo de nombres de archivo a descripciones amigables.
     * 
     * Define descripciones legibles para cada archivo de traducción,
     * mejorando la experiencia de usuario en el panel de administración.
     * Se puede extender fácilmente para nuevos archivos de traducción.
     *
     * @var array<string, string> Mapeo archivo => descripción
     */
    protected array $fileDescriptions = [
        'auth' => 'Autenticación',
        'pagination' => 'Paginación',
        'passwords' => 'Contraseñas / Reseteo',
        'validation' => 'Mensajes de Validación',
        'messages' => 'Mensajes Generales',
        'navbar' => 'Barra de Navegación',
        'buttons' => 'Textos de Botones',
        // Añade más si creas otros archivos
    ];

    /**
     * Lista todos los idiomas y sus archivos de traducción disponibles.
     * 
     * Escanea el directorio lang/ para encontrar todos los idiomas configurados
     * y sus archivos de traducción correspondientes. Organiza la información
     * de forma estructurada para mostrar en la vista de índice.
     * 
     * Proceso de listado:
     * 1. Escanear directorios en lang/ para encontrar idiomas
     * 2. Para cada idioma, listar archivos PHP de traducción
     * 3. Aplicar descripciones amigables a cada archivo
     * 4. Ordenar idiomas y archivos alfabéticamente
     * 5. Retornar vista con datos organizados
     * 
     * @return \Illuminate\View\View Vista con listado de idiomas y archivos
     */
    public function index()
    {
        $languages = [];
        $langPath = base_path('lang');

        if (File::isDirectory($langPath)) {
            $directories = File::directories($langPath);
            foreach ($directories as $dir) {
                $langCode = basename($dir);
                $filesData = []; // Array para guardar datos de archivo (nombre, descripción)
                $phpFiles = File::files($dir);
                foreach ($phpFiles as $file) {
                    if ($file->getExtension() === 'php') {
                        $fileName = Str::before($file->getFilename(), '.php');
                        $filesData[] = [
                            'name' => $fileName,
                            'description' => $this->fileDescriptions[$fileName] ?? ucfirst($fileName) // Usa descripción o nombre capitalizado
                        ];
                    }
                }
                // Ordenar archivos alfabéticamente por nombre
                usort($filesData, fn($a, $b) => strcmp($a['name'], $b['name']));

                if (!empty($filesData)) {
                    $languages[$langCode] = $filesData; // Guardar array de datos
                }
            }
            // Ordenar idiomas alfabéticamente
            ksort($languages);
        }

        return view('admin.translations.index', compact('languages'));
    }

    /**
     * Muestra el formulario de edición para un archivo de idioma específico.
     * 
     * Carga un archivo de traducción específico y presenta su contenido
     * en un formulario editable. Aplica validaciones de seguridad para
     * prevenir accesos no autorizados y carga las traducciones existentes
     * de forma segura.
     * 
     * Proceso de edición:
     * 1. Validar parámetros de idioma y archivo
     * 2. Construir ruta segura al archivo
     * 3. Cargar contenido del archivo de traducción
     * 4. Validar estructura del array de traducciones
     * 5. Preparar datos para la vista de edición
     * 
     * @param string $lang Código del idioma (ej: 'es', 'en')
     * @param string $file Nombre del archivo sin extensión (ej: 'auth', 'validation')
     * @return \Illuminate\View\View Vista de edición con traducciones cargadas
     */
    public function edit(string $lang, string $file)
    {
        $this->validateLanguageParams($lang, $file);

        $langPath = base_path('lang');
        $filePath = $this->getSecureFilePath($langPath, $lang, $file);

        // Cargar las traducciones existentes de manera segura
        $translations = include $filePath;

        if (!is_array($translations)) {
            abort(500, __("El archivo de traducción no contiene un array válido."));
        }

        // Aplanar arrays anidados para permitir edición de claves JSON
        $flattenedTranslations = $this->flattenArray($translations);

        // Obtener descripción para mostrarla opcionalmente en la vista de edición
        $description = $this->fileDescriptions[$file] ?? ucfirst($file);

        return view('admin.translations.edit', compact('lang', 'file', 'flattenedTranslations', 'description'));
    }

    /**
     * Actualiza un archivo de traducción con nuevos valores.
     * 
     * Procesa la actualización de un archivo de traducción, validando
     * los datos de entrada y generando código PHP válido. Sobrescribe
     * el archivo existente con las nuevas traducciones manteniendo
     * el formato correcto de array PHP.
     * 
     * Proceso de actualización:
     * 1. Validar parámetros de idioma y archivo
     * 2. Validar estructura de datos de traducciones
     * 3. Reconstruir array anidado desde claves aplanadas
     * 4. Generar código PHP válido con var_export()
     * 5. Escribir archivo con formato correcto
     * 6. Manejar errores y mostrar confirmación
     * 
     * @param Request $request Solicitud con datos de traducciones
     * @param string $lang Código del idioma a actualizar
     * @param string $file Nombre del archivo a actualizar
     * @return \Illuminate\Http\RedirectResponse Redirección con mensaje de resultado
     */
    public function update(Request $request, string $lang, string $file)
    {
        $this->validateLanguageParams($lang, $file);

        $langPath = base_path('lang');
        $filePath = $this->getSecureFilePath($langPath, $lang, $file);

        $validatedData = $request->validate([
            'translations' => 'required|array', // Esperamos un array de traducciones aplanadas
        ]);

        $flattenedTranslations = $validatedData['translations'];

        // Reconstruir array anidado desde las claves aplanadas
        $translations = $this->unflattenArray($flattenedTranslations);

        // Formatear el array como código PHP
        // Usamos var_export para obtener una representación PHP del array
        // Añadimos '<?php\n\nreturn ' al principio y ';' al final.
        $content = "<?php\n\nreturn " . var_export($translations, true) . ";\n";

        // Sobrescribir el archivo
        try {
            File::put($filePath, $content);
        } catch (\Exception $e) {
            return back()->with('error', __('Error al guardar el archivo de idioma: :error', ['error' => $e->getMessage()]));
        }

        return redirect()->route('admin.translations.edit', [$lang, $file])
                         ->with('success', __('Archivo de idioma actualizado correctamente.'));
    }

    /**
     * Valida los parámetros de idioma y archivo para prevenir path traversal.
     * 
     * Aplica validaciones estrictas a los parámetros de entrada para prevenir
     * ataques de path traversal y accesos no autorizados. Utiliza expresiones
     * regulares para permitir solo caracteres seguros en nombres de archivos.
     * 
     * Validaciones aplicadas:
     * - Solo caracteres alfanuméricos, guiones y guiones bajos
     * - Sin caracteres especiales que permitan path traversal
     * - Longitud y formato apropiados para nombres de archivo
     *
     * @param string $lang Código del idioma a validar
     * @param string $file Nombre del archivo a validar
     * @throws \Illuminate\Http\Exceptions\HttpResponseException Si la validación falla
     */
    protected function validateLanguageParams(string $lang, string $file): void
    {
        $validator = Validator::make(
            ['lang' => $lang, 'file' => $file],
            [
                'lang' => 'required|regex:/^[a-z0-9_-]+$/i',
                'file' => 'required|regex:/^[a-z0-9_-]+$/i',
            ],
            [
                'lang.regex' => __('El código de idioma contiene caracteres no permitidos.'),
                'file.regex' => __('El nombre del archivo contiene caracteres no permitidos.'),
            ]
        );

        if ($validator->fails()) {
            abort(400, $validator->errors()->first());
        }
    }

    /**
     * Obtiene una ruta de archivo segura y validada.
     * 
     * Construye y valida la ruta completa al archivo de traducción,
     * aplicando múltiples capas de seguridad para prevenir accesos
     * no autorizados fuera del directorio de idiomas. Utiliza realpath()
     * para resolver rutas y verificar que permanecen dentro del directorio base.
     * 
     * Verificaciones de seguridad:
     * 1. Verificar que el directorio de idioma existe
     * 2. Confirmar que está dentro del directorio lang/
     * 3. Verificar que el archivo existe
     * 4. Confirmar que la ruta final es segura
     * 5. Prevenir acceso fuera del directorio base
     *
     * @param string $basePath Ruta base del directorio lang/
     * @param string $lang Código del idioma validado
     * @param string $file Nombre del archivo validado
     * @return string Ruta completa y segura al archivo de traducción
     * @throws \Illuminate\Http\Exceptions\HttpResponseException Si la ruta no es segura
     */
    protected function getSecureFilePath(string $basePath, string $lang, string $file): string
    {
        // Construir y validar la ruta al archivo
        $langDirPath = realpath($basePath . DIRECTORY_SEPARATOR . $lang);
        
        // Verificar que el directorio de idioma existe y está dentro de la ruta base
        if (!$langDirPath || !Str::startsWith($langDirPath, realpath($basePath))) {
            abort(404, __("Directorio de idioma no encontrado o no válido."));
        }

        // Construir ruta al archivo
        $filePath = $langDirPath . DIRECTORY_SEPARATOR . $file . '.php';

        // Verificar que el archivo existe y está dentro del directorio de idioma
        if (!file_exists($filePath)) {
            abort(404, __("Archivo de idioma no encontrado."));
        }

        // Verificar que la ruta final sigue estando dentro del directorio base
        $realFilePath = realpath($filePath);
        if (!$realFilePath || !Str::startsWith($realFilePath, realpath($basePath))) {
            abort(403, __("Acceso denegado. Ruta de archivo no válida."));
        }

        return $filePath;
    }

    /**
     * Aplana un array multidimensional usando notación de puntos.
     * 
     * Convierte arrays anidados en un array plano donde las claves
     * representan la ruta completa usando notación de puntos.
     * Ejemplo: ['user' => ['name' => 'Juan']] -> ['user.name' => 'Juan']
     * 
     * @param array $array Array multidimensional a aplanar
     * @param string $prefix Prefijo para las claves (uso interno en recursión)
     * @return array Array aplanado con notación de puntos
     */
    protected function flattenArray(array $array, string $prefix = ''): array
    {
        $result = [];
        
        foreach ($array as $key => $value) {
            $newKey = $prefix === '' ? $key : $prefix . '.' . $key;
            
            if (is_array($value)) {
                $result = array_merge($result, $this->flattenArray($value, $newKey));
            } else {
                $result[$newKey] = $value;
            }
        }
        
        return $result;
    }

    /**
     * Reconstruye un array multidimensional desde un array aplanado.
     * 
     * Convierte un array plano con notación de puntos de vuelta
     * a un array multidimensional anidado.
     * Ejemplo: ['user.name' => 'Juan'] -> ['user' => ['name' => 'Juan']]
     * 
     * @param array $flattenedArray Array aplanado con notación de puntos
     * @return array Array multidimensional reconstruido
     */
    protected function unflattenArray(array $flattenedArray): array
    {
        $result = [];
        
        foreach ($flattenedArray as $key => $value) {
            $keys = explode('.', $key);
            $current = &$result;
            
            foreach ($keys as $k) {
                if (!isset($current[$k])) {
                    $current[$k] = [];
                }
                $current = &$current[$k];
            }
            
            $current = $value;
        }
        
        return $result;
    }
}
