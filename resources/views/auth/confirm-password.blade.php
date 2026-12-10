<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Verificación de seguridad</h2>
        <p class="text-sm text-[#475569] mt-1.5">
            {{ __('Esta es un área protegida de la plataforma. Confirma tu contraseña para continuar.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Contraseña')" />
            <x-text-input id="password" class="block mt-1.5 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center py-3 text-sm">
                {{ __('Confirmar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
