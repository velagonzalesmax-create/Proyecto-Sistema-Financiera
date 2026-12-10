<section class="space-y-5">
    <header class="pb-4 border-b border-rose-100">
        <h2 class="text-lg font-bold text-rose-700">
            {{ __('Eliminar Cuenta') }}
        </h2>

        <p class="mt-1 text-sm text-[#475569]">
            {{ __('Una vez eliminada tu cuenta, todos tus movimientos, categorías y pagos recurrentes se borrarán de forma permanente.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Eliminar Cuenta') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-8">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-[#0F172A]">
                {{ __('¿Estás seguro de eliminar tu cuenta?') }}
            </h2>

            <p class="mt-2 text-sm text-[#475569]">
                {{ __('Esta acción no se puede deshacer. Ingresa tu contraseña para confirmar la eliminación permanente de tu cuenta.') }}
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="{{ __('Contraseña') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full sm:w-3/4"
                    placeholder="{{ __('Contraseña') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-100">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancelar') }}
                </x-secondary-button>

                <x-danger-button>
                    {{ __('Eliminar Cuenta') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
