<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Notificación NewCommentNotification - Notificación de nuevos comentarios
 * 
 * Esta notificación se envía cuando se recibe un nuevo comentario en el blog,
 * proporcionando diferentes versiones según el destinatario (administrador o
 * usuario que comentó). Incluye funcionalidades de moderación para administradores
 * y confirmación para usuarios, con soporte para múltiples canales de entrega.
 * 
 * Funcionalidades principales:
 * - Notificación diferenciada para administradores y usuarios
 * - Envío por email y almacenamiento en base de datos
 * - Extracto del comentario con límite de caracteres
 * - Enlaces directos al comentario o panel de moderación
 * - Acciones de moderación integradas para administradores
 * - Información de seguridad (IP, User Agent) para admins
 * - Soporte multiidioma con traducciones
 * - Procesamiento síncrono sin colas
 * 
 * Características técnicas:
 * - Extiende Illuminate\Notifications\Notification
 * - Utiliza trait Queueable para gestión de colas
 * - Implementa strict_types para seguridad de tipos
 * - Canales: mail y database
 * - Constructor con inyección de dependencias
 * - Métodos específicos para cada canal de entrega
 * 
 * Tipos de notificación:
 * - Administrador: Incluye datos de moderación y acciones rápidas
 * - Usuario: Confirmación de recepción y enlace al post
 * 
 * Canales de entrega:
 * - Email: Mensaje formateado con HTML y acciones
 * - Database: Datos estructurados para panel de notificaciones
 * 
 * Casos de uso:
 * - Nuevo comentario en post del blog
 * - Notificación a administradores para moderación
 * - Confirmación a usuarios de recepción de comentario
 * - Gestión de spam y contenido inapropiado
 * - Auditoría de actividad en comentarios
 * 
 * @package App\Notifications
 * @author Luis Cajigas
 * @version 1.0
 */
class NewCommentNotification extends Notification
{
    use Queueable;

    /**
     * Crea una nueva instancia de la notificación.
     * 
     * Constructor que inicializa la notificación con el comentario específico
     * y el tipo de destinatario (administrador o usuario regular). Utiliza
     * promoted properties de PHP 8 para mayor concisión.
     * 
     * @param Comment $comment Comentario que genera la notificación
     * @param bool $isAdmin Indica si la notificación es para un administrador
     */
    public function __construct(
        public Comment $comment,
        public bool $isAdmin = false
    ) {}

    /**
     * Obtiene los canales de entrega de la notificación.
     * 
     * Define que la notificación se enviará por email inmediatamente
     * (sin usar colas) y también se almacenará en la base de datos
     * para el panel de notificaciones del usuario.
     *
     * @param object $notifiable Usuario que recibirá la notificación
     * @return array<int, string> Canales de entrega ['mail', 'database']
     */
    public function via(object $notifiable): array
    {
        // Enviar por correo inmediatamente sin usar cola y guardar en base de datos
        return ['mail', 'database'];
    }
    
    /**
     * Determina si la notificación debe enviarse síncronamente.
     * 
     * Especifica que la notificación debe procesarse inmediatamente
     * sin usar el sistema de colas, garantizando entrega inmediata
     * para comentarios que requieren moderación rápida.
     *
     * @return bool Siempre true para envío inmediato
     */
    public function shouldSend(): bool
    {
        return true;
    }

    /**
     * Obtiene la representación de email de la notificación.
     * 
     * Genera un mensaje de email personalizado según el tipo de destinatario
     * (administrador o usuario). Para administradores incluye información
     * de moderación y acciones rápidas, mientras que para usuarios proporciona
     * confirmación y enlace al post.
     * 
     * Características del email:
     * - Asunto personalizado según destinatario
     * - Extracto del comentario (máximo 200 caracteres)
     * - Enlaces directos a comentario o panel de moderación
     * - Acciones de moderación para administradores
     * - Información de seguridad (IP, User Agent) para admins
     * - Soporte multiidioma con helper __()
     * 
     * @param object $notifiable Usuario que recibirá el email
     * @return MailMessage Mensaje de email formateado
     */
    public function toMail(object $notifiable): MailMessage
    {
        $post = $this->comment->post;
        $commenterName = $this->comment->commenter_name;
        $commentExcerpt = Str::limit(strip_tags($this->comment->content), 200);
        
        $mail = (new MailMessage)
            ->subject($this->isAdmin 
                ? __('New Comment on :post', ['post' => $post->title])
                : __('Your comment on :post', ['post' => $post->title]))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line($this->isAdmin 
                ? __(':name has commented on the post ":post":', [
                    'name' => $commenterName, 
                    'post' => $post->title
                ])
                : __('Your comment on ":post" has been received:', [
                    'post' => $post->title
                ]))
            ->line(new HtmlString('<blockquote>'.e($commentExcerpt).'</blockquote>'))
            ->action(
                $this->isAdmin ? __('View Comment') : __('View Post'),
                $this->isAdmin 
                    ? route('admin.comments.edit', $this->comment)
                    : route('blog.show', [$post->slug, '#comment-'.$this->comment->id])
            );

        if ($this->isAdmin) {
            $mail->line(__('IP Address: :ip', ['ip' => $this->comment->ip_address ?? 'N/A']))
                 ->line(__('User Agent: :ua', ['ua' => $this->comment->user_agent ?? 'N/A']));

    
            $approveUrl = route('admin.comments.edit', $this->comment) . '?action=approve';
            $rejectUrl = route('admin.comments.edit', $this->comment) . '?action=reject';
            $spamUrl = route('admin.comments.edit', $this->comment) . '?action=spam';
            
            $mail->line(__('Moderation Actions:'))
                 ->line(new HtmlString(
                     '<a href="'.$approveUrl.'">'.__('Approve').'</a> | '.
                     '<a href="'.$rejectUrl.'">'.__('Reject').'</a> | '.
                     '<a href="'.$spamUrl.'">'.__('Mark as Spam').'</a>'
                 ));
        } else {
            $mail->line(__('Thank you for your comment! It will be visible after moderation.'));
        }

        return $mail;
    }

    /**
     * Obtiene la representación en array de la notificación.
     * 
     * Genera los datos estructurados que se almacenarán en la base de datos
     * para el canal 'database'. Estos datos se utilizan en el panel de
     * notificaciones del usuario para mostrar información resumida del comentario.
     * 
     * Datos incluidos:
     * - ID del comentario para enlace directo
     * - ID y título del post relacionado
     * - Nombre del usuario que comentó
     * - Extracto del comentario (máximo 100 caracteres)
     * - Tipo de notificación (admin o usuario)
     *
     * @param object $notifiable Usuario que recibirá la notificación
     * @return array<string, mixed> Datos estructurados para almacenamiento
     */
    public function toArray(object $notifiable): array
    {
        return [
            'comment_id' => $this->comment->id,                                                    // ID del comentario
            'post_id' => $this->comment->post_id,                                                  // ID del post
            'post_title' => $this->comment->post->title,                                           // Título del post
            'commenter_name' => $this->comment->commenter_name,                                    // Nombre del comentarista
            'comment_excerpt' => Str::limit(strip_tags($this->comment->content), 100),           // Extracto del comentario
            'is_admin' => $this->isAdmin,                                                          // Tipo de notificación
        ];
    }
}
