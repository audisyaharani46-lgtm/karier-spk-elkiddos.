
<x-guest-layout>

    <div>
        <h2>Selamat Datang!</h2>
        <p class="subtitle">
            Silakan masuk untuk mengakses Sistem Pendukung Keputusan KARIER.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 shadow-sm focus:ring-amber-500"
                    name="remember"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Ingat saya
                </span>
            </label>
        </div>

        <!-- Button -->
        <div class="flex items-center justify-between mt-6">

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="underline text-sm"
                >
                    Lupa password?
                </a>
            @endif

            <x-primary-button>
                Masuk
            </x-primary-button>

        </div>

    </form>

    <div class="text-center mt-6 pt-5 border-t border-gray-100">
        <p class="text-sm text-gray-600">
            Belum memiliki akun?

            <a
                href="{{ route('register') }}"
                class="font-semibold underline"
            >
                Daftar sekarang
            </a>
        </p>
    </div>

</x-guest-layout>
