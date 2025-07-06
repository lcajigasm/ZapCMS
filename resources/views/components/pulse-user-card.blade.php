@props(['user' => null, 'name' => null, 'extra' => null, 'avatar' => null, 'stats' => null])

@php
    // Generar avatar por defecto si no hay uno personalizado
    $displayAvatar = null;
    
    if (!isset($avatar) && $user) {
        $userName = $user->name ?? $name ?? 'Unknown';
        
        // Generar iniciales
        $nameParts = explode(' ', trim($userName));
        $initials = '';
        foreach (array_slice($nameParts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        if (!$initials) $initials = 'U';
        
        // Colores predefinidos basados en el nombre
        $colors = ['3b82f6', '10b981', 'f59e0b', 'ef4444', '8b5cf6', '06b6d4', 'f97316', 'ec4899', '84cc16', '6366f1'];
        $colorIndex = abs(crc32($userName)) % count($colors);
        $bgColor = $colors[$colorIndex];
        
        // Crear el avatar por defecto
        $displayAvatar = '<div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #' . $bgColor . ';">
            <span class="text-xs font-medium text-white">' . $initials . '</span>
        </div>';
    }
@endphp

<x-pulse::user-card 
    :user="$user" 
    :name="$name" 
    :extra="$extra" 
    :stats="$stats"
    {{ $attributes }}
>
    @if($displayAvatar)
        <x-slot:avatar>{!! $displayAvatar !!}</x-slot:avatar>
    @elseif($avatar)
        <x-slot:avatar>{{ $avatar }}</x-slot:avatar>
    @endif
</x-pulse::user-card> 