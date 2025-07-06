<?php

/**
 * Archivo de Traducciones de Temas y Personalización - Español
 * 
 * Este archivo contiene todas las traducciones en español para el
 * sistema de temas y personalización visual del CMS ZapCMS. Incluye
 * textos para la configuración de apariencia, esquemas de colores,
 * tipografías y todas las opciones de personalización de la interfaz.
 * 
 * Funcionalidades cubiertas:
 * - Selección y configuración de temas predefinidos
 * - Personalización de esquemas de colores
 * - Configuración tipográfica avanzada
 * - Propiedades CSS y estilos visuales
 * - Opciones de accesibilidad visual
 * - Configuración de elementos de interfaz
 * - Personalización de componentes visuales
 * 
 * Características técnicas:
 * - Soporte para múltiples temas predefinidos
 * - Configuración granular de propiedades CSS
 * - Opciones de accesibilidad (alto contraste)
 * - Personalización de colores del sistema
 * - Configuración tipográfica completa
 * - Propiedades de layout y posicionamiento
 * - Efectos visuales y animaciones
 * 
 * Secciones principales:
 * - Configuración general: Tema, apariencia, esquemas
 * - Temas predefinidos: Claro, oscuro, sistema, especializados
 * - Colores: Primarios, secundarios, estados, sistema
 * - Tipografía: Familias, tamaños, espaciado, decoración
 * - Layout: Posicionamiento, dimensiones, desbordamiento
 * - Efectos: Sombras, transiciones, opacidad
 * 
 * Temas disponibles:
 * - Básicos: Claro, Oscuro, Sistema
 * - Especializados: Solarizado, Material, Dracula, Nord
 * - Accesibilidad: Alto contraste
 * - Temáticos: Terminal, GitHub, Xcode
 * 
 * Casos de uso:
 * - Panel de configuración de apariencia
 * - Editor de temas personalizado
 * - Configuración de accesibilidad
 * - Personalización de marca corporativa
 * - Adaptación a preferencias del usuario
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Configuración general del tema y apariencia
    'theme' => 'Tema',                                                          // Configuración principal tema
    'appearance' => 'Apariencia',                                               // Sección apariencia general
    'color_scheme' => 'Esquema de colores',                                     // Configuración esquema colores
    'theme_settings' => 'Configuración del tema',                               // Panel configuración tema
    
    // Temas predefinidos disponibles en el sistema
    'light' => 'Claro',                                                         // Tema claro estándar
    'dark' => 'Oscuro',                                                         // Tema oscuro estándar
    'system' => 'Sistema',                                                      // Tema según preferencias sistema
    'high_contrast' => 'Alto contraste',                                       // Tema accesibilidad alto contraste
    'solarized_light' => 'Solarizado Claro',                                   // Tema solarizado versión clara
    'solarized_dark' => 'Solarizado Oscuro',                                   // Tema solarizado versión oscura
    'midnight' => 'Medianoche',                                                 // Tema oscuro profundo
    'coffee' => 'Café',                                                         // Tema tonos marrones
    'terminal' => 'Terminal',                                                   // Tema estilo terminal
    'nord' => 'Nórdico',                                                        // Tema Nord palette
    'dracula' => 'Drácula',                                                     // Tema Dracula popular
    'material' => 'Material',                                                   // Tema Material Design
    'monokai' => 'Monokai',                                                     // Tema Monokai editor
    'solarized' => 'Solarizado',                                               // Tema Solarized base
    'tomorrow' => 'Mañana',                                                     // Tema Tomorrow
    'twilight' => 'Crepúsculo',                                                 // Tema Twilight
    'github' => 'GitHub',                                                       // Tema estilo GitHub
    'xcode' => 'Xcode',                                                         // Tema estilo Xcode
    
    // Configuraciones de colores del sistema
    'theme_color' => 'Color del tema',                                          // Color principal tema
    'background' => 'Fondo',                                                    // Configuración fondo
    'background_color' => 'Color de fondo',                                     // Color fondo específico
    'text_color' => 'Color del texto',                                          // Color texto principal
    'primary_color' => 'Color primario',                                        // Color primario sistema
    'secondary_color' => 'Color secundario',                                    // Color secundario sistema
    'accent_color' => 'Color de acento',                                        // Color acento destacado
    'success_color' => 'Color de éxito',                                        // Color estados éxito
    'warning_color' => 'Color de advertencia',                                  // Color estados advertencia
    'error_color' => 'Color de error',                                          // Color estados error
    'info_color' => 'Color informativo',                                        // Color estados información
    'border_color' => 'Color del borde',                                        // Color bordes elementos
    'border_radius' => 'Radio del borde',                                       // Radio esquinas redondeadas
    'box_shadow' => 'Sombra de la caja',                                        // Sombra elementos
    'transition' => 'Transición',                                               // Efectos transición
    'animation' => 'Animación',                                                 // Efectos animación
    
    // Configuración tipográfica completa
    'font_family' => 'Familia tipográfica',                                     // Familia fuente texto
    'font_size' => 'Tamaño de fuente',                                          // Tamaño fuente texto
    'line_height' => 'Altura de línea',                                         // Altura línea texto
    'letter_spacing' => 'Espaciado entre letras',                               // Espaciado caracteres
    'word_spacing' => 'Espaciado entre palabras',                               // Espaciado palabras
    'text_transform' => 'Transformación de texto',                              // Transformación texto
    'font_weight' => 'Grosor de fuente',                                        // Peso fuente
    'font_style' => 'Estilo de fuente',                                         // Estilo fuente
    'text_decoration' => 'Decoración de texto',                                 // Decoración texto
    'text_align' => 'Alineación de texto',                                      // Alineación texto
    'vertical_align' => 'Alineación vertical',                                  // Alineación vertical
    'white_space' => 'Espacio en blanco',                                       // Manejo espacios
    'word_break' => 'Salto de palabra',                                         // Salto línea palabras
    'text_overflow' => 'Desbordamiento de texto',                               // Desbordamiento texto
    'text_indent' => 'Sangría de texto',                                        // Sangría primera línea
    'text_shadow' => 'Sombra de texto',                                         // Sombra texto
    
    // Propiedades visuales y efectos
    'opacity' => 'Opacidad',                                                    // Transparencia elemento
    'visibility' => 'Visibilidad',                                              // Visibilidad elemento
    'cursor' => 'Cursor',                                                       // Tipo cursor mouse
    'outline' => 'Contorno',                                                    // Contorno elemento
    'outline_color' => 'Color del contorno',                                    // Color contorno
    'outline_style' => 'Estilo del contorno',                                   // Estilo contorno
    'outline_width' => 'Ancho del contorno',                                    // Ancho contorno
    'outline_offset' => 'Desplazamiento del contorno',                          // Offset contorno
    'resize' => 'Redimensionar',                                                // Redimensionamiento elemento
    'user_select' => 'Selección de usuario',                                    // Selección texto usuario
    'pointer_events' => 'Eventos de puntero',                                   // Eventos mouse
    'box_sizing' => 'Tamaño de caja',                                           // Modelo caja CSS
    
    // Propiedades de layout y posicionamiento
    'display' => 'Visualización',                                               // Tipo display CSS
    'position' => 'Posición',                                                   // Posicionamiento elemento
    'top' => 'Arriba',                                                          // Posición superior
    'right' => 'Derecha',                                                       // Posición derecha
    'bottom' => 'Abajo',                                                        // Posición inferior
    'left' => 'Izquierda',                                                      // Posición izquierda
    'z_index' => 'Índice Z',                                                    // Orden apilamiento
    'float' => 'Flotar',                                                        // Flotación elemento
    'clear' => 'Limpiar',                                                       // Limpiar flotación
    'overflow' => 'Desbordamiento',                                             // Desbordamiento contenido
    'overflow_x' => 'Desbordamiento X',                                         // Desbordamiento horizontal
    'overflow_y' => 'Desbordamiento Y',                                         // Desbordamiento vertical
    'clip' => 'Recorte',                                                        // Recorte elemento
    'isolation' => 'Aislamiento',                                               // Aislamiento contexto
    
    // Propiedades de objetos y contenido
    'object_fit' => 'Ajuste del objeto',                                        // Ajuste objeto contenedor
    'object_position' => 'Posición del objeto',                                 // Posición objeto contenedor
    'object_fit_contain' => 'Contener',                                         // Ajuste contener
    'object_fit_cover' => 'Cubrir',                                             // Ajuste cubrir
    'object_fit_fill' => 'Llenar',                                              // Ajuste llenar
    'object_fit_none' => 'Ninguno',                                             // Sin ajuste
    'object_fit_scale_down' => 'Reducir escala',                                // Reducir escala
    'object_position_center' => 'Centro',                                       // Posición centro
    'object_position_top' => 'Superior',                                        // Posición superior
    'object_position_right' => 'Derecha',                                       // Posición derecha
    'object_position_bottom' => 'Inferior',                                     // Posición inferior
    'object_position_left' => 'Izquierda',                                      // Posición izquierda
    'object_position_top_right' => 'Superior derecha',                          // Posición superior derecha
    'object_position_top_left' => 'Superior izquierda',                         // Posición superior izquierda
    'object_position_bottom_right' => 'Inferior derecha',                       // Posición inferior derecha
    'object_position_bottom_left' => 'Inferior izquierda',                      // Posición inferior izquierda
]; 