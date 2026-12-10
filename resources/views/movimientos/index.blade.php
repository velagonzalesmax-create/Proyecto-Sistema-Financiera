<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg sm:text-xl text-[#0F172A] tracking-tight">
            {{ __('Movimientos') }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="{
        showCreateForm: @json($errors->any()),
        openModal: false,
        editMovimiento: { id: null, monto: '', tipo: 'gasto', categoria_id: '', fecha: '', descripcion: '' }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Mensajes de Estado / Alertas -->
            <x-flash-alerts />

            <!-- Encabezado del Módulo -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Movimientos Financieros</h1>
                    <p class="text-sm text-[#475569] mt-0.5">
                        Registra, filtra y exporta tu historial de ingresos y egresos en tiempo real.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('movimientos.pdf', request()->all()) }}" target="_blank"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 rounded-xl font-semibold text-xs text-rose-700 shadow-xs transition">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Exportar PDF</span>
                    </a>

                    <button type="button"
                            @click="showCreateForm = !showCreateForm"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span x-text="showCreateForm ? 'Ocultar Formulario' : '+ Nuevo Registro'">+ Nuevo Registro</span>
                    </button>
                </div>
            </div>

            <!-- Formulario Centrado de Nuevo Movimiento -->
            <div x-show="showCreateForm" x-transition x-cloak class="max-w-2xl mx-auto">
                <div class="p-6 sm:p-8 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)]">
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F172A]">Registrar Nuevo Movimiento</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Ingresa el detalle de tu ingreso o gasto para actualizar tu balance.</p>
                        </div>
                        <button type="button" @click="showCreateForm = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('movimientos.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Monto (S/)</label>
                            <input type="number" step="0.01" name="monto" value="{{ old('monto') }}" required
                                   placeholder="0.00"
                                   class="w-full border-slate-300 bg-white text-[#0F172A] tabular-nums rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Tipo de operación</label>
                            <select name="tipo"
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                <option value="gasto" {{ old('tipo', 'gasto') === 'gasto' ? 'selected' : '' }}>Gasto (Egreso)</option>
                                <option value="ingreso" {{ old('tipo') === 'ingreso' ? 'selected' : '' }}>Ingreso</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Categoría</label>
                            <select name="categoria_id"
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nombre }} ({{ strtoupper($cat->tipo) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Fecha</label>
                            <input type="date" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Descripción</label>
                            <input type="text" name="descripcion" value="{{ old('descripcion') }}"
                                   placeholder="Ej. Compra de supermercado, Pago de honorarios"
                                   class="w-full border-slate-300 bg-white text-[#0F172A] placeholder:text-slate-400 rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div class="sm:col-span-2 flex justify-end gap-3 pt-2 border-t border-slate-100">
                            <button type="button" @click="showCreateForm = false"
                                    class="px-4 py-2.5 bg-white border border-slate-200 text-[#475569] hover:text-[#0F172A] hover:bg-slate-50 font-semibold rounded-xl text-sm transition">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                                Guardar Movimiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Barra de Filtros -->
            <div class="p-6 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)]">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wider">Filtros de Búsqueda</h3>
                </div>

                <form action="{{ route('movimientos.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-[#475569] mb-1.5">Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}"
                               class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2 px-3 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#475569] mb-1.5">Fecha Fin</label>
                        <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}"
                               class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2 px-3 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#475569] mb-1.5">Categoría</label>
                        <select name="categoria_id"
                                class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2 px-3 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nombre }} ({{ strtoupper($cat->tipo) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#475569] mb-1.5">Tipo</label>
                        <select name="tipo"
                                class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2 px-3 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                            <option value="">Todos los tipos</option>
                            <option value="ingreso" {{ request('tipo') === 'ingreso' ? 'selected' : '' }}>Ingreso</option>
                            <option value="gasto" {{ request('tipo') === 'gasto' ? 'selected' : '' }}>Gasto</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-xs transition shadow-xs">
                            Filtrar
                        </button>
                        <a href="{{ route('movimientos.index') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-[#475569] font-semibold rounded-xl text-xs transition"
                           title="Limpiar filtros">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabla de Historial -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-[#0F172A]">Historial de Transacciones</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Detalle cronológico de ingresos y gastos registrados</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-[#475569] tabular-nums">
                        {{ $movimientos->total() }} {{ $movimientos->total() === 1 ? 'movimiento' : 'movimientos' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80">
                        <thead>
                            <tr class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="px-6 py-3.5 text-left">Fecha</th>
                                <th class="px-6 py-3.5 text-left">Categoría</th>
                                <th class="px-6 py-3.5 text-left">Tipo</th>
                                <th class="px-6 py-3.5 text-left">Descripción</th>
                                <th class="px-6 py-3.5 text-right">Monto</th>
                                <th class="px-6 py-3.5 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($movimientos as $mov)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 text-[#475569] tabular-nums whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($mov->fecha)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-[#0F172A]">
                                            {{ $mov->categoria->nombre ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($mov->tipo === 'ingreso')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Ingreso
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                Gasto
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-[#475569] max-w-xs truncate">
                                        {{ $mov->descripcion ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold tabular-nums whitespace-nowrap {{ $mov->tipo === 'ingreso' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $mov->tipo === 'ingreso' ? '+' : '-' }} S/ {{ number_format($mov->monto, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <!-- Botón Editar -->
                                            <button
                                                type="button"
                                                @click="editMovimiento = { id: {{ $mov->id }}, monto: '{{ $mov->monto }}', tipo: '{{ $mov->tipo }}', categoria_id: '{{ $mov->categoria_id }}', fecha: '{{ $mov->fecha }}', descripcion: @js($mov->descripcion ?? '') }; openModal = true"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[#475569] hover:text-blue-700 hover:border-blue-200 hover:bg-blue-50 text-xs font-semibold transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>Editar</span>
                                            </button>

                                            <!-- Botón Eliminar con SweetAlert2 -->
                                            <form id="form-delete-mov-{{ $mov->id }}" action="{{ route('movimientos.destroy', $mov) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    onclick="confirmarEliminarMovimiento({{ $mov->id }}, '{{ ucfirst($mov->tipo) }}', '{{ number_format($mov->monto, 2) }}', @js($mov->categoria->nombre ?? 'Sin categoría'))"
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
                                    <td colspan="6" class="px-6 py-12 text-center text-[#475569]">
                                        <p class="font-semibold text-[#0F172A]">No hay registros aún</p>
                                        <p class="text-xs text-[#475569] mt-1">Ajusta los filtros o crea un nuevo movimiento financiero.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                @if($movimientos->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $movimientos->links() }}
                    </div>
                @endif
            </div>

        </div>

        <!-- Modal Flotante para Editar Movimiento (Alpine.js) -->
        <div x-show="openModal"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="openModal = false"></div>

            <!-- Contenido del Modal -->
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="relative bg-white rounded-2xl border border-slate-200/90 shadow-2xl max-w-2xl w-full p-6 sm:p-8 z-10 space-y-5" @click.away="openModal = false">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F172A]">Editar Movimiento</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Modifica los valores de la transacción seleccionada.</p>
                        </div>
                        <button @click="openModal = false" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form :action="'{{ url('movimientos') }}/' + editMovimiento.id" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Monto (S/)</label>
                            <input type="number" step="0.01" name="monto" x-model="editMovimiento.monto" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] tabular-nums rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Tipo</label>
                            <select name="tipo" x-model="editMovimiento.tipo" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                <option value="gasto">Gasto</option>
                                <option value="ingreso">Ingreso</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Categoría</label>
                            <select name="categoria_id" x-model="editMovimiento.categoria_id" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }} ({{ strtoupper($cat->tipo) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Fecha</label>
                            <input type="date" name="fecha" x-model="editMovimiento.fecha" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Descripción</label>
                            <input type="text" name="descripcion" x-model="editMovimiento.descripcion" placeholder="Ej: Compra de supermercado"
                                   class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div class="sm:col-span-2 flex justify-end gap-3 pt-3 border-t border-slate-100">
                            <button type="button" @click="openModal = false"
                                    class="px-4 py-2.5 bg-white border border-slate-200 text-[#475569] hover:text-[#0F172A] hover:bg-slate-50 font-semibold rounded-xl text-sm transition">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                                Actualizar Movimiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- Script de Confirmación con SweetAlert2 para Movimientos -->
    <script>
        function confirmarEliminarMovimiento(id, tipo, monto, categoria) {
            const isIngreso = tipo.toLowerCase() === 'ingreso';
            const colorTipo = isIngreso ? '#059669' : '#E11D48';

            Swal.fire({
                title: '¿Confirmar eliminación?',
                html: `
                    <div class="text-left bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm space-y-2 my-2">
                        <p><strong class="text-slate-600">Tipo:</strong> <span style="color: ${colorTipo}; font-weight: 700;">${tipo}</span></p>
                        <p><strong class="text-slate-600">Categoría:</strong> <span class="font-semibold text-slate-900">${categoria}</span></p>
                        <p><strong class="text-slate-600">Monto:</strong> <span class="font-bold text-slate-900 tabular-nums">S/ ${monto}</span></p>
                    </div>
                    <p class="text-xs text-rose-600 font-medium mt-3">⚠️ Esta acción eliminará el registro y afectará tu balance financiero actual.</p>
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
                    document.getElementById('form-delete-mov-' + id).submit();
                }
            });
        }
    </script>
</x-app-layout>
