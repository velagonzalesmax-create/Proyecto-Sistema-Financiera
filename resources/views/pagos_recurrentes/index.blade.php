<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Pagos Recurrentes') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ openEditModal: false, editPago: { id: null, nombre: '', categoria_id: '', monto: '', frecuencia: 'mensual', fecha_vencimiento: '', dias_preaviso: 3 } }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Mensajes de Estado / Alertas -->
            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('status'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Formulario para Programar Pago Recurrente -->
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Programar Nuevo Pago Recurrente</h3>
                <form action="{{ route('pagos_recurrentes.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                        <input type="text" name="nombre" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ej. Servicio de Luz, Netflix, Alquiler">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                        <select name="categoria_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione una categoría</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nombre }} ({{ strtoupper($cat->tipo) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Monto (S/)</label>
                        <input type="number" step="0.01" min="0.01" name="monto" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="0.00">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Frecuencia</label>
                        <select name="frecuencia" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="unico">Único</option>
                            <option value="semanal">Semanal</option>
                            <option value="mensual" selected>Mensual</option>
                            <option value="anual">Anual</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Próxima Fecha de Vencimiento</label>
                        <input type="date" name="fecha_vencimiento" value="{{ date('Y-m-d') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Días de Preaviso</label>
                        <input type="number" name="dias_preaviso" value="3" min="1" max="30" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ej. 3">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3 pt-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 shadow-sm text-sm">
                            Programar Pago Recurrente
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabla de Pagos Recurrentes -->
            <div class="p-6 bg-white shadow sm:rounded-lg overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Pagos Recurrentes Programados</h3>
                <table class="min-w-full divide-y divide-gray-200 text-left">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-semibold text-gray-600 uppercase">
                            <th class="p-3">Nombre</th>
                            <th class="p-3">Categoría</th>
                            <th class="p-3">Monto</th>
                            <th class="p-3">Frecuencia</th>
                            <th class="p-3">Vencimiento</th>
                            <th class="p-3">Preaviso</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                        @forelse($pagos as $pago)
                            @php
                                $hoy = \Carbon\Carbon::now()->startOfDay();
                                $vencimiento = \Carbon\Carbon::parse($pago->fecha_vencimiento)->startOfDay();
                                $diasRestantes = (int) $hoy->diffInDays($vencimiento, false);
                            @endphp
                            <tr>
                                <td class="p-3 font-medium text-gray-900">{{ $pago->nombre }}</td>
                                <td class="p-3">{{ $pago->categoria->nombre ?? '-' }}</td>
                                <td class="p-3 font-bold text-gray-800">S/ {{ number_format($pago->monto, 2) }}</td>
                                <td class="p-3">
                                    @if($pago->frecuencia === 'unico')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 border border-purple-200">
                                            Único
                                        </span>
                                    @elseif($pago->frecuencia === 'semanal')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
                                            Semanal
                                        </span>
                                    @elseif($pago->frecuencia === 'anual')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            Anual
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                            Mensual
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($pago->fecha_vencimiento)->format('d/m/Y') }}</td>
                                <td class="p-3">{{ $pago->dias_preaviso }} días antes</td>
                                <td class="p-3">
                                    @if($pago->estado === 'pagado')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                                            ✅ Pagado
                                        </span>
                                    @elseif($diasRestantes < 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-200">
                                            ⚠️ Vencido hace {{ abs($diasRestantes) }} {{ abs($diasRestantes) == 1 ? 'día' : 'días' }}
                                        </span>
                                    @elseif($diasRestantes === 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800 border border-orange-200 animate-pulse">
                                            ¡Vence hoy!
                                        </span>
                                    @elseif($diasRestantes <= 3)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                            Vence en {{ $diasRestantes }} {{ $diasRestantes == 1 ? 'día' : 'días' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                                            Al día
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-right space-x-2 whitespace-nowrap">
                                    <!-- Botón Marcar como Pagado -->
                                    @if($pago->estado !== 'pagado')
                                        <form action="{{ route('pagos_recurrentes.pagar', $pago->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button 
                                                type="submit" 
                                                class="inline-flex items-center px-2.5 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded shadow-sm transition ease-in-out duration-150"
                                                title="Registrar gasto y reprogramar ciclo">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Marcar como Pagado
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 text-xs text-gray-500 font-medium bg-gray-100 rounded">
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
                                        class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">
                                        Editar
                                    </button>

                                    <!-- Botón Eliminar con SweetAlert2 -->
                                    <form id="form-delete-pago-{{ $pago->id }}" action="{{ route('pagos_recurrentes.destroy', $pago->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="button" 
                                            onclick="confirmarEliminarPago({{ $pago->id }}, @js($pago->nombre), '{{ number_format($pago->monto, 2) }}')" 
                                            class="text-red-600 hover:text-red-900 font-medium text-xs">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-4 text-center text-gray-500">No hay pagos recurrentes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Modal Flotante para Editar Pago Recurrente (Alpine.js) -->
        <div x-show="openEditModal" 
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto" 
             style="display: none;">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="openEditModal = false"></div>

            <!-- Contenido del Modal -->
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="relative bg-white rounded-lg shadow-xl max-w-lg w-full p-6 z-10 space-y-4" @click.away="openEditModal = false">
                    <div class="flex justify-between items-center border-b pb-3">
                        <h3 class="text-lg font-bold text-gray-800">Editar Pago Recurrente</h3>
                        <button @click="openEditModal = false" type="button" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                    </div>

                    <form :action="'{{ url('pagos-recurrentes') }}/' + editPago.id" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        @method('PUT')

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                            <input type="text" name="nombre" x-model="editPago.nombre" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                            <select name="categoria_id" x-model="editPago.categoria_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }} ({{ strtoupper($cat->tipo) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Monto (S/)</label>
                            <input type="number" step="0.01" min="0.01" name="monto" x-model="editPago.monto" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Frecuencia</label>
                            <select name="frecuencia" x-model="editPago.frecuencia" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="unico">Único</option>
                                <option value="semanal">Semanal</option>
                                <option value="mensual">Mensual</option>
                                <option value="anual">Anual</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Vencimiento</label>
                            <input type="date" name="fecha_vencimiento" x-model="editPago.fecha_vencimiento" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Días de Preaviso</label>
                            <input type="number" name="dias_preaviso" x-model="editPago.dias_preaviso" min="1" max="30" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="sm:col-span-2 flex justify-end space-x-3 pt-2">
                            <button type="button" @click="openEditModal = false" class="px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-md hover:bg-gray-300 text-sm">
                                Cancelar
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 text-sm">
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
                    <div class="text-left bg-gray-50 p-4 rounded-lg border border-gray-200 text-sm space-y-2 my-2">
                        <p><strong class="text-gray-700">Nombre:</strong> <span class="font-bold text-gray-900">${nombre}</span></p>
                        <p><strong class="text-gray-700">Monto:</strong> <span class="font-bold text-gray-900">S/ ${monto}</span></p>
                    </div>
                    <p class="text-xs text-red-500 font-medium mt-3">⚠️ Se cancelará el recordatorio programado.</p>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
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
