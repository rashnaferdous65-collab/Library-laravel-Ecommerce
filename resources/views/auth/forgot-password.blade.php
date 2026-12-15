
@php
    $email = old('email', '');
    $statusMessage = session('status');
    $emailErrors = $errors->get('email');
@endphp

<x-guest-layout>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? Enter your registered email address. We will send you a password reset link to create a new password.') }}
    </div>

    @if ($statusMessage)
        <x-auth-session-status
            class="mb-4"
            :status="$statusMessage"
        />
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <div>
            <x-input-label
                for="email"
                :value="__('Email Address')"
            />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="block mt-1 w-full"
                :value="$email"
                required
                autofocus
                autocomplete="username"
            />

            @if (count($emailErrors) > 0)
                <x-input-error
                    :messages="$emailErrors"
                    class="mt-2"
                />
            @endif
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Send Reset Link') }}
            </x-primary-button>
        </div>

    </form>

</x-guest-layout>

