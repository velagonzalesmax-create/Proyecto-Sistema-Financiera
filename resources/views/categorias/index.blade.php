<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg sm:text-xl text-[#0F172A] tracking-tight">
            {{ __('Categorías') }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="{
        showCreateForm: @json($errors->any()),
        openEditModal: false,
        editCategoria: { id: null, nombre: '', tipo: 'gasto' }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Mensajes de Estado / Alertas -->
            <x-flash-alerts />

            <!-- Encabezado del Módulo -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Gestión de Categorías</h1>
                    <p class="text-sm text-[#475569] mt-0.5">
                        Clasifica tus ingresos y egresos para obtener reportes estadísticos precisos.
                    </p>
                </div>

                <button type="button"
                        @click="showCreateForm = !showCreateForm"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl shadow-sm transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span x-text="showCreateForm ? 'Ocultar Formulario' : '+ Nuevo Registro'">+ Nuevo Registro</span>
                </button>
            </div>

            <!-- Formulario Centrado para Crear Categoría -->
            <div x-show="showCreateForm" x-transition x-cloak class="max-w-2xl mx-auto">
                <div class="p-6 sm:p-8 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)]">
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F172A]">Nueva Categoría</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Define el nombre y si pertenece a un flujo de ingreso o gasto.</p>
                        </div>
                        <button type="button" @click="showCreateForm = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('categorias.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Nombre de la categoría</label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] placeholder:text-slate-400 rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15"
                                   placeholder="Ej. Alimentación, Sueldo, Transporte">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Tipo</label>
                            <select name="tipo" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                <option value="ingreso" {{ old('tipo') === 'ingreso' ? 'selected' : '' }}>Ingreso</option>
                                <option value="gasto" {{ old('tipo', 'gasto') === 'gasto' ? 'selected' : '' }}>Gasto</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2 flex justify-end gap-3 pt-2 border-t border-slate-100">
                            <button type="button" @click="showCreateForm = false"
                                    class="px-4 py-2.5 bg-white border border-slate-200 text-[#475569] hover:text-[#0F172A] hover:bg-slate-50 font-semibold rounded-xl text-sm transition">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-semibold text-sm shadow-sm transition">
                                Guardar Categoría
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de Categorías -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-[#0F172A]">Mis Categorías</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Categorías activas disponibles para tus transacciones y pagos recurrentes</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-[#475569] tabular-nums">
                        {{ $categorias->count() }} {{ $categorias->count() === 1 ? 'categoría' : 'categorías' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left">
                        <thead>
                            <tr class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="px-6 py-3.5">Nombre</th>
                                <th class="px-6 py-3.5">Tipo</th>
                                <th class="px-6 py-3.5 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-[#0F172A]">
                            @forelse ($categorias as $cat)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-[#0F172A] whitespace-nowrap">
                                        {{ $cat->nombre }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $cat->tipo === 'ingreso' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                            {{ ucfirst($cat->tipo) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <!-- Botón Editar -->
                                            <button
                                                type="button"
                                                @click="editCategoria = { id: {{ $cat->id }}, nombre: @js($cat->nombre), tipo: '{{ $cat->tipo }}' }; openEditModal = true"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[#475569] hover:text-blue-700 hover:border-blue-200 hover:bg-blue-50 text-xs font-semibold transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>Editar</span>
                                            </button>

                                            <!-- Botón Eliminar con SweetAlert2 -->
                                            <form id="form-delete-cat-{{ $cat->id }}" action="{{ route('categorias.destroy', $cat) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    onclick="confirmarEliminarCategoria({{ $cat->id }}, @js($cat->nombre), '{{ ucfirst($cat->tipo) }}')"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    <span>Eliminar</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-[#475569]">
                                        <p class="font-semibold text-[#0F172A]">No hay categorías registradas</p>
                                        <p class="text-xs text-[#475569] mt-1">Haz clic en "+ Nuevo Registro" para crear tu primera categoría.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Modal Flotante para Editar Categoría -->
        <div x-show="openEditModal"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="openEditModal = false"></div>

            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="relative bg-white rounded-2xl border border-slate-200/90 shadow-2xl max-w-lg w-full p-6 sm:p-8 z-10 space-y-5" @click.away="openEditModal = false">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F172A]">Editar Categoría</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Actualiza el nombre o tipo de esta categoría.</p>
                        </div>
                        <button @click="openEditModal = false" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form :action="'{{ url('categorias') }}/' + editCategoria.id" method="POST" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Nombre</label>
                            <input type="text" name="nombre" x-model="editCategoria.nombre" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Tipo</label>
                            <select name="tipo" x-model="editCategoria.tipo" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                <option value="ingreso">Ingreso</option>
                                <option value="gasto">Gasto</option>
                            </select>
                        </div>

                        <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                            <button type="button" @click="openEditModal = false"
                                    class="px-4 py-2.5 bg-white border border-slate-200 text-[#475569] hover:text-[#0F172A] hover:bg-slate-50 font-semibold rounded-xl text-sm transition">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                                Actualizar Categoría
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de Confirmación con SweetAlert2 para Categorías -->
    <script>
        function confirmarEliminarCategoria(id, nombre, tipo) {
            const isIngreso = tipo.toLowerCase() === 'ingreso';
            const colorTipo = isIngreso ? '#059669' : '#E11D48';

            Swal.fire({
                title: '¿Eliminar categoría?',
                html: `
                    <div class="text-left bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm space-y-2 my-2">
                        <p><strong class="text-slate-600">Categoría:</strong> <span class="font-bold text-slate-900">${nombre}</span></p>
                        <p><strong class="text-slate-600">Tipo:</strong> <span style="color: ${colorTipo}; font-weight: 700;">${tipo}</span></p>
                    </div>
                    <p class="text-xs text-amber-600 font-medium mt-3">⚠️ Solo se podrá eliminar si no contiene movimientos asociados.</p>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E11D48',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-cat-' + id).submit();
                }
            });
        }
    </script>
</x-app-layout>
