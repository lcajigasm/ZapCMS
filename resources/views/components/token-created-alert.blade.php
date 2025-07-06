@props(['token'])

<div {{ $attributes->merge(['class' => 'mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded dark:bg-green-900/20 dark:border-green-600 dark:text-green-200']) }}>
    <p class="font-bold">{{ __('api.tokens.created_successfully') }}</p>
    <p>{{ __('api.tokens.save_token_warning') }}</p>
    <div class="mt-2 p-2 bg-gray-100 dark:bg-gray-700 rounded font-mono text-sm break-all select-all">
        {{ $token }}
    </div>
</div>
