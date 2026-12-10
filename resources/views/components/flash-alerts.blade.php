<!-- Notificaciones / Mensajes Flash de Sesión -->
<div class="space-y-3">
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
             class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-[0_1px_3px_rgba(15,23,42,0.06)]"
             role="alert">
            <div class="flex items-start gap-3">
                <span class="p-1.5 rounded-xl bg-emerald-100 text-emerald-700 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-emerald-900">Operación exitosa</p>
                    <p class="text-sm text-emerald-700 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
            <button type="button" @click="show = false" aria-label="Cerrar"
                    class="p-1.5 rounded-lg text-emerald-600 hover:text-emerald-900 hover:bg-emerald-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if (session('status'))
        <div x-data="{ show: true }" x-show="show" x-transition
             class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-800 shadow-[0_1px_3px_rgba(15,23,42,0.06)]"
             role="alert">
            <div class="flex items-start gap-3">
                <span class="p-1.5 rounded-xl bg-sky-100 text-sky-700 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-sky-900">Actualización</p>
                    <p class="text-sm text-sky-700 mt-0.5">{{ session('status') }}</p>
                </div>
            </div>
            <button type="button" @click="show = false" aria-label="Cerrar"
                    class="p-1.5 rounded-lg text-sky-600 hover:text-sky-900 hover:bg-sky-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition
             class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-[0_1px_3px_rgba(15,23,42,0.06)]"
             role="alert">
            <div class="flex items-start gap-3">
                <span class="p-1.5 rounded-xl bg-rose-100 text-rose-700 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-rose-900">No se pudo completar la acción</p>
                    <p class="text-sm text-rose-700 mt-0.5">{{ session('error') }}</p>
                </div>
            </div>
            <button type="button" @click="show = false" aria-label="Cerrar"
                    class="p-1.5 rounded-lg text-rose-600 hover:text-rose-900 hover:bg-rose-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-transition
             class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-[0_1px_3px_rgba(15,23,42,0.06)]"
             role="alert">
            <div class="flex items-start gap-3">
                <span class="p-1.5 rounded-xl bg-rose-100 text-rose-700 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-rose-900">Por favor corrige los siguientes campos:</p>
                    <ul class="list-disc list-inside text-xs text-rose-700 mt-1 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" @click="show = false" aria-label="Cerrar"
                    class="p-1.5 rounded-lg text-rose-600 hover:text-rose-900 hover:bg-rose-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
</div>
