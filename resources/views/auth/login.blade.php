<x-guest-layout>
    <div class="mb-7">
        <h2 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Bienvenido de nuevo</h2>
        <p class="text-sm text-[#475569] mt-1.5">Ingresa tus credenciales para acceder a tu panel financiero.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Correo electrónico')" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nombre@empresa.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Contraseña')" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-blue-700 hover:text-blue-800 transition" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="block mt-1.5 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded-md border-slate-300 text-blue-700 shadow-xs focus:ring-blue-700" name="remember">
                <span class="ms-2 text-sm text-[#475569]">{{ __('Mantener sesión iniciada') }}</span>
            </label>
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center py-3 text-sm">
                {{ __('Iniciar Sesión') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-sm text-[#475569] pt-2">
                ¿Aún no tienes una cuenta?
                <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:text-blue-800 transition">
                    Crear cuenta gratis
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
