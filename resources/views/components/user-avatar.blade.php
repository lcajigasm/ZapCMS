@props([
    'user', 
    'size' => 'md',
    'class' => ''
])

@php
    $sizeClasses = [
        'xs' => 'h-6 w-6',
        'sm' => 'h-8 w-8', 
        'md' => 'h-10 w-10',
        'lg' => 'h-12 w-12',
        'xl' => 'h-16 w-16',
        '2xl' => 'h-20 w-20'
    ];
    
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
    
    // Valores por defecto si $user es null
    $avatarUrl = $user?->getAvatarUrl() ?? null;
    $userName = $user?->name ?? 'Usuario';
@endphp

@if($user && $avatarUrl)
    <img src="{{ $avatarUrl }}" 
         alt="{{ $userName }}" 
         title="{{ $userName }}"
         {{ $attributes->merge([
             'class' => "object-cover rounded-full border border-gray-200 dark:border-gray-600 {$sizeClass} {$class}"
         ]) }}>
@else
    {{-- Avatar por defecto cuando no hay usuario --}}
    <div {{ $attributes->merge([
        'class' => "bg-gray-300 dark:bg-gray-600 rounded-full border border-gray-200 dark:border-gray-600 flex items-center justify-center {$sizeClass} {$class}"
    ]) }}>
        <svg class="w-1/2 h-1/2 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
        </svg>
    </div>
@endif 