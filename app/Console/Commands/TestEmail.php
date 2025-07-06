<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Comando Artisan TestEmail - Prueba de configuración de email
 * 
 * Este comando permite verificar la configuración del sistema de email
 * enviando un mensaje de prueba a una dirección específica. Es útil para
 * validar la configuración SMTP, probar servicios como Mailtrap, y
 * diagnosticar problemas de entrega de correos electrónicos.
 * 
 * Funcionalidades principales:
 * - Envío de email de prueba con mensaje simple
 * - Dirección de destino configurable o por defecto
 * - Verificación de configuración SMTP
 * - Manejo de errores con mensajes descriptivos
 * - Confirmación de envío exitoso
 * - Integración con servicios de testing como Mailtrap
 * - Timestamp automático en el mensaje
 * 
 * Características técnicas:
 * - Extiende Illuminate\Console\Command
 * - Utiliza Laravel Mail facade para envío
 * - Argumento opcional para email de destino
 * - Manejo de excepciones con try-catch
 * - Mensaje raw simple sin plantillas
 * - Feedback inmediato del resultado
 * 
 * Casos de uso:
 * - Verificar configuración SMTP en desarrollo
 * - Probar servicios de email como Mailtrap
 * - Diagnosticar problemas de entrega
 * - Validar configuración en producción
 * - Testing de infraestructura de email
 * - Verificación post-despliegue
 * 
 * @package App\Console\Commands
 * @author Luis Cajigas
 * @version 1.0
 */
class TestEmail extends Command
{
    /**
     * Nombre y firma del comando de consola.
     * 
     * Define la sintaxis del comando con argumento opcional para el email
     * de destino. Si no se proporciona email, usa una dirección por defecto
     * para realizar la prueba de configuración.
     *
     * @var string
     */
    protected $signature = 'mail:test {email? : Correo de destino para la prueba}';

    /**
     * Descripción del comando de consola.
     * 
     * Descripción que aparece en la lista de comandos Artisan disponibles,
     * explicando la funcionalidad de prueba de configuración de email.
     *
     * @var string
     */
    protected $description = 'Envía un correo electrónico de prueba para verificar la configuración de email';

    /**
     * Ejecuta el comando de prueba de email.
     * 
     * Método principal que envía un email de prueba para verificar la
     * configuración del sistema de correo. Incluye manejo de errores
     * y feedback del resultado de la operación.
     * 
     * Proceso ejecutado:
     * 1. Obtener email de destino (argumento o por defecto)
     * 2. Mostrar información del envío
     * 3. Enviar email raw con timestamp
     * 4. Manejar excepciones y mostrar resultado
     * 5. Confirmar éxito o mostrar error
     * 
     * @return void
     */
    public function handle()
    {
        $email = $this->argument('email') ?: 'test@example.com';
        
        $this->info('Enviando correo de prueba a: ' . $email);
        
        try {
            Mail::raw('Este es un mensaje de prueba enviado desde Laravel a las ' . now(), function ($message) use ($email) {
                $message->to($email)
                        ->subject('Prueba de correo de zapCMS');
            });
            
            $this->info('Correo enviado correctamente. Verifica tu bandeja de Mailtrap.');
        } catch (\Exception $e) {
            $this->error('Error al enviar el correo: ' . $e->getMessage());
        }
    }
}
