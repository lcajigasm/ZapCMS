<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">
        {{ __('auth.password_setup_title') }}
    </h2>
    
    <div class="mb-6 text-sm text-gray-600 dark:text-gray-400">
        {{ __('auth.set_password_info') }}
    </div>

    @if (session('status'))
        <x-success-alert :message="session('status')" class="mb-4" />
    @endif
    
    @if (session('error'))
        <x-error-alert :message="session('error')" class="mb-4" />
    @endif

    <form method="POST" action="{{ route('password.set.store') }}">
        @csrf

        <!-- Token -->
        <input type="hidden" name="token" value="{{ $token }}">

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('users.form.email_label')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $email ?? '')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('users.form.password_label')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                {{ __('auth.password_requirements') }}
            </p>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('users.form.password_confirmation_label')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                {{ __('auth.back_to_login') }}
            </a>
            
            <x-primary-button>
                {{ __('auth.set_password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
