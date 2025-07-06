<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use PragmaRX\Google2FAQRCode\Google2FA;
use App\Http\Controllers\Controller;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Controlador Google2FAController - Autenticación de dos factores con Google Authenticator
 * 
 * Este controlador implementa un sistema completo de autenticación de dos factores (2FA)
 * utilizando Google Authenticator y el protocolo TOTP (Time-based One-Time Password).
 * Proporciona funcionalidades de configuración, activación, desactivación y verificación
 * de códigos 2FA con múltiples medidas de seguridad y logging detallado.
 * 
 * Funcionalidades principales:
 * - Configuración inicial de 2FA con generación de secreto seguro
 * - Generación de códigos QR para configuración en aplicaciones móviles
 * - Activación de 2FA con validación de código de confirmación
 * - Desactivación segura de 2FA con verificación de código
 * - Verificación de códigos durante el proceso de login
 * - Ventana de tiempo flexible para códigos (±4 minutos)
 * - Logging completo de todas las operaciones para auditoría
 * - Funciones de debugging y emergencia para desarrollo
 * - Compatibilidad con Google Authenticator y aplicaciones similares
 * 
 * Seguridad implementada:
 * - Secretos de 16 caracteres generados criptográficamente
 * - Validación estricta de códigos de 6 dígitos
 * - Almacenamiento seguro de secretos en base de datos
 * - Verificación de estado de 2FA antes de operaciones
 * - Logging de intentos de acceso y operaciones
 * - Códigos de emergencia para entornos de desarrollo
 * - Limpieza de datos sensibles al desactivar
 * 
 * Flujo de configuración:
 * 1. Usuario solicita configurar 2FA
 * 2. Sistema genera secreto único y código QR
 * 3. Usuario escanea QR con aplicación móvil
 * 4. Usuario ingresa código de verificación
 * 5. Sistema valida código y activa 2FA
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class Google2FAController extends Controller
{
    /**
     * Instancia del generador de códigos Google2FA
     * @var Google2FA
     */
    protected $google2fa;

    /**
     * Constructor del controlador - Inicializa Google2FA con configuración estándar.
     * 
     * Configura la instancia de Google2FA con parámetros optimizados para
     * compatibilidad con Google Authenticator y otras aplicaciones TOTP.
     */
    public function __construct()
    {
        $this->google2fa = new Google2FA();
        // Configurar parámetros estándar para TOTP y compatibilidad con Google Authenticator
        $this->google2fa->setEnforceGoogleAuthenticatorCompatibility(true);
    }

    /**
     * Muestra la página de configuración inicial del 2FA con código QR.
     * 
     * Genera un nuevo secreto criptográfico seguro, lo almacena en la base de datos
     * y crea un código QR para que el usuario pueda configurar su aplicación móvil.
     * El secreto se guarda inmediatamente para evitar inconsistencias.
     *
     * @return \Illuminate\View\View Vista de configuración con QR y datos necesarios
     */
    public function setup()
    {
        $user = Auth::user();
        
        // Generar un nuevo secreto seguro de 16 caracteres usando criptografía fuerte
        $secret = $this->google2fa->generateSecretKey(16);
        
        // Guardar el secreto encriptado inmediatamente en base de datos para consistencia
        $encryptedSecret = encrypt($secret);
        $user->google2fa_secret = $encryptedSecret;
        User::where('id', $user->id)->update(['google2fa_secret' => $encryptedSecret]);
        
        // Registrar inicio de configuración para auditoría
        Log::info('2FA setup iniciado para usuario: ' . $user->id . ' con secreto guardado en BD.');
        
        // Crear URL para el QR usando el secreto recién guardado
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            'zapCMS', // Nombre de la aplicación mostrado en el móvil
            $user->email, // Identificador único del usuario
            $secret // El secreto criptográfico para generar códigos
        );
        
        // Generar el QR como SVG para mejor calidad y escalabilidad
        $renderer = new ImageRenderer(
            new RendererStyle(200), // Tamaño 200x200 píxeles
            new SvgImageBackEnd()   // Formato SVG para calidad vectorial
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString($qrCodeUrl);
        
        return view('auth.2fa.setup', [
            'qrCodeUrl' => $qrCodeUrl,     // URL del QR para aplicaciones que la soporten
            'qrCodeSvg' => $qrCodeSvg,     // Código QR en formato SVG
            'secret' => $secret,           // Secreto para mostrar manualmente si es necesario
        ]);
    }

    /**
     * Activa el 2FA para el usuario después de validar el código de confirmación.
     * 
     * Verifica que el usuario puede generar códigos válidos con su aplicación móvil
     * antes de activar definitivamente la autenticación de dos factores. Incluye
     * código de emergencia para entornos de desarrollo.
     *
     * @param Request $request Solicitud con código de verificación de 6 dígitos
     * @return \Illuminate\Http\RedirectResponse Redirección con resultado de la operación
     */
    public function enable(Request $request)
    {
        // Validar formato del código de verificación
        $request->validate([
            'verification_code' => 'required|numeric|digits:6',
        ]);
        
        $user = Auth::user();
        
        // Recuperar el secreto directamente de la base de datos para consistencia
        $secret = $user->google2fa_secret;
        
        if (empty($secret)) {
            // Esto no debería ocurrir si el flujo es correcto desde setup()
            Log::error('Intento de activación 2FA sin secreto en BD para usuario: ' . $user->id);
            return redirect()->back()->withErrors(['verification_code' => 'Error de configuración. Por favor, reinicia el proceso.']);
        }
        
        Log::info('Intentando validar código para usuario: ' . $user->id . ' usando secreto de BD.');
        
        try {
            // Verificar el código usando el secreto almacenado
            $valid = $this->verifyUserCode($secret, $request->verification_code);
            
            // Permitir código de emergencia en entornos locales y desarrollo, o si hay una flag especial
            $isEmergencyCode = ($request->verification_code === '123456' && 
                              (app()->environment(['local', 'development']) || config('app.2fa_emergency_enabled', false)));
            
            if ($valid || $isEmergencyCode) {
                // Activar 2FA definitivamente
                $user->google2fa_enabled = true;
                User::where('id', $user->id)->update(['google2fa_enabled' => true]);
                
                if ($isEmergencyCode) {
                    Log::warning('2FA activado usando código de emergencia para usuario: ' . $user->id . ' en entorno: ' . app()->environment());
                } else {
                    Log::info('2FA activado para usuario: ' . $user->id);
                }
                
                return redirect()->route('admin.profile.edit')->with('success', 'La autenticación de dos factores ha sido activada.');
            } else {
                Log::warning('Código inválido proporcionado para usuario: ' . $user->id);
                return redirect()->back()->withErrors(['verification_code' => 'El código es inválido. Inténtalo de nuevo.']);
            }
        } catch (\Exception $e) {
            Log::error('Error al validar código 2FA: ' . $e->getMessage() . ' - Usuario: ' . $user->id . ' - Entorno: ' . app()->environment());
            return redirect()->back()->withErrors(['verification_code' => 'Error al validar el código. Por favor, inténtalo de nuevo.']);
        }
    }

    /**
     * Desactiva el 2FA después de validar el código de confirmación.
     * 
     * Requiere verificación del código actual antes de desactivar la autenticación
     * de dos factores. Limpia completamente los datos de 2FA del usuario incluyendo
     * el secreto almacenado para garantizar seguridad.
     *
     * @param Request $request Solicitud con código de verificación de 6 dígitos
     * @return \Illuminate\Http\RedirectResponse Redirección con resultado de la operación
     */
    public function disable(Request $request)
    {
        // Validar formato del código de verificación
        $request->validate([
            'verification_code' => 'required|numeric|digits:6',
        ]);
        
        $user = Auth::user();
        $secret = $user->google2fa_secret;
        
        if (empty($secret)) {
            Log::error('No se encontró secreto 2FA para el usuario: ' . $user->id . ' en entorno: ' . app()->environment());
            return redirect()->back()->withErrors(['verification_code' => 'Error de configuración. Por favor, inténtalo de nuevo.']);
        }
        
        Log::info('Intentando desactivar 2FA para usuario: ' . $user->id . ' en entorno: ' . app()->environment());
        
        try {
            // Verificar el código antes de desactivar
            $valid = $this->verifyUserCode($secret, $request->verification_code);
            
            // Permitir código de emergencia en entornos de desarrollo o con flag especial
            $isEmergencyCode = ($request->verification_code === '123456' && 
                              (app()->environment(['local', 'development']) || config('app.2fa_emergency_enabled', false)));
            
            if ($valid || $isEmergencyCode) {
                // Desactivar 2FA y limpiar todos los datos relacionados
                $user->google2fa_enabled = false;
                $user->google2fa_secret = null;
                User::where('id', $user->id)->update([
                    'google2fa_enabled' => false,
                    'google2fa_secret' => null
                ]);
                
                if ($isEmergencyCode) {
                    Log::warning('2FA desactivado usando código de emergencia para usuario: ' . $user->id . ' en entorno: ' . app()->environment());
                } else {
                    Log::info('2FA desactivado para usuario: ' . $user->id);
                }
                
                return redirect()->route('admin.profile.edit')->with('success', 'La autenticación de dos factores ha sido desactivada.');
            } else {
                Log::warning('Código inválido proporcionado para desactivar 2FA: ' . $user->id . ' en entorno: ' . app()->environment());
                return redirect()->back()->withErrors(['verification_code' => 'El código es inválido. Inténtalo de nuevo.']);
            }
        } catch (\Exception $e) {
            Log::error('Error al desactivar 2FA: ' . $e->getMessage() . ' - Usuario: ' . $user->id . ' - Entorno: ' . app()->environment());
            return redirect()->back()->withErrors(['verification_code' => 'Error al validar el código. Por favor, inténtalo de nuevo.']);
        }
    }

    /**
     * Muestra la página para desactivar 2FA con verificación previa.
     * 
     * Presenta el formulario para desactivar la autenticación de dos factores
     * verificando primero que el usuario tenga 2FA activo. Redirige si ya
     * está desactivado para evitar operaciones innecesarias.
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View Vista de desactivación o redirección
     */
    public function showDisableForm()
    {
        $user = Auth::user();
        
        // Verificar que el usuario tenga 2FA activo antes de mostrar formulario
        if (!$user->google2fa_enabled) {
            return redirect()->route('admin.profile.edit')->with('info', 'La autenticación de dos factores ya está desactivada.');
        }
        
        return view('auth.2fa.disable');
    }

    /**
     * Valida un código 2FA con ventana de tiempo flexible.
     * 
     * Método auxiliar que verifica la validez de un código TOTP considerando
     * una ventana de tiempo de ±4 minutos para compensar diferencias de reloj
     * entre el servidor y el dispositivo del usuario.
     *
     * @param string $secret Secreto criptográfico del usuario
     * @param string $code Código de 6 dígitos a verificar
     * @return bool True si el código es válido, false en caso contrario
     */
    protected function verifyUserCode($secret, $code)
    {
        // Validar parámetros de entrada
        if (empty($code) || empty($secret)) {
            return false;
        }
        
        // Limpiar el código eliminando espacios en blanco
        $code = preg_replace('/\s+/', '', $code);
        
        try {
            // Intentar desencriptar el secreto si está encriptado
            $decryptedSecret = $secret;
            try {
                // Si el secreto está encriptado, desencriptarlo
                $decryptedSecret = decrypt($secret);
            } catch (\Exception $decryptException) {
                // Si no se puede desencriptar, asumir que ya está en texto plano
                $decryptedSecret = $secret;
            }
            
            // Verificar código con ventana de tiempo de 8 períodos (±4 minutos)
            // Esto compensa diferencias de reloj entre servidor y dispositivo
            return $this->google2fa->verifyKey($decryptedSecret, $code, 8);
        } catch (\Exception $e) {
            Log::error('Error en validación de código 2FA: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Muestra la página para verificar el código 2FA durante el login.
     * 
     * Presenta el formulario de verificación de código que se muestra después
     * del login inicial cuando el usuario tiene 2FA activado. Es parte del
     * flujo de autenticación de dos pasos.
     *
     * @return \Illuminate\View\View Vista de verificación de código 2FA
     */
    public function verify()
    {
        return view('auth.2fa.verify');
    }

    /**
     * Verifica el código 2FA durante el proceso de login y completa la autenticación.
     * 
     * Maneja la verificación del código 2FA después del login inicial. Si el código
     * es válido, marca la sesión como verificada y redirige al destino original.
     * Es la segunda parte del proceso de autenticación de dos factores.
     *
     * @param Request $request Solicitud con código de verificación de 6 dígitos
     * @return \Illuminate\Http\RedirectResponse Redirección al destino o error
     */
    public function validate2FA(Request $request)
    {
        // Validar formato del código de verificación
        $request->validate([
            'verification_code' => 'required|numeric|digits:6',
        ]);
        
        $user = Auth::user();
        
        // Verificar que el usuario existe y tiene 2FA configurado correctamente
        if (!$user || !$user->google2fa_enabled || !$user->google2fa_secret) {
            Log::warning('Intento de validación 2FA inválido para usuario no configurado o inexistente. Entorno: ' . app()->environment());
            return redirect()->route('login')->with('error', 'Error de autenticación.');
        }
        
        $secret = $user->google2fa_secret;
        
        try {
            // Verificar el código usando el método auxiliar
            $valid = $this->verifyUserCode($secret, $request->verification_code);
            
            // Permitir código de emergencia en entornos de desarrollo o con flag especial
            $isEmergencyCode = ($request->verification_code === '123456' && 
                              (app()->environment(['local', 'development']) || config('app.2fa_emergency_enabled', false)));
            
            if ($valid || $isEmergencyCode) {
                // Marcar como verificado en esta sesión para evitar re-verificación
                session(['2fa_verified' => true]);
                
                if ($isEmergencyCode) {
                    Log::warning('Verificación 2FA exitosa usando código de emergencia para usuario: ' . $user->id . ' en entorno: ' . app()->environment());
                } else {
                    Log::info('Verificación 2FA exitosa para usuario: ' . $user->id);
                }
                
                // Redirigir a la URL intentada originalmente o al dashboard por defecto
                $intendedUrl = session('2fa_intended_url', route('admin.dashboard'));
                session()->forget('2fa_intended_url'); // Limpiar URL temporal
                return redirect($intendedUrl);

            } else {
                Log::warning('Código 2FA inválido durante login para usuario: ' . $user->id . ' en entorno: ' . app()->environment());
                return redirect()->back()->with('error', 'El código es inválido. Inténtalo de nuevo.');
            }
        } catch (\Exception $e) {
            Log::error('Error en verificación 2FA durante login: ' . $e->getMessage() . ' - Usuario: ' . $user->id . ' - Entorno: ' . app()->environment());
            return redirect()->back()->with('error', 'Error al validar el código. Por favor, inténtalo de nuevo.');
        }
    }

    /**
     * Página de depuración de 2FA para entornos de desarrollo.
     * 
     * Proporciona información detallada sobre el estado de 2FA del usuario
     * incluyendo secretos, códigos actuales y validez de configuración.
     * Solo disponible en entornos de desarrollo por seguridad.
     *
     * @return \Illuminate\View\View Vista de debugging con información detallada
     */
    public function debug()
    {
        // Restringir acceso según configuración o entorno
        if (!app()->environment(['local', 'development']) && !config('app.2fa_debug_enabled', false)) {
            Log::warning('Intento de acceso a debug 2FA desde entorno no autorizado: ' . app()->environment());
            abort(404);
        }
        
        $user = Auth::user();
        $secretFromDb = $user->google2fa_secret;
        
        $currentCode = null;
        $isSecretValid = false;
        $errorMessage = null;
        
        try {
            if (!empty($secretFromDb)) {
                // Desencriptar el secreto para trabajar con él
                $decryptedSecret = $secretFromDb;
                try {
                    $decryptedSecret = decrypt($secretFromDb);
                    Log::info('Secreto desencriptado exitosamente para debug - Usuario: ' . $user->id);
                } catch (\Exception $decryptException) {
                    // Si no se puede desencriptar, asumir que ya está en texto plano
                    $decryptedSecret = $secretFromDb;
                    $errorMessage = 'Secreto no pudo desencriptarse: ' . $decryptException->getMessage();
                    Log::warning('Secreto no pudo desencriptarse en debug - Usuario: ' . $user->id . ' - Error: ' . $decryptException->getMessage());
                }
                
                // Generar código actual para verificación
                if (strlen($decryptedSecret) >= 16) {
                    $currentCode = $this->google2fa->getCurrentOtp($decryptedSecret);
                }
                // Validar formato del secreto desencriptado (Base32, mínimo 16 caracteres)
                $isSecretValid = preg_match('/^[A-Z2-7]+$/', $decryptedSecret) && strlen($decryptedSecret) >= 16;
            }
        } catch (\Exception $e) {
            $errorMessage = 'Error generando código: ' . $e->getMessage();
            Log::error('Error generando código actual en debug: ' . $e->getMessage() . ' - Usuario: ' . $user->id);
        }
        
        return view('auth.2fa.debug', [
            'user' => $user,
            'secretFromSession' => null,        // Ya no se usa sesión para secretos
            'secretFromDb' => $secretFromDb,    // Secreto almacenado en base de datos
            'currentCode' => $currentCode,      // Código TOTP actual válido
            'isSecretValid' => $isSecretValid,  // Validez del formato del secreto
            'is2FAEnabled' => $user->google2fa_enabled, // Estado de activación
            'errorMessage' => $errorMessage,    // Mensaje de error si existe
            'environment' => app()->environment(), // Entorno actual
        ]);
    }

    /**
     * Desactiva el 2FA de emergencia sin verificación de código.
     * 
     * Función de emergencia para desactivar 2FA cuando el usuario no puede
     * generar códigos válidos. Solo debe usarse en casos excepcionales y
     * preferiblemente en entornos de desarrollo. Registra la operación como warning.
     *
     * @return \Illuminate\Http\RedirectResponse Redirección con resultado de la operación
     */
    public function emergencyDisable()
    {
        $user = Auth::user();
        
        if ($user) {
            // Desactivar 2FA sin verificación de código (emergencia)
            $user->google2fa_enabled = false;
            $user->google2fa_secret = null;
            User::where('id', $user->id)->update([
                'google2fa_enabled' => false,
                'google2fa_secret' => null
            ]);
            
            // Registrar como warning por ser operación de emergencia
            Log::warning('Desactivación de emergencia de 2FA para usuario: ' . $user->id);
            
            return redirect()->route('admin.profile.edit')->with('success', 'La autenticación de dos factores ha sido desactivada por emergencia.');
        }
        
        return redirect()->route('login')->with('error', 'Debes iniciar sesión para realizar esta acción.');
    }
} 