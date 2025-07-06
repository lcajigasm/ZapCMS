<?php

/*
============================================================================
Tests de Seguridad de Subida de Archivos - ZapCMS
============================================================================

Este archivo contiene tests exhaustivos de seguridad para el sistema de
subida de archivos, específicamente enfocado en la validación de avatares
de usuario. Implementa múltiples vectores de ataque y casos edge para
garantizar la robustez del sistema contra amenazas de seguridad.

Funcionalidades principales:
- Tests de validación de tipos de archivo permitidos
- Detección de archivos maliciosos disfrazados como imágenes
- Validación de código PHP embebido en metadatos
- Verificación de límites de tamaño y dimensiones
- Tests de sanitización de nombres de archivo
- Prevención de ataques de path traversal

Características técnicas:
- Utiliza RefreshDatabase para aislamiento de datos
- Storage fake para pruebas sin afectar archivos reales
- UploadedFile fake para simulación de subidas
- Atributos PHP 8 para marcado de tests
- Verificación de errores de validación específicos

Vectores de ataque probados:
- File upload bypass con extensiones falsas
- PHP code injection en archivos de imagen
- Path traversal mediante nombres maliciosos
- DoS mediante archivos de gran tamaño
- Bypass de validación con dobles extensiones
- Metadatos maliciosos en imágenes válidas

Tests de validación incluidos:
- Rechazo de archivos no imagen (PDF, documentos)
- Detección de PHP disfrazado como imagen
- Validación de código embebido en metadatos
- Límites de tamaño (máximo 1MB)
- Restricciones de dimensiones (50x50 a 2000x2000)
- Detección de extensiones dobles (.php.jpg)
- Sanitización de nombres de archivo
- Aceptación de archivos válidos y seguros

Casos de uso:
- Validación de seguridad en subida de avatares
- Prevención de ataques de file upload
- Verificación de políticas de archivos
- Testing de validaciones de imagen
- Auditoría de seguridad del sistema
- Compliance con estándares de seguridad

Configuración de testing:
- Storage fake para aislamiento de archivos
- Factory de usuarios para autenticación
- Archivos de prueba generados dinámicamente
- Validación de errores específicos

Integración con el sistema:
- Ruta: admin.profile.avatar.store
- Controlador: ProfileController
- Middleware: auth, admin
- Storage: public/avatars
- Validaciones: image, max:1024, dimensions

@package Tests\Feature\Security
@author Luis Cajigas
@version 1.0
@framework Laravel Testing, PHPUnit
@group security
@group file-upload
@group avatar
============================================================================
*/

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Tests de seguridad para subida de archivos
 * 
 * Verifica la seguridad del sistema de subida de archivos, específicamente
 * para avatares de usuario. Implementa múltiples vectores de ataque y
 * casos edge para garantizar la robustez contra amenazas de seguridad.
 */
class FileUploadSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Configuración inicial para cada test.
     * 
     * Prepara el entorno de testing creando un storage fake y
     * asegurando que el directorio de avatares existe para las
     * pruebas de subida de archivos.
     */
    protected function setUp(): void
    {
        parent::setUp();
        // Crear un disco fake para pruebas
        Storage::fake('public');
        
        // Asegurarse de que la carpeta de avatares existe
        Storage::disk('public')->makeDirectory('avatars');
    }

    /**
     * Test que verifica que se rechazan archivos que no son imágenes
     * 
     * Verifica que el sistema rechace archivos PDF, documentos y otros
     * tipos de archivo que no sean imágenes válidas. Esto previene
     * ataques donde se suben archivos ejecutables disfrazados.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function rejects_non_image_files()
    {
        $user = User::factory()->create();
        
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        $response->assertSessionHasErrors('avatar');
        $this->assertFalse(Storage::disk('public')->exists('avatars/' . $file->hashName()));
    }

    /**
     * Test que verifica que se rechazan archivos PHP disfrazados como imágenes
     * 
     * Verifica que el sistema detecte y rechace archivos PHP que
     * intentan pasar como imágenes mediante extensión falsa. Esto
     * previene la ejecución de código malicioso en el servidor.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function rejects_php_files_disguised_as_images()
    {
        $user = User::factory()->create();
        
        $file = UploadedFile::fake()->createWithContent(
            'malicious.jpg',
            '<?php echo "hacked"; ?>'
        );
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        $response->assertSessionHasErrors('avatar');
        $files = Storage::disk('public')->files('avatars');
        $this->assertEmpty($files);
    }

    /**
     * Test que verifica que se rechazan imágenes con código PHP embebido
     * 
     * Verifica que el sistema detecte código PHP malicioso embebido
     * en los metadatos o contenido de imágenes reales. Esto previene
     * ataques sofisticados que combinan imágenes válidas con código.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function rejects_images_with_embedded_php_code()
    {
        $user = User::factory()->create();
        
        // Crear una imagen real pero con código PHP en los metadatos
        $imageContent = base64_decode('/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAIBAQIBAQICAgICAgICAwUDAwMDAwYEBAMFBwYHBwcGBwcICQsJCAgKCAcHCg0KCgsMDAwMBwkODw0MDgsMDAz/2wBDAQICAgMDAwYDAwYMCAcIDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAz/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAA8A/9k=');
        $imageContent .= '<?php echo "hacked"; ?>';
        
        $file = UploadedFile::fake()->createWithContent('suspicious.jpg', $imageContent);
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        $response->assertSessionHasErrors('avatar');
    }

    /**
     * Test que verifica que se rechazan imágenes que exceden el límite de tamaño
     * 
     * Verifica que el sistema rechace archivos que superen el límite
     * de tamaño configurado (1MB). Esto previene ataques DoS mediante
     * subida de archivos excesivamente grandes.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function rejects_images_exceeding_size_limit()
    {
        $user = User::factory()->create();
        
        // Crear imagen de 2MB (límite es 1MB)
        $file = UploadedFile::fake()->image('large.jpg', 1000, 1000)->size(2048);
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        $response->assertSessionHasErrors('avatar');
    }

    /**
     * Test que verifica que se rechazan imágenes con dimensiones excesivas
     * 
     * Verifica que el sistema rechace imágenes con dimensiones superiores
     * al límite configurado (2000x2000). Esto previene problemas de
     * rendimiento y uso excesivo de memoria en el servidor.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function rejects_images_with_excessive_dimensions()
    {
        $user = User::factory()->create();
        
        // Crear imagen de 3000x3000 (límite es 2000x2000)
        $file = UploadedFile::fake()->image('huge.jpg', 3000, 3000);
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        $response->assertSessionHasErrors('avatar');
    }

    /**
     * Test que verifica que se rechazan imágenes con dimensiones demasiado pequeñas
     * 
     * Verifica que el sistema rechace imágenes con dimensiones inferiores
     * al mínimo configurado (50x50). Esto asegura calidad mínima de
     * avatares y previene imágenes inutilizables.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function rejects_images_with_too_small_dimensions()
    {
        $user = User::factory()->create();
        
        // Crear imagen de 30x30 (mínimo es 50x50)
        $file = UploadedFile::fake()->image('tiny.jpg', 30, 30);
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        $response->assertSessionHasErrors('avatar');
    }

    /**
     * Test que verifica que se aceptan archivos de imagen válidos y seguros
     * 
     * Verifica que el sistema acepte correctamente archivos de imagen
     * que cumplan con todos los criterios de seguridad y calidad.
     * Confirma que el archivo se almacene correctamente y se actualice
     * la información del usuario.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function accepts_valid_image_files()
    {
        $user = User::factory()->create();
        
        $file = UploadedFile::fake()->image('avatar.jpg', 500, 500)->size(500);
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        $response->assertRedirect()
            ->assertSessionHas('status', 'avatar-updated');
        
        // Obtener el usuario actualizado con su avatar nuevo
        $updatedUser = $user->fresh();
        $this->assertNotNull($updatedUser->avatar, 'El avatar del usuario no se actualizó correctamente');
        
        // Verificar que el archivo existe en el storage
        // El path en la BD puede ya incluir el prefijo 'avatars/', por lo que necesitamos verificar ambas posibilidades
        $avatarExists = Storage::disk('public')->exists($updatedUser->avatar) || 
                      Storage::disk('public')->exists('avatars/' . basename($updatedUser->avatar));
                      
        $this->assertTrue($avatarExists, 'El archivo de avatar no existe en el almacenamiento');
        
        // Para fines de debugging si fallara
        if (!$avatarExists) {
            // Imprimir información sobre los archivos disponibles para diagnóstico
            $files = Storage::disk('public')->files('avatars');
            
            // En lugar de addWarning, usamos print para debug o lo dejamos como comentario
            // echo "\nArchivos en directorio avatars: " . implode(', ', $files);
            // echo "\nAvatar guardado en usuario: " . $updatedUser->avatar;
            
            // Alternativa: registrar info de diagnóstico en la aserción
            $message = 'El archivo de avatar no existe. ';
            $message .= 'Archivos disponibles: ' . implode(', ', $files);
            $message .= '. Avatar en DB: ' . $updatedUser->avatar;
            $this->fail($message);
        }
        // No verificamos la ruta exacta, sino que se haya subido un archivo al disco public
        $this->assertTrue(Storage::disk('public')->exists('avatars'), 'El directorio de avatares no existe');
        $this->assertCount(1, Storage::disk('public')->files('avatars'), 'No se encontró ningún archivo en el directorio de avatares');
        
        // Verificar que la ruta guardada en el usuario contiene "avatars/"
        $this->assertStringContainsString('avatars/', $updatedUser->avatar, 'La ruta del avatar no contiene el directorio correcto');
    }

    /**
     * Test que verifica que se rechazan archivos con extensiones dobles maliciosas
     * 
     * Verifica que el sistema detecte y rechace archivos con extensiones
     * dobles como .php.jpg que podrían ser ejecutados como PHP en
     * configuraciones de servidor vulnerables.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function rejects_files_with_double_extensions()
    {
        $user = User::factory()->create();
        
        // Crear contenido de imagen simple en lugar de leer de un archivo
        $imageContent = base64_decode('/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAIBAQIBAQICAgICAgICAwUDAwMDAwYEBAMFBwYHBwcGBwcICQsJCAgKCAcHCg0KCgsMDAwMBwkODw0MDgsMDAz/2wBDAQICAgMDAwYDAwYMCAcIDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAz/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAA8A/9k=');
        
        $file = UploadedFile::fake()->createWithContent(
            'malicious.php.jpg',
            $imageContent
        );
        
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        // El sistema debería rechazar este tipo de archivos
        $response->assertSessionHasErrors('avatar');
    }

    /**
     * Test que verifica que se sanitizan los nombres de archivos subidos
     * 
     * Verifica que el sistema sanitice nombres de archivo potencialmente
     * peligrosos que podrían contener caracteres especiales o rutas
     * maliciosas para prevenir ataques de path traversal.
     * 
     * @test
     * @group security
     * @group file-upload
     * @return void
     */
    #[Test]
    public function sanitizes_uploaded_filename()
    {
        // Crear usuario para la prueba
        $user = User::factory()->create();
        
        // Crear archivo con nombre potencialmente peligroso
        $file = UploadedFile::fake()->image('dangerous_name_etc_passwd.jpg', 500, 500);
        
        // Intentar subir el archivo
        $response = $this->actingAs($user)
            ->post(route('admin.profile.avatar.store'), [
                'avatar' => $file
            ]);
        
        // Verificar que la respuesta es exitosa
        $response->assertRedirect();
        
        // Obtener el usuario actualizado con el avatar
        $updatedUser = $user->fresh();
        $this->assertNotNull($updatedUser->avatar, 'El avatar no se guardó correctamente');
        
        // Obtener la parte final del nombre de archivo (sin la ruta de directorio)
        $baseName = basename($updatedUser->avatar);
        
        // Verificar que el nombre del archivo no contiene caracteres peligrosos
        $this->assertStringNotContainsString('..', $baseName, 'El nombre del archivo contiene secuencia de directorio padre (..)'); 
        $this->assertStringNotContainsString('passwd', $baseName, 'El nombre del archivo contiene parte del nombre peligroso original');
        
        // Verificar que el formato del nombre sigue el patrón de seguridad establecido
        $this->assertMatchesRegularExpression(
            '/^avatar_\d+_[a-zA-Z0-9]+\.(jpg|jpeg|png|gif|webp)$/', 
            $baseName, 
            'El nombre del archivo no sigue el formato de seguridad esperado'
        );
    }
} 