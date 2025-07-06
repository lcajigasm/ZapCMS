@props(['message'])

<div {{ $attributes->merge(['class' => 'mb-4 bg-red-100 dark:bg-red-900 border-l-4 border-red-500 dark:border-red-400 text-red-700 dark:text-red-100 p-4 rounded-sm shadow-md']) }} role="alert">
    <p>{{ $message }}</p>
</div>
