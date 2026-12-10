<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Recuperar contraseña</h2>
        <p class="text-sm text-[#475569] mt-1.5 leading-relaxed">
            {{ __('Ingresa tu correo electrónico y te enviaremos un enlace seguro para restablecer tu contraseña.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Correo electrónico')" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nombre@empresa.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center py-3 text-sm">
                {{ __('Enviar enlace de recuperación') }}
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-[#475569]">
            <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-800 transition">
                &larr; Volver al inicio de sesión
            </a>
        </p>
    </form>
</x-guest-layout>
