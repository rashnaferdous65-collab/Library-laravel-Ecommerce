<x-guest-layout>
    <div class="mb-5 text-sm text-gray-600 leading-relaxed">
        {{ __('Welcome! Please verify your email address using the
        verification link sent to your inbox. If you have not received
        the email, you can request a new verification link below.') }}
    </div>

    @switch(session('status'))
        @case('verification-link-sent')
            <div class="mb-4 rounded-md bg-green-50 p-3 text-sm font-medium text-green-700">
                {{ __('A fresh verification link has been sent to your email address.') }}
            </div>
            @break

        @default
            <div class="mb-4 text-sm text-gray-500">
                {{ __('Please check your inbox and spam folder.') }}
            </div>
    @endswitch

    <div class="mt-6 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                {{ __('Resend Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="text-sm text-gray-600 underline hover:text-red-600
                       focus:outline-none focus:ring-2 focus:ring-indigo-500
                       focus:ring-offset-2 rounded-md">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
