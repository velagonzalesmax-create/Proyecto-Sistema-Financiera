<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2.5">
            <h2 class="font-bold text-lg sm:text-xl text-[#0F172A] tracking-tight">
                {{ __('Panel Principal') }}
            </h2>
            <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                Resumen Ejecutivo
            </span>
        </div>
    </x-slot>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-flash-alerts />

            <!-- Encabezado de Bienvenida y Acciones Rápidas -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">
                        Hola, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-sm text-[#475569] mt-0.5">
                        Visualiza el estado de tu flujo de caja, categorías de gasto y próximos vencimientos.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('pagos-recurrentes.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-[#0F172A] text-xs font-semibold hover:bg-slate-50 hover:border-slate-300 shadow-xs transition">
                        <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pagos Recurrentes</span>
                    </a>
                    <a href="{{ route('movimientos.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Nuevo Movimiento</span>
                    </a>
                </div>
            </div>

            <!-- 1. Tarjetas Superiores (KPIs) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- KPI: Total Ingresos -->
                <div class="p-6 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Total Ingresos</p>
                            <p class="text-2xl lg:text-3xl font-extrabold text-[#0F172A] tabular-nums mt-2 tracking-tight">
                                S/ {{ number_format($ingresos ?? 0, 2) }}
                            </p>
                        </div>
                        <div class="p-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-2xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        @if(($diffIngresos ?? 0) >= 0)
                            <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full tabular-nums">
                                &uarr; +{{ number_format($diffIngresos ?? 0, 1) }}%
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full tabular-nums">
                                &darr; {{ number_format($diffIngresos ?? 0, 1) }}%
                            </span>
                        @endif
                        <span class="text-[#475569] font-medium">vs. mes anterior</span>
                    </div>
                </div>

                <!-- KPI: Total Gastos -->
                <div class="p-6 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Total Gastos</p>
                            <p class="text-2xl lg:text-3xl font-extrabold text-[#0F172A] tabular-nums mt-2 tracking-tight">
                                S/ {{ number_format($gastos ?? 0, 2) }}
                            </p>
                        </div>
                        <div class="p-3 bg-rose-50 text-rose-700 border border-rose-200 rounded-2xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        @if(($diffGastos ?? 0) > 0)
                            <span class="inline-flex items-center gap-1 font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full tabular-nums">
                                &uarr; +{{ number_format($diffGastos ?? 0, 1) }}%
                            </span>
                        @elseif(($diffGastos ?? 0) < 0)
                            <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full tabular-nums">
                                &darr; {{ number_format($diffGastos ?? 0, 1) }}%
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 font-semibold text-slate-600 bg-slate-100 border border-slate-200 px-2.5 py-0.5 rounded-full tabular-nums">
                                0.0%
                            </span>
                        @endif
                        <span class="text-[#475569] font-medium">vs. mes anterior</span>
                    </div>
                </div>

                <!-- KPI: Balance Total -->
                <div class="p-6 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Balance Neto</p>
                            <p class="text-2xl lg:text-3xl font-extrabold tabular-nums mt-2 tracking-tight {{ ($balance ?? 0) >= 0 ? 'text-blue-700' : 'text-rose-700' }}">
                                S/ {{ number_format($balance ?? 0, 2) }}
                            </p>
                        </div>
                        <div class="p-3 bg-sky-50 text-blue-700 border border-sky-200 rounded-2xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        @if(($diffBalance ?? 0) >= 0)
                            <span class="inline-flex items-center gap-1 font-semibold text-sky-700 bg-sky-50 border border-sky-200 px-2.5 py-0.5 rounded-full tabular-nums">
                                &uarr; +{{ number_format($diffBalance ?? 0, 1) }}%
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full tabular-nums">
                                &darr; {{ number_format($diffBalance ?? 0, 1) }}%
                            </span>
                        @endif
                        <span class="text-[#475569] font-medium">vs. mes anterior</span>
                    </div>
                </div>
            </div>

            <!-- 2. Resumen de Pagos Recurrentes -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="p-2.5 rounded-xl bg-slate-900 text-white shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-[#0F172A]">Resumen de Pagos Recurrentes</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Control de vencimientos y compromisos financieros activos</p>
                        </div>
                    </div>

                    <a href="{{ route('pagos-recurrentes.index') }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                        <span>Gestionar Pagos</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <!-- Tarjeta 1: Pagos Vencidos -->
                    <div class="p-5 rounded-2xl bg-rose-50/60 border border-rose-200/80 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-rose-700 uppercase tracking-wider">Pagos Vencidos</p>
                            <p class="text-2xl font-extrabold text-rose-700 tabular-nums mt-1.5">{{ $pagosVencidos ?? 0 }}</p>
                            <p class="text-xs text-rose-600/80 mt-0.5">Vencimiento anterior a hoy</p>
                        </div>
                        <div class="p-3 bg-white rounded-xl text-rose-600 border border-rose-200/70 shadow-xs shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Tarjeta 2: Próximos a Vencer -->
                    <div class="p-5 rounded-2xl bg-amber-50/70 border border-amber-200/80 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-amber-700 uppercase tracking-wider">Próximos a Vencer</p>
                            <p class="text-2xl font-extrabold text-amber-700 tabular-nums mt-1.5">{{ $pagosPorVencer ?? 0 }}</p>
                            <p class="text-xs text-amber-700/80 mt-0.5">En los próximos 7 días</p>
                        </div>
                        <div class="p-3 bg-white rounded-xl text-amber-600 border border-amber-200/70 shadow-xs shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Tarjeta 3: Total Recurrente Mensual -->
                    <div class="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Compromiso Recurrente</p>
                            <p class="text-2xl font-extrabold text-emerald-700 tabular-nums mt-1.5">S/ {{ number_format($totalRecurrenteMes ?? 0, 2) }}</p>
                            <p class="text-xs text-emerald-700/80 mt-0.5">Total compromisos activos</p>
                        </div>
                        <div class="p-3 bg-white rounded-xl text-emerald-600 border border-emerald-200/70 shadow-xs shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Gráficos Estadísticos con Chart.js (2 Columnas) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Gráfico de Gastos por Categoría (Donut) -->
                <div class="p-6 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-5 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-[#0F172A]">Gastos por Categoría</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Distribución porcentual de tus egresos</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-[#475569]">
                            Distribución
                        </span>
                    </div>
                    <div class="relative h-80 w-full flex justify-center items-center">
                        <canvas id="chartCategorias"></canvas>
                    </div>
                </div>

                <!-- Gráfico Comparativo Ingresos vs Gastos (Barras) -->
                <div class="p-6 bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-5 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-[#0F172A]">Comparativa: Ingresos vs. Gastos</h3>
                            <p class="text-xs text-[#475569] mt-0.5">Relación global entre ingresos y egresos registrados</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                            Flujo Global
                        </span>
                    </div>
                    <div class="relative h-80 w-full flex justify-center items-center">
                        <canvas id="chartComparativa"></canvas>
                    </div>
                </div>
            </div>

            <!-- 4. Últimos Movimientos -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-[0_1px_3px_rgba(15,23,42,0.06)] overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-[#0F172A]">Últimas Transacciones</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Historial de las 5 operaciones más recientes</p>
                    </div>
                    <a href="{{ route('movimientos.index') }}"
                       class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:text-blue-800 transition">
                        <span>Ver historial completo</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80">
                        <thead>
                            <tr class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="px-6 py-3.5 text-left">Fecha</th>
                                <th class="px-6 py-3.5 text-left">Categoría</th>
                                <th class="px-6 py-3.5 text-left">Descripción</th>
                                <th class="px-6 py-3.5 text-right">Monto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($ultimosMovimientos ?? [] as $mov)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 text-[#475569] whitespace-nowrap tabular-nums">
                                        {{ \Carbon\Carbon::parse($mov->fecha)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-[#0F172A]">
                                            {{ $mov->categoria->nombre ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-[#475569] max-w-xs truncate">
                                        {{ $mov->descripcion ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold tabular-nums whitespace-nowrap {{ $mov->tipo === 'ingreso' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $mov->tipo === 'ingreso' ? '+' : '-' }} S/ {{ number_format($mov->monto, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-sm text-[#475569] text-center">
                                        No hay movimientos recientes registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Inicialización de Gráficos JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Gráfico Donut de Gastos por Categoría
            const catNombres = @js($catNombres ?? []);
            const catMontos = @js($catMontos ?? []);

            const ctxCat = document.getElementById('chartCategorias').getContext('2d');
            new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: catNombres.length > 0 ? catNombres : ['Sin datos'],
                    datasets: [{
                        data: catMontos.length > 0 ? catMontos : [1],
                        backgroundColor: [
                            '#0F172A', '#1D4ED8', '#10B981', '#F59E0B', '#F43F5E',
                            '#0EA5E9', '#6366F1', '#14B8A6', '#84CC16', '#64748B'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 16,
                                color: '#475569',
                                font: {
                                    family: "'Plus Jakarta Sans', 'Inter', sans-serif",
                                    size: 11,
                                    weight: '600'
                                }
                            }
                        }
                    },
                    cutout: '68%'
                }
            });

            // 2. Gráfico de Barras Ingresos vs Gastos
            const totalIngresos = {{ $ingresos ?? 0 }};
            const totalGastos = {{ $gastos ?? 0 }};

            const ctxComp = document.getElementById('chartComparativa').getContext('2d');
            new Chart(ctxComp, {
                type: 'bar',
                data: {
                    labels: ['Ingresos', 'Gastos'],
                    datasets: [{
                        label: 'Monto Total (S/)',
                        data: [totalIngresos, totalGastos],
                        backgroundColor: ['#059669', '#E11D48'],
                        borderRadius: 10,
                        maxBarThickness: 64,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#F1F5F9'
                            },
                            ticks: {
                                color: '#475569',
                                callback: function(value) {
                                    return 'S/ ' + value.toLocaleString();
                                },
                                font: {
                                    family: "'Plus Jakarta Sans', 'Inter', sans-serif",
                                    size: 11
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#0F172A',
                                font: {
                                    family: "'Plus Jakarta Sans', 'Inter', sans-serif",
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
