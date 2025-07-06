@props(['message'])

<div {{ $attributes->merge(['class' => 'mb-4 bg-green-100 dark:bg-green-900 border-l-4 border-green-500 dark:border-green-400 text-green-700 dark:text-green-100 p-4 rounded-sm shadow-md']) }} role="alert">
    <p>{{ $message }}</p>
</div>
