@props(['placeholder' => 'Buscar...', 'route' => null, 'query' => null, 'buttonText' => null])

<div class="mb-4">
    <form action="{{ $route ?? request()->url() }}" method="GET" class="flex">
        <input 
            type="text" 
            name="search"
            id="searchInput" 
            placeholder="{{ $placeholder }}"
            value="{{ $query ?? request('search') }}"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-l-md focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
        >
        <button 
            type="submit"
            class="flex items-center justify-center min-w-[80px] px-4 py-2 bg-gray-800 dark:bg-indigo-600 hover:bg-indigo-700 dark:hover:bg-indigo-700 text-white font-medium rounded-r-md border border-gray-800 dark:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <span>{{ $buttonText ?? __('buttons.search') }}</span>
        </button>
    </form>
</div>
