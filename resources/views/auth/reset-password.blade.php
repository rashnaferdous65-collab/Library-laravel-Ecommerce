```php
<x-guest-layout>

    @php
        $resetToken = $request->route('token');
        $userEmail = old('email') ?? $request->email;
    @endphp

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- Hidden Reset Token --}}
        <input type="hidden" name="token" value="{{ $resetToken }}">

        {{-- Email Field --}}
        <div>
            <x-input-label for="email" :value="__('Email Address')" />

            <x-text-input
                id="email"
                type="email"
                name="email"
                class="block mt-1 w-full"
                :value="$userEmail"
                required
                autofocus
                autocomplete="username"
            />

            @if ($errors->has('email'))
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            @endif
        </div>

        {{-- New Password Field --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('New Password')" />

            <x-text-input
                id="password"
                type="password"
                name="password"
                class="block mt-1 w-full"
                required
                autocomplete="new-password"
            />

            @if ($errors->has('password'))
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            @endif
        </div>

        {{-- Confirm New Password --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />

            <x-text-input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="block mt-1 w-full"
                required
                autocomplete="new-password"
            />

            @if ($errors->has('password_confirmation'))
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            @endif
        </div>

        {{-- Submit Button --}}
        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Update Password') }}
            </x-primary-button>
        </div>

    </form>

</x-guest-layout>
```
