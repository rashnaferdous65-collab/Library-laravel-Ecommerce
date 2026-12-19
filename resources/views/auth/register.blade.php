
<x-guest-layout>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        {{-- User Name --}}
        <div class="mt-4">
            <x-input-label for="name" value="Full Name" />

            <x-text-input
                id="name"
                type="text"
                name="name"
                class="block mt-1 w-full"
                :value="old('name', '')"
                autocomplete="name"
                autofocus
                required
            />

            @error('name')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- User Email --}}
        <div class="mt-4">
            <x-input-label for="email" value="Email Address" />

            <x-text-input
                id="email"
                type="email"
                name="email"
                class="block mt-1 w-full"
                :value="old('email', '')"
                autocomplete="username"
                required
            />

            @error('email')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Contact Number --}}
        <div class="mt-4">
            <x-input-label for="phone" value="Phone Number" />

            <x-text-input
                id="phone"
                type="tel"
                name="phone"
                class="block mt-1 w-full"
                :value="old('phone', '')"
                autocomplete="tel"
                required
            />

            @error('phone')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- User Address --}}
        <div class="mt-4">
            <x-input-label for="address" value="Address" />

            <x-text-input
                id="address"
                type="text"
                name="address"
                class="block mt-1 w-full"
                :value="old('address', '')"
                autocomplete="street-address"
                required
            />

            @error('address')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Create Password --}}
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                type="password"
                name="password"
                class="block mt-1 w-full"
                autocomplete="new-password"
                required
            />

            @error('password')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Verify Password --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirm Password" />

            <x-text-input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="block mt-1 w-full"
                autocomplete="new-password"
                required
            />

            @error('password_confirmation')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end mt-4">

            <a href="{{ route('login') }}"
               class="text-sm text-gray-600 underline hover:text-gray-900">
                Already registered?
            </a>

            <x-primary-button class="ms-4">
                Create Account
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>
