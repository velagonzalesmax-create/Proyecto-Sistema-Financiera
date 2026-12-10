<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Verifica tu correo</h2>
        <p class="text-sm text-[#475569] mt-1.5 leading-relaxed">
            {{ __('Gracias por registrarte. Antes de comenzar, verifica tu correo electrónico haciendo clic en el enlace que acabamos de enviarte.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 font-medium text-sm text-emerald-700">
            {{ __('Se ha enviado un nuevo enlace de verificación a tu correo electrónico.') }}
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full justify-center py-3 text-sm">
                {{ __('Reenviar correo de verificación') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-[#475569] hover:text-[#0F172A] hover:bg-slate-50 transition">
                {{ __('Cerrar Sesión') }}
            </button>
        </form>
    </div>
</x-guest-layout>
