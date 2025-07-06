<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('admin.seo.index.title') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Estadísticas generales -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="p-4 bg-indigo-100 dark:bg-indigo-900 rounded-lg">
                            <h3 class="text-lg font-medium text-indigo-800 dark:text-indigo-200">{{ __('admin.seo.index.total_posts') }}</h3>
                            <p class="text-3xl font-bold text-indigo-700 dark:text-indigo-300">{{ $totalPosts }}</p>
                        </div>
                        
                        <div class="p-4 bg-green-100 dark:bg-green-900 rounded-lg">
                            <h3 class="text-lg font-medium text-green-800 dark:text-green-200">{{ __('admin.seo.index.published_posts') }}</h3>
                            <p class="text-3xl font-bold text-green-700 dark:text-green-300">{{ $publishedPosts }}</p>
                        </div>
                        
                        <div class="p-4 bg-red-100 dark:bg-gray-700 border-4 border-red-300 dark:border-red-500 rounded-lg shadow-lg">
                            <h3 class="text-lg font-medium text-red-800 dark:text-red-500">{{ __('admin.seo.index.seo_issues') }}</h3>
                            <p class="text-3xl font-bold text-red-800 dark:text-red-500">{{ $postsWithIssues }}</p>
                        </div>
                        
                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">{{ __('admin.seo.index.sitemap') }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.seo.index.last_generation') }}: {{ file_exists(public_path('sitemap.xml')) ? date('d/m/Y H:i', filemtime(public_path('sitemap.xml'))) : __('admin.seo.index.never') }}</p>
                            </div>
                            <form action="{{ route('admin.seo.sitemap') }}" method="POST" class="ml-4">
                                @csrf
                                <x-primary-button type="submit" class="!py-1 !px-3 !text-sm">
                                    {{ __('admin.seo.index.generate') }}
                                </x-primary-button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Herramientas SEO -->
                    <div class="mb-10 bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-3">{{ __('admin.seo.index.seo_tools') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="{{ route('admin.seo.sitemap.view') }}" target="_blank" class="block p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100">{{ __('admin.seo.index.sitemap_xml') }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.seo.index.view_current_sitemap') }}</p>
                            </a>
                            
                            <a href="{{ route('admin.seo.robots.view') }}" target="_blank" class="block p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100">{{ __('admin.seo.index.robots_txt') }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.seo.index.view_robots_file') }}</p>
                            </a>
                            
                            <a href="{{ route('admin.seo.broken-links') }}" class="block p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100">{{ __('admin.seo.index.link_verification') }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.seo.index.broken_links_analysis') }}</p>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Entradas con problemas SEO -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('admin.seo.index.posts_with_seo_issues') }}</h3>
                        
                        @if(count($postSeoIssues) > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('admin.seo.index.title_column') }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('admin.seo.index.issues_column') }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('admin.seo.index.status_column') }}</th>
                                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('admin.seo.index.actions_column') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                        @foreach($postSeoIssues as $id => $issue)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ $issue['post']->title }}
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                                    <ul class="list-disc list-inside">
                                                        @foreach($issue['issues'] as $problem)
                                                            <li>{{ $problem }}</li>
                                                        @endforeach
                                                    </ul>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                    @if($issue['post']->is_published)
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200">
                                                            {{ __('admin.seo.index.published_status') }}
                                                        </span>
                                                    @else
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-200">
                                                            {{ __('admin.seo.index.draft_status') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <a href="{{ route('admin.seo.analyze', $issue['post']) }}" class="inline-block px-3 py-1.5 bg-gray-800 hover:bg-gray-900 text-white rounded text-xs font-medium uppercase mx-1 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-white">
                                                        {{ __('admin.seo.index.analyze') }}
                                                    </a>
                                                    
                                                    <a href="{{ route('admin.posts.edit', $issue['post']) }}" class="inline-block px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 border border-gray-300 rounded text-xs font-medium uppercase mx-1 dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-white dark:border-gray-500">
                                                        {{ __('admin.seo.index.edit') }}
                                                    </a>
                                                    
                                                    <a href="{{ route('blog.show', $issue['post']) }}" target="_blank" class="inline-block px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-medium uppercase mx-1">
                                                        {{ __('admin.seo.index.view') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center p-8 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-gray-600 dark:text-gray-400">{{ __('admin.seo.index.no_seo_issues') }}</p>
                            </div>
                        @endif
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
