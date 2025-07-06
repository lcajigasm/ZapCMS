<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Enum CommentStatus - Estados de comentarios del sistema de blog
 * 
 * Este enum define los posibles estados que puede tener un comentario en el
 * sistema de gestión de comentarios del blog. Proporciona métodos para
 * obtener etiquetas, colores y clases CSS asociadas a cada estado.
 * 
 * Estados disponibles:
 * - PENDING: Comentario pendiente de moderación
 * - APPROVED: Comentario aprobado y visible públicamente
 * - REJECTED: Comentario rechazado por moderadores
 * - SPAM: Comentario marcado como spam automática o manualmente
 * 
 * Funcionalidades principales:
 * - Definición type-safe de estados de comentarios
 * - Métodos para obtener etiquetas legibles por humanos
 * - Colores asociados para interfaces de usuario
 * - Clases CSS completas con soporte para modo oscuro
 * - Compatibilidad con sistemas de moderación automática
 * - Integración con vistas Blade y componentes
 * 
 * Características técnicas:
 * - Backed enum con valores string para persistencia en BD
 * - Strict types habilitado para mayor seguridad
 * - Métodos match() para mapeo eficiente
 * - Clases CSS con Tailwind CSS y modo oscuro
 * - Método estático para obtener todos los valores
 * - Alias de métodos para compatibilidad con vistas
 * 
 * Casos de uso:
 * - Moderación de comentarios en panel administrativo
 * - Filtrado de comentarios por estado
 * - Visualización de estados en interfaces de usuario
 * - Workflows de aprobación automática y manual
 * - Detección y gestión de spam
 * - Reportes y estadísticas de comentarios
 * 
 * @package App\Enums
 * @author Luis Cajigas
 * @version 1.0
 */
enum CommentStatus: string
{
    /**
     * Comentario pendiente de moderación.
     * 
     * Estado inicial para comentarios que requieren revisión manual
     * antes de ser publicados. Usado para comentarios de usuarios
     * no verificados o cuando la moderación automática no puede
     * determinar si el comentario es apropiado.
     */
    case PENDING = 'pending';
    
    /**
     * Comentario aprobado y visible públicamente.
     * 
     * Estado para comentarios que han sido aprobados por moderadores
     * o por el sistema de moderación automática. Estos comentarios
     * son visibles para todos los visitantes del blog.
     */
    case APPROVED = 'approved';
    
    /**
     * Comentario rechazado por moderadores.
     * 
     * Estado para comentarios que han sido revisados y rechazados
     * por no cumplir con las políticas del sitio. No son visibles
     * públicamente pero se mantienen para auditoría.
     */
    case REJECTED = 'rejected';
    
    /**
     * Comentario marcado como spam.
     * 
     * Estado para comentarios identificados como spam por filtros
     * automáticos o marcados manualmente por moderadores. Se mantienen
     * para análisis de patrones y mejora de filtros anti-spam.
     */
    case SPAM = 'spam';

    /**
     * Obtiene la etiqueta legible por humanos del estado.
     * 
     * Devuelve una etiqueta en inglés apropiada para mostrar en
     * interfaces de usuario y reportes. Utiliza match() para
     * mapeo eficiente y type-safe.
     * 
     * @return string Etiqueta del estado en inglés
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
            self::SPAM => 'Spam',
        };
    }
    
    /**
     * Alias para compatibilidad con las vistas Blade.
     * 
     * Proporciona un método alternativo para obtener la etiqueta
     * del estado, manteniendo compatibilidad con componentes y
     * vistas que esperan el método getLabel().
     * 
     * @return string Etiqueta del estado (delegado a label())
     */
    public function getLabel(): string
    {
        return $this->label();
    }

    /**
     * Obtiene el color asociado al estado para interfaces de usuario.
     * 
     * Devuelve un color básico asociado al estado que puede ser
     * utilizado para generar clases CSS o estilos dinámicos.
     * Los colores siguen convenciones UX estándar.
     * 
     * @return string Color asociado al estado
     */
    public function color(): string
    {
        return match($this) {
            self::PENDING => 'yellow',      // Amarillo para estados de espera
            self::APPROVED => 'green',      // Verde para estados positivos
            self::REJECTED => 'red',        // Rojo para estados negativos
            self::SPAM => 'gray',          // Gris para contenido no deseado
        };
    }
    
    /**
     * Obtiene las clases CSS completas para el estado del comentario.
     * 
     * Devuelve clases CSS completas de Tailwind CSS con soporte para
     * modo oscuro, incluyendo colores de fondo, texto, bordes y efectos.
     * Diseñadas para badges/pills en interfaces administrativas.
     * 
     * Características de las clases:
     * - Soporte completo para modo oscuro (dark:)
     * - Bordes redondeados y padding apropiado
     * - Sombras y efectos visuales
     * - Colores semánticamente apropiados
     * - Responsive y accesible
     *
     * @return string Clases CSS completas para el estado
     */
    public function getCssClass(): string
    {
        return match($this) {
            self::PENDING => 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-100 shadow-sm dark:shadow-inner mx-1 border border-transparent dark:border-yellow-600',
            self::APPROVED => 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-100 shadow-sm dark:shadow-inner mx-1 border border-transparent dark:border-green-600',
            self::REJECTED => 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-100 font-semibold shadow-sm dark:shadow-inner mx-1 border border-transparent dark:border-red-600',
            self::SPAM => 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 shadow-sm dark:shadow-inner mx-1 border border-transparent dark:border-gray-600',
        };
    }
    
    /**
     * Obtiene todos los valores del enum como array.
     * 
     * Método estático que devuelve un array con todos los valores
     * string del enum. Útil para validaciones, formularios select
     * y operaciones que requieren todos los estados posibles.
     * 
     * @return array Array con todos los valores string del enum
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
