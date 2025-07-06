<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('admin.profile.information.title') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('admin.profile.information.description') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('admin.profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('admin.profile.information.name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('admin.profile.information.email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('admin.profile.information.email_unverified') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('admin.profile.information.resend_verification') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('admin.profile.information.verification_sent') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Selector de Idioma --}}
        <div>
            <x-input-label for="preferred_locale" :value="__('admin.profile.information.language')" />
            <select id="preferred_locale" name="preferred_locale" class="mt-1 block w-full border-gray-300 dark:border-gray-500 dark:bg-gray-800 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                @foreach (config('app.available_locales', []) as $locale => $name)
                    <option value="{{ $locale }}" {{ (old('preferred_locale', $user->preferred_locale ?? app()->getLocale()) == $locale) ? 'selected' : '' }}>
                        {{ __('languages.' . $locale) }}
                    </option>
                @endforeach
            </select>
             <x-input-error class="mt-2" :messages="$errors->get('preferred_locale')" />
        </div>
        {{-- Fin Campo de Selección de Idioma --}}

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('admin.common.save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('admin.profile.information.saved') }}</p>
            @endif
        </div>
    </form>
</section>
