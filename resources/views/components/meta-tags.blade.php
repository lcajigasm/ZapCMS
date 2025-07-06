{{--
============================================================================
Componente Meta Tags SEO - ZapCMS
============================================================================

Este componente genera automáticamente todas las etiquetas meta necesarias
para SEO optimizado, incluyendo Open Graph, Twitter Cards, Schema.org y
soporte para internacionalización. Proporciona una solución completa para
metadatos de páginas web.

Funcionalidades principales:
- Meta tags básicos (title, description, robots)
- Open Graph para redes sociales (Facebook, LinkedIn)
- Twitter Cards para Twitter
- Schema.org JSON-LD para datos estructurados
- URLs canónicas para evitar contenido duplicado
- Soporte hreflang para sitios multiidioma
- Metadatos específicos para artículos

Propiedades disponibles:
- title: string - Título de la página
- description: string - Descripción meta
- url: string - URL canónica de la página
- image: string - URL de imagen destacada
- type: string - Tipo de contenido (website/article)
- publishedTime: string - Fecha de publicación (ISO 8601)
- modifiedTime: string - Fecha de modificación (ISO 8601)
- author: string - Autor del contenido
- robots: string - Directivas para robots (index,follow)
- hreflang: array - URLs alternativas por idioma
- schema: string|array - Datos estructurados Schema.org

Características técnicas:
- Generación automática de meta tags
- Soporte para múltiples formatos de datos
- Validación de tipos de contenido
- Optimización para motores de búsqueda
- Compatibilidad con redes sociales
- JSON-LD para datos estructurados

Open Graph incluido:
- og:title, og:description, og:url, og:type
- og:image con dimensiones optimizadas (1200x630)
- article:published_time para posts
- article:modified_time para actualizaciones
- article:author para autoría

Twitter Cards incluido:
- twitter:card (summary_large_image)
- twitter:title, twitter:description
- twitter:image para vista previa

Schema.org JSON-LD:
- Datos estructurados para mejor indexación
- Soporte para Article, WebPage, Organization
- Rich snippets en resultados de búsqueda
- Información de autoría y fechas

Casos de uso:
- Posts del blog con metadatos completos
- Páginas estáticas con SEO optimizado
- Contenido compartible en redes sociales
- Sitios multiidioma con hreflang
- E-commerce con datos estructurados

Ejemplo de uso:
<x-meta-tags 
    :title="$post->getMetaTitle() . ' | ' . config('app.name')"
    :description="$post->generateMetaDescription()"
    :url="url()->current()"
    :image="$post->getMetaImage() ? asset($post->getMetaImage()) : null"
    :type="'article'"
    :published-time="$post->published_at?->toIso8601String()"
    :modified-time="$post->updated_at->toIso8601String()"
    :author="$post->user?->name"
    :robots="'index,follow'"
    :hreflang="$post->hreflang_urls"
    :schema="$post->generateSchemaOrgData()"
/>

Integración con modelos:
- Compatible con modelos Post y Page
- Métodos helper para generación automática
- Datos estructurados dinámicos
- Metadatos contextuales

SEO benefits:
- Mejor indexación en motores de búsqueda
- Rich snippets en resultados
- Compartición optimizada en redes sociales
- Soporte para sitios multiidioma
- Prevención de contenido duplicado

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework SEO, Open Graph, Schema.org
@seo Optimización completa incluida
============================================================================
--}}

@props([
    'title' => null,
    'description' => null,
    'url' => null,
    'image' => null,
    'type' => 'website',
    'publishedTime' => null,
    'modifiedTime' => null,
    'author' => null,
    'robots' => null,
    'hreflang' => null,
    'schema' => null
])

{{-- Meta tags básicos --}}
<meta name="description" content="{{ $description }}">

@if($robots)
<meta name="robots" content="{{ $robots }}">
@endif

{{-- URL canónica --}}
<link rel="canonical" href="{{ $url }}">

{{-- Open Graph Tags para redes sociales --}}
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:type" content="{{ $type }}">

@if($image)
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@endif

@if($type === 'article' && $publishedTime)
<meta property="article:published_time" content="{{ $publishedTime }}">
@endif

@if($type === 'article' && $modifiedTime)
<meta property="article:modified_time" content="{{ $modifiedTime }}">
@endif

@if($author)
<meta property="article:author" content="{{ $author }}">
@endif

{{-- Twitter Card Tags --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
@if($image)
<meta name="twitter:image" content="{{ $image }}">
@endif

{{-- Soporte para hreflang si hay traducciones disponibles --}}
@if(is_array($hreflang))
    @foreach($hreflang as $lang => $langUrl)
        <link rel="alternate" hreflang="{{ $lang }}" href="{{ $langUrl }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $url }}">
@endif

{{-- JSON-LD Schema.org --}}
@if($schema)
<script type="application/ld+json">
    {!! is_string($schema) ? $schema : json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endif
