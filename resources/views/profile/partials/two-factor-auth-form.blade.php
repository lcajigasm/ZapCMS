<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('admin.profile.two_factor.title') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            {{ __('admin.profile.two_factor.description') }}
        </p>
    </header>

    <div class="mt-5">
        @if (auth()->user()->google2fa_enabled)
            <div class="mb-4 text-sm text-green-600 dark:text-green-400">
                {{ __('admin.profile.two_factor.enabled') }}
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('2fa.showDisableForm') }}">
                    <x-danger-button>
                        {{ __('admin.profile.two_factor.disable') }}
                    </x-danger-button>
                </a>
                
                @if(auth()->user()->is_admin && auth()->user()->google2fa_enabled)
                <a href="{{ route('2fa.debug') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                    </svg>
                    {{ __('admin.profile.two_factor.diagnostic') }}
                </a>
                @endif
            </div>
        @else
            <div class="mb-4 text-sm text-gray-600 dark:text-gray-300">
                {{ __('admin.profile.two_factor.disabled') }}
            </div>

            <div class="mt-4">
                <a href="{{ route('2fa.setup') }}">
                    <x-primary-button>
                        {{ __('admin.profile.two_factor.setup') }}
                    </x-primary-button>
                </a>
            </div>
        @endif
    </div>
</section>
