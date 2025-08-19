<!-- resources/views/vendor/filament/auth/login.blade.php -->

<x-filament::layouts.base>
    <div class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900">
        <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="text-center">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('BSPS UNISZA Sign in') }}</h1>
            </div>

            <form method="POST" action="{{ route('filament.auth.login') }}">
                @csrf

                <div class="space-y-4">
                    <x-filament::forms::field-wrapper id="email" statePath="email" required>
                        <x-filament::forms::label>{{ __('Email Address') }}</x-filament::forms::label>
                        <x-filament::forms::input name="email" type="email" required autofocus />
                    </x-filament::forms::field-wrapper>

                    <x-filament::forms::field-wrapper id="password" statePath="password" required>
                        <x-filament::forms::label>{{ __('Password') }}</x-filament::forms::label>
                        <x-filament::forms::input name="password" type="password" required />
                    </x-filament::forms::field-wrapper>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="form-checkbox" />
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember Me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-blue-600 hover:underline dark:text-blue-400" href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        @endif
                    </div>

                    <div>
                        <x-filament::button type="submit" class="w-full">
                            {{ __('Sign in') }}
                        </x-filament::button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-filament::layouts.base>
