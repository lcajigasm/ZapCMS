<x-guest-layout>
    <div class="container mx-auto p-4 md:p-8">
        {{-- Puedes añadir el título si quieres, o simplemente el contenido --}}
        {{-- <h1 class="text-3xl font-bold mb-4 dark:text-white">{{ $page->title }}</h1> --}}
        
        {{-- Ajustamos el contenedor para el contenido --}}
        <div class="prose dark:prose-invert max-w-none">
             {{-- Usamos {!! !!} para renderizar el HTML del contenido guardado con TinyMCE --}}
             {!! $page->content !!}
        </div>
    </div>
</x-guest-layout>
