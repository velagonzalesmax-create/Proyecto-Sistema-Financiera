<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg sm:text-xl text-[#0F172A] tracking-tight">
            {{ __('Pagos Recurrentes') }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="{
        showCreateForm: @json($errors->any()),
        openEditModal: false,
        editPago: { id: null, nombre: '', categoria_id: '', monto: '', frecuencia: 'mensual', fecha_vencimiento: '', dias_preaviso: 3 }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Mensajes de Estado / Alertas -->
            <x-flash-alerts />

            <!-- Encabezado de Módulo con Botón Principal -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Pagos Recurrentes</h1>
                    <p class="text-sm text-[#475569] mt-0.5">
                        Programa suscripciones, servicios y obligaciones automáticas con alertas de vencimiento.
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

            <!-- Formulario Centrado para Programar Pago Recurrente -->
            <div x-show="showCreateForm" x-transition x-cloak class="max-w-2xl mx-auto">
                <div class="p-6 sm:p-8 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)]">
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F172A]">Programar Nuevo Pago Recurrente</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Configura la frecuencia y los días de anticipación para recibir alertas.</p>
                        </div>
                        <button type="button" @click="showCreateForm = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('pagos_recurrentes.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @csrf

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Nombre del servicio o pago</label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] placeholder:text-slate-400 rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15"
                                   placeholder="Ej. Servicio de Luz, Netflix, Alquiler">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Categoría</label>
                            <select name="categoria_id" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                <option value="">Seleccione una categoría</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nombre }} ({{ strtoupper($cat->tipo) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Monto (S/)</label>
                            <input type="number" step="0.01" min="0.01" name="monto" value="{{ old('monto') }}" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] tabular-nums rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15"
                                   placeholder="0.00">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Frecuencia</label>
                            <select name="frecuencia" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                <option value="unico" {{ old('frecuencia') === 'unico' ? 'selected' : '' }}>Único</option>
                                <option value="semanal" {{ old('frecuencia') === 'semanal' ? 'selected' : '' }}>Semanal</option>
                                <option value="mensual" {{ old('frecuencia', 'mensual') === 'mensual' ? 'selected' : '' }}>Mensual</option>
                                <option value="anual" {{ old('frecuencia') === 'anual' ? 'selected' : '' }}>Anual</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Próxima Fecha de Vencimiento</label>
                            <input type="date" name="fecha_vencimiento" value="{{ old('fecha_vencimiento', date('Y-m-d')) }}" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Días de Preaviso</label>
                            <input type="number" name="dias_preaviso" value="{{ old('dias_preaviso', 3) }}" min="1" max="30" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] tabular-nums rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15"
                                   placeholder="Ej. 3">
                        </div>

                        <div class="sm:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                            <button type="button" @click="showCreateForm = false"
                                    class="px-4 py-2.5 bg-white border border-slate-200 text-[#475569] hover:text-[#0F172A] hover:bg-slate-50 font-semibold rounded-xl text-sm transition">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl shadow-sm text-sm transition">
                                Guardar Pago Recurrente
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de Pagos Recurrentes -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="text-base font-bold text-[#0F172A]">Pagos Recurrentes Programados</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Listado ordenado por próximo vencimiento</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-[#475569] self-start sm:self-auto tabular-nums">
                        {{ $pagos->count() }} {{ $pagos->count() === 1 ? 'registro' : 'registros' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left">
                        <thead>
                            <tr class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="px-5 py-3.5">Nombre</th>
                                <th class="px-5 py-3.5">Categoría</th>
                                <th class="px-5 py-3.5 text-right">Monto</th>
                                <th class="px-5 py-3.5">Frecuencia</th>
                                <th class="px-5 py-3.5">Vencimiento</th>
                                <th class="px-5 py-3.5">Preaviso</th>
                                <th class="px-5 py-3.5">Estado</th>
                                <th class="px-5 py-3.5 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-[#0F172A]">
                            @forelse($pagos as $pago)
                                @php
                                    $hoy = \Carbon\Carbon::now()->startOfDay();
                                    $vencimiento = \Carbon\Carbon::parse($pago->fecha_vencimiento)->startOfDay();
                                    $diasRestantes = (int) $hoy->diffInDays($vencimiento, false);
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-5 py-4 font-semibold text-[#0F172A] whitespace-nowrap">
                                        {{ $pago->nombre }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-[#475569]">
                                            {{ $pago->categoria->nombre ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right font-bold text-[#0F172A] tabular-nums whitespace-nowrap">
                                        S/ {{ number_format($pago->monto, 2) }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        @if($pago->frecuencia === 'unico')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                Único
                                            </span>
                                        @elseif($pago->frecuencia === 'semanal')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                                Semanal
                                            </span>
                                        @elseif($pago->frecuencia === 'anual')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Anual
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                Mensual
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-[#475569] tabular-nums whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($pago->fecha_vencimiento)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-4 text-xs text-[#475569] tabular-nums whitespace-nowrap">
                                        {{ $pago->dias_preaviso }} días antes
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @if($pago->estado === 'pagado')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Pagado
                                                </span>
                                            @elseif($diasRestantes < 0)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    ⚠️ Vencido hace {{ abs($diasRestantes) }} {{ abs($diasRestantes) == 1 ? 'día' : 'días' }}
                                                </span>
                                            @elseif($diasRestantes === 0)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                                    ¡Vence hoy!
                                                </span>
                                            @elseif($diasRestantes <= 3)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                    Vence en {{ $diasRestantes }} {{ $diasRestantes == 1 ? 'día' : 'días' }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Al día
                                                </span>
                                            @endif

                                            @if($pago->notificado && $pago->estado !== 'pagado')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200" title="Recordatorio enviado por correo">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                    Correo enviado
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <!-- Botón Marcar como Pagado -->
                                            @if($pago->estado !== 'pagado')
                                                <form action="{{ route('pagos_recurrentes.pagar', $pago->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-xs transition"
                                                        title="Registrar gasto y reprogramar ciclo">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        <span>Marcar como Pagado</span>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 text-xs text-[#475569] font-medium bg-slate-100 rounded-lg">
                                                    Completado
                                                </span>
                                            @endif

                                            <!-- Botón Editar con Modal Alpine.js -->
                                            <button
                                                type="button"
                                                @click="editPago = {
                                                    id: {{ $pago->id }},
                                                    nombre: @js($pago->nombre),
                                                    categoria_id: '{{ $pago->categoria_id }}',
                                                    monto: '{{ $pago->monto }}',
                                                    frecuencia: '{{ $pago->frecuencia }}',
                                                    fecha_vencimiento: '{{ \Carbon\Carbon::parse($pago->fecha_vencimiento)->format('Y-m-d') }}',
                                                    dias_preaviso: '{{ $pago->dias_preaviso }}'
                                                }; openEditModal = true"
                                                title="Editar pago recurrente"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[#475569] hover:text-blue-700 hover:border-blue-200 hover:bg-blue-50 text-xs font-semibold transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>Editar</span>
                                            </button>

                                            <!-- Botón Eliminar con SweetAlert2 -->
                                            <form id="form-delete-pago-{{ $pago->id }}" action="{{ route('pagos_recurrentes.destroy', $pago->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    onclick="confirmarEliminarPago({{ $pago->id }}, @js($pago->nombre), '{{ number_format($pago->monto, 2) }}')"
                                                    title="Eliminar pago recurrente"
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
                                    <td colspan="8" class="px-6 py-12 text-center text-[#475569]">
                                        <p class="font-semibold text-[#0F172A]">No hay pagos recurrentes registrados</p>
                                        <p class="text-xs text-[#475569] mt-1">Haz clic en "+ Nuevo Registro" para programar tu primer compromiso automático.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Modal Flotante para Editar Pago Recurrente (Alpine.js) -->
        <div x-show="openEditModal"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="openEditModal = false"></div>

            <!-- Contenido del Modal -->
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="relative bg-white rounded-2xl border border-slate-200/90 shadow-2xl max-w-2xl w-full p-6 sm:p-8 z-10 space-y-5" @click.away="openEditModal = false">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F172A]">Editar Pago Recurrente</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Actualiza el monto, frecuencia o fecha de vencimiento.</p>
                        </div>
                        <button @click="openEditModal = false" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form :action="'{{ url('pagos-recurrentes') }}/' + editPago.id" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @csrf
                        @method('PUT')

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Nombre</label>
                            <input type="text" name="nombre" x-model="editPago.nombre" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Categoría</label>
                            <select name="categoria_id" x-model="editPago.categoria_id" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }} ({{ strtoupper($cat->tipo) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Monto (S/)</label>
                            <input type="number" step="0.01" min="0.01" name="monto" x-model="editPago.monto" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] tabular-nums rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Frecuencia</label>
                            <select name="frecuencia" x-model="editPago.frecuencia" required
                                    class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                                <option value="unico">Único</option>
                                <option value="semanal">Semanal</option>
                                <option value="mensual">Mensual</option>
                                <option value="anual">Anual</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Fecha de Vencimiento</label>
                            <input type="date" name="fecha_vencimiento" x-model="editPago.fecha_vencimiento" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#0F172A] mb-1.5">Días de Preaviso</label>
                            <input type="number" name="dias_preaviso" x-model="editPago.dias_preaviso" min="1" max="30" required
                                   class="w-full border-slate-300 bg-white text-[#0F172A] tabular-nums rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15">
                        </div>

                        <div class="sm:col-span-2 flex justify-end gap-3 pt-3 border-t border-slate-100">
                            <button type="button" @click="openEditModal = false"
                                    class="px-4 py-2.5 bg-white border border-slate-200 text-[#475569] hover:text-[#0F172A] hover:bg-slate-50 font-semibold rounded-xl text-sm transition">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl shadow-sm text-sm transition">
                                Actualizar Pago
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de Confirmación con SweetAlert2 para Pagos Recurrentes -->
    <script>
        function confirmarEliminarPago(id, nombre, monto) {
            Swal.fire({
                title: '¿Eliminar pago recurrente?',
                html: `
                    <div class="text-left bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm space-y-2 my-2">
                        <p><strong class="text-slate-600">Nombre:</strong> <span class="font-bold text-slate-900">${nombre}</span></p>
                        <p><strong class="text-slate-600">Monto:</strong> <span class="font-bold text-slate-900 tabular-nums">S/ ${monto}</span></p>
                    </div>
                    <p class="text-xs text-rose-600 font-medium mt-3">⚠️ Se cancelará el recordatorio programado.</p>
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
                    document.getElementById('form-delete-pago-' + id).submit();
                }
            });
        }
    </script>
</x-app-layout>
