{{--
/**
 * Vista cookies-policy.blade.php - Página de política de cookies profesional
 * 
 * Esta vista proporciona una política de cookies completa y profesional
 * que cumple con los estándares GDPR y ofrece transparencia total sobre
 * el uso de cookies en el sitio web. Incluye información detallada,
 * gestión de consentimiento y una interfaz de usuario optimizada.
 * 
 * @package Resources\Views
 * @author Luis Cajigas
 * @version 2.0 - Production Ready
 */
--}}
<x-guest-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header con navegación de regreso --}}
            <div class="mb-8">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="/" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                Inicio
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('cookie-consent.alert_title') }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            {{-- Contenido principal --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg">
                {{-- Header de la página --}}
                <div class="px-6 py-8 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('cookie-consent.alert_title') }}</h1>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('cookie-consent.last_updated') }}: {{ now()->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    GDPR Cumplida
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Contenido de la política --}}
                <div class="px-6 py-8">
                    {{-- Índice de navegación --}}
                    <div class="mb-8 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Índice de contenidos</h3>
                        <nav class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                            <a href="#introduccion" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">1. Introducción</a>
                            <a href="#que-son-cookies" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">2. {{ __('cookie-consent.policy_what_are_cookies') }}</a>
                            <a href="#como-usamos" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">3. {{ __('cookie-consent.policy_how_we_use') }}</a>
                            <a href="#tipos-cookies" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">4. {{ __('cookie-consent.policy_types_title') }}</a>
                            <a href="#gestionar-cookies" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">5. {{ __('cookie-consent.policy_manage_title') }}</a>
                            <a href="#terceros" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">6. {{ __('cookie-consent.policy_third_party') }}</a>
                            <a href="#contacto" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">7. {{ __('cookie-consent.policy_contact') }}</a>
                        </nav>
                    </div>

                    <div class="prose prose-lg dark:prose-invert max-w-none space-y-8">
                        {{-- 1. Introducción --}}
                        <section id="introduccion">
                            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">1. Introducción</h2>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                {{ __('cookie-consent.policy_intro') }}
                            </p>
                        </section>

                        {{-- 2. Qué son las cookies --}}
                        <section id="que-son-cookies">
                            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">2. {{ __('cookie-consent.policy_what_are_cookies') }}</h2>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                {{ __('cookie-consent.policy_what_are_cookies_text') }}
                            </p>
                        </section>

                        {{-- 3. Cómo usamos las cookies --}}
                        <section id="como-usamos">
                            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">3. {{ __('cookie-consent.policy_how_we_use') }}</h2>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-4">
                                {{ __('cookie-consent.policy_how_we_use_text') }}
                            </p>
                        </section>

                        {{-- 4. Tipos de cookies --}}
                        <section id="tipos-cookies">
                            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">4. {{ __('cookie-consent.policy_types_title') }}</h2>
                            
                            <div class="space-y-6">
                                {{-- Cookies necesarias --}}
                                <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                                    <div class="flex items-center mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent.alert_necessary_title') }}</h3>
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200 ml-2">Obligatorias</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300">{{ __('cookie-consent.alert_necessary_text') }}</p>
                                </div>

                                {{-- Cookies analíticas --}}
                                <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                                    <div class="flex items-center mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent.alert_analytics_title') }}</h3>
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200 ml-2">Opcional</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300">{{ __('cookie-consent.alert_analytics_text') }}</p>
                                </div>

                                {{-- Cookies de marketing --}}
                                <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                                    <div class="flex items-center mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent.alert_marketing_title') }}</h3>
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200 ml-2">Opcional</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300">{{ __('cookie-consent.alert_marketing_text') }}</p>
                                </div>
                            </div>
                        </section>

                        {{-- 5. Gestionar cookies --}}
                        <section id="gestionar-cookies">
                            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">5. {{ __('cookie-consent.policy_manage_title') }}</h2>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-6">
                                {{ __('cookie-consent.policy_manage_text') }}
                            </p>

                            {{-- Panel de gestión de cookies --}}
                            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-indigo-900 dark:to-blue-900 rounded-lg p-6 mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('cookie-consent.manage_preferences') }}</h3>
                                
                                <button 
                                    onclick="
                                        if (document.getElementById('cookie-consent-banner')) {
                                            document.getElementById('cookie-consent-banner').style.display = 'flex';
                                        } else {
                                            document.cookie = 'laravel_cookie_consent=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                                            window.location.reload();
                                        }
                                    "
                                    class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-indigo-700 dark:hover:bg-indigo-800"
                                >
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                                    </svg>
                                    {{ __('cookie-consent.change_settings') }}
                                </button>
                            </div>

                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">{{ __('cookie-consent.policy_browser_settings') }}</h3>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                {{ __('cookie-consent.policy_browser_settings_text') }}
                            </p>
                        </section>

                        {{-- 6. Cookies de terceros --}}
                        <section id="terceros">
                            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">6. {{ __('cookie-consent.policy_third_party') }}</h2>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                {{ __('cookie-consent.policy_third_party_text') }}
                            </p>
                        </section>

                        {{-- 7. Contacto --}}
                        <section id="contacto">
                            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">7. {{ __('cookie-consent.policy_contact') }}</h2>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-4">
                                {{ __('cookie-consent.policy_contact_text') }}
                            </p>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">{{ __('cookie-consent.policy_updates') }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ __('cookie-consent.policy_updates_text') }}
                                </p>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

            {{-- Footer con información adicional --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Esta página cumple con el Reglamento General de Protección de Datos (GDPR) y las normativas de privacidad aplicables.
                </p>
            </div>
        </div>
    </div>
</x-guest-layout> 