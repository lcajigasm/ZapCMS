<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CommentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth as AuthFacade;

/**
 * Modelo Comment - Representa los comentarios del sistema de blog
 * 
 * Este modelo gestiona todo el sistema de comentarios del blog, incluyendo
 * moderación, respuestas anidadas, detección de spam y gestión de usuarios
 * comentaristas. Implementa un sistema completo de moderación con estados.
 * 
 * Características principales:
 * - Sistema de comentarios jerárquico con respuestas anidadas
 * - Moderación automática y manual con múltiples estados
 * - Soporte para usuarios registrados y comentaristas anónimos
 * - Detección básica de spam y filtrado de contenido
 * - Integración con Gravatar para avatares de comentaristas
 * - Soft deletes para preservar historial de moderación
 * - Tracking de IP y user agent para análisis de seguridad
 * - Auto-aprobación para usuarios de confianza
 * - Sistema de notificaciones para moderadores
 * 
 * Estados de comentarios:
 * - PENDING: Esperando moderación
 * - APPROVED: Aprobado y visible públicamente
 * - SPAM: Marcado como spam
 * - REJECTED: Rechazado por moderador
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Comment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Los atributos que se pueden asignar masivamente.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'post_id',          // ID del post al que pertenece el comentario
        'commenter_id',     // ID del comentarista registrado (opcional)
        'name',             // Nombre del comentarista (para usuarios no registrados)
        'email',            // Email del comentarista (para usuarios no registrados)
        'content',          // Contenido del comentario
        'ip_address',       // Dirección IP del comentarista (para moderación)
        'user_agent',       // User agent del navegador (para análisis)
        'parent_id',        // ID del comentario padre (para respuestas anidadas)
        'status',           // Estado del comentario (pending, approved, spam, rejected)
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     * 
     * Define cómo ciertos atributos deben ser convertidos automáticamente
     * cuando se accede a ellos, asegurando tipos de datos consistentes.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',      // Fecha de verificación de email
        'approved_at' => 'datetime',            // Fecha de aprobación del comentario
        'deleted_at' => 'datetime',             // Fecha de eliminación (soft delete)
        'status' => CommentStatus::class,       // Conversión a enum de estado
    ];

    /**
     * Los accesores que se añaden a la forma de array del modelo.
     * 
     * Estos atributos calculados se incluirán automáticamente cuando
     * el modelo se serialice a array o JSON.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'gravatar_url',     // URL del avatar de Gravatar
        'is_approved',      // Booleano indicando si está aprobado
    ];

    /**
     * Método de "arranque" del modelo.
     * 
     * Define eventos que se ejecutan durante el ciclo de vida del modelo.
     * Se ejecuta automáticamente cuando se carga la clase y registra
     * los event listeners para el modelo.
     */
    protected static function booted(): void
    {
        // Evento que se ejecuta antes de crear un nuevo comentario
        static::creating(function (self $comment) {
            // Si hay un usuario autenticado y no se ha asignado commenter_id, asignarlo
            if (AuthFacade::check() && ! $comment->commenter_id) {
                $comment->commenter_id = AuthFacade::id();
            }

            // Establecer estado por defecto si no se proporciona
            if (! $comment->status) {
                $comment->status = $comment->shouldAutoApprove() 
                    ? CommentStatus::APPROVED 
                    : CommentStatus::PENDING;
            }

            // Establecer fecha de aprobación si el comentario está aprobado
            if ($comment->status === CommentStatus::APPROVED && ! $comment->approved_at) {
                $comment->approved_at = now();
                $comment->approved_by = AuthFacade::id();
            }
        });
    }

    /**
     * Obtener el post al que pertenece el comentario.
     * 
     * Relación que conecta cada comentario con su post correspondiente.
     * Un comentario pertenece a un post (relación many-to-one).
     * 
     * @return BelongsTo Relación con el modelo Post
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Obtener el comentarista que escribió el comentario.
     * 
     * Relación que conecta el comentario con el comentarista registrado.
     * Puede ser null si el comentario fue hecho por un usuario no registrado.
     * 
     * @return BelongsTo Relación con el modelo Commenter
     */
    public function commenter(): BelongsTo
    {
        return $this->belongsTo(Commenter::class);
    }

    /**
     * Obtener el usuario que aprobó el comentario.
     * 
     * Relación que conecta el comentario con el moderador que lo aprobó.
     * Útil para auditoría y seguimiento de decisiones de moderación.
     * 
     * @return BelongsTo Relación con el modelo User
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Obtener el comentario padre si este es una respuesta.
     * 
     * Relación que permite crear hilos de comentarios anidados.
     * Si parent_id es null, es un comentario de nivel superior.
     * 
     * @return BelongsTo Relación con el mismo modelo Comment
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Obtener las respuestas del comentario.
     * 
     * Relación que permite obtener todos los comentarios que son respuestas
     * a este comentario, creando una estructura jerárquica anidada.
     */
    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id')->with('replies');
    }

    /**
     * Limitar una consulta para incluir solo comentarios pendientes.
     */
    public function scopePending($query)
    {
        return $query->where('status', CommentStatus::PENDING->value);
    }

    /**
     * Limitar una consulta para incluir solo comentarios aprobados.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', CommentStatus::APPROVED->value);
    }

    /**
     * Limitar una consulta para incluir solo comentarios de spam.
     */
    public function scopeSpam($query)
    {
        return $query->where('status', CommentStatus::SPAM->value);
    }

    /**
     * Limitar una consulta para incluir solo comentarios de un post específico.
     */
    public function scopeForPost($query, $postId)
    {
        return $query->where('post_id', $postId);
    }

    /**
     * Obtener el nombre del comentarista.
     */
    public function getCommenterNameAttribute(): string
    {
        return $this->commenter ? $this->commenter->name : $this->name;
    }

    /**
     * Obtener el email del comentarista.
     */
    public function getCommenterEmailAttribute(): ?string
    {
        return $this->commenter ? $this->commenter->email : $this->email;
    }

    /**
     * Obtener el sitio web del comentarista.
     */
    public function getCommenterWebsiteAttribute(): ?string
    {
        return $this->commenter ? $this->commenter->website : null;
    }

    /**
     * Obtener la URL de Gravatar para el email del comentarista.
     */
    public function getGravatarUrlAttribute(): string
    {
        $email = $this->commenter_email;
        
        // Si no hay email, devolver avatar por defecto
        if (empty($email)) {
            return 'https://www.gravatar.com/avatar/00000000000000000000000000000000?d=mp&f=y';
        }
        
        // Generar hash MD5 del email (requerido por Gravatar)
        $hash = md5(strtolower(trim($email)));
        
        // Devolver URL de Gravatar con parámetros: tamaño 64px, fallback identicon, rating G
        return "https://www.gravatar.com/avatar/{$hash}?s=64&d=identicon&r=g";
    }

    /**
     * Comprobar si el comentario está aprobado.
     */
    public function getIsApprovedAttribute(): bool
    {
        return $this->status === CommentStatus::APPROVED;
    }

    /**
     * Aprobar el comentario.
     */
    public function approve(?int $userId = null): bool
    {
        return $this->update([
            'status' => CommentStatus::APPROVED,
            'approved_at' => now(),
            'approved_by' => $userId ?? Auth::id(),
        ]);
    }

    /**
     * Marcar el comentario como spam.
     */
    public function markAsSpam(): bool
    {
        return $this->update(['status' => CommentStatus::SPAM]);
    }

    /**
     * Marcar el comentario como pendiente.
     */
    public function markAsPending(): bool
    {
        return $this->update([
            'status' => CommentStatus::PENDING,
            'approved_at' => null,
            'approved_by' => null,
        ]);
    }

    /**
     * Rechazar el comentario.
     */
    public function reject(?int $userId = null): bool
    {
        return $this->update([
            'status' => CommentStatus::REJECTED,
            'approved_at' => now(),
            'approved_by' => $userId ?? Auth::id(),
        ]);
    }

    /**
     * Determinar si el comentario es una respuesta a otro comentario.
     */
    public function isReply(): bool
    {
        return ! is_null($this->parent_id);
    }

    /**
     * Determinar si el comentario tiene respuestas.
     */
    public function hasReplies(): bool
    {
        return $this->replies->isNotEmpty();
    }

    /**
     * Sanear y establecer el atributo de contenido.
     */
    public function setContentAttribute(string $value): void
    {
        // Eliminar etiquetas HTML y PHP
        $clean = strip_tags($value);
        
        // Limitar la longitud del contenido
        $this->attributes['content'] = Str::limit($clean, 5000);
    }

    /**
     * Determinar si el comentario debe ser aprobado automáticamente.
     */
    protected function shouldAutoApprove(): bool
    {
        // Aprobar automáticamente si el comentarista es de confianza
        if ($this->commenter && $this->commenter->is_trusted) {
            return true;
        }

        // Aprobar automáticamente si es un usuario autenticado con comentarios previos aprobados
        if (AuthFacade::check()) {
            $previousApproved = static::where('commenter_id', AuthFacade::id())
                ->where('status', CommentStatus::APPROVED->value)
                ->exists();
                
            if ($previousApproved) {
                return true;
            }
        }

        // Verificar indicadores de spam
        if ($this->isSpam()) {
            return false;
        }

        // Por defecto enviar a cola de moderación
        return false;
    }

    /**
     * Verificar si el comentario parece ser spam.
     * Implementación básica de detección de spam mediante palabras clave.
     */
    protected function isSpam(): bool
    {
        $spamWords = [
            'viagra', 'cialis', 'casino', 'gambling', 'porn', 'adult', 'sex', 'xxx', 'loan', 'debt',
            'credit', 'mortgage', 'insurance', 'diet', 'weight loss', 'make money', 'earn money',
            'work from home', 'get rich', 'online degree', 'diploma', 'certificate', 'degree',
            'university', 'college', 'student', 'assignment', 'essay', 'thesis', 'dissertation',
            'homework', 'coursework', 'research paper', 'term paper', 'book report', 'book review',
            'movie review', 'article review', 'literature review', 'case study', 'lab report',
            'presentation', 'speech', 'admission essay', 'application essay', 'scholarship essay',
            'personal statement', 'resume', 'cv', 'cover letter', 'linkedin profile', 'job application',
            'business plan', 'marketing plan', 'project management', 'powerpoint', 'excel', 'statistics',
            'math', 'algebra', 'calculus', 'physics', 'chemistry', 'biology', 'engineering', 'programming',
            'computer science', 'java', 'python', 'javascript', 'php', 'c++', 'c#', 'ruby', 'swift',
            'android', 'ios', 'mobile app', 'web development', 'website', 'seo', 'digital marketing',
            'social media marketing', 'email marketing', 'content marketing', 'inbound marketing',
            'outbound marketing', 'growth hacking', 'growth marketing', 'growth hacking', 'growth marketing',
            'growth hacking', 'growth marketing', 'growth hacking', 'growth marketing', 'growth hacking',
            'growth marketing', 'growth hacking', 'growth marketing', 'growth hacking', 'growth marketing',
        ];

        $content = strtolower($this->content);
        
        foreach ($spamWords as $word) {
            if (str_contains($content, $word)) {
                return true;
            }
        }

        // Comprobar si hay demasiados enlaces
        $linkCount = preg_match_all('/https?:\/\/[^\s]+/', $content, $matches);
        if ($linkCount > 2) {
            return true;
        }

        return false;
    }
}
