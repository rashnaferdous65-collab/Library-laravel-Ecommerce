
<x-guest-layout>

    <!-- Login Session Message -->
    @php
        $loginStatus = session()->get('status');
        $emailValue = old('email', '');
        $emailErrors = $errors->get('email');
        $passwordErrors = $errors->get('password');
        $forgotPasswordAvailable = Route::has('password.request');
    @endphp

    <x-auth-session-status
        class="mb-4"
        :status="$loginStatus"
    />

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <!-- Email Field -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="block mt-1 w-full"
                :value="$emailValue"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error
                :messages="$emailErrors"
                class="mt-2"
            />
        </div>

        <!-- Password Field -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input
                id="password"
                name="password"
                type="password"
                class="block mt-1 w-full"
                required
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$passwordErrors"
                class="mt-2"
            />
        </div>

        <!-- Remember Login -->
        <div class="mt-4">
            @php
                $rememberChecked = old('remember') ? 'checked' : '';
            @endphp

            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    {{ $rememberChecked }}
                >

                <span class="ms-2 text-sm text-gray-600">
                    {{ __('Remember me') }}
                </span>
            </label>
        </div>

        <!-- Login Actions -->
        <div class="flex items-center justify-end mt-4">

            @if ($forgotPasswordAvailable)
                <a
                    href="{{ route('password.request') }}"
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>
