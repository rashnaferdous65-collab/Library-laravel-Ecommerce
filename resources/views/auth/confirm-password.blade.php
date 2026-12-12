
<x-guest-layout>

    @php
        $passwordError = $errors->get('password');
    @endphp

    <div class="mb-4 text-sm text-gray-600">
        {{ __('For security purposes, please enter your password to access this protected section.') }}
    </div>

    <form action="{{ route('password.confirm') }}" method="POST">

        @csrf

        <div class="space-y-2">

            <x-input-label
                for="password"
                :value="__('Enter Your Password')"
            />

            <x-text-input
                id="password"
                type="password"
                name="password"
                class="block w-full mt-1"
                autocomplete="current-password"
                required
            />

            @if (!empty($passwordError))
                <x-input-error
                    :messages="$passwordError"
                    class="mt-2"
                />
            @endif

        </div>

        <div class="flex justify-end mt-4">

            <x-primary-button>
                {{ __('Verify Password') }}
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>

