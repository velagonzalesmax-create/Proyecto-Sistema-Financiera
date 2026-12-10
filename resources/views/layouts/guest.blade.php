<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Gestión Financiera') }}</title>

        <!-- Google Fonts: Plus Jakarta Sans & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            html, body {
                font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            }
        </style>
    </head>
    <body class="bg-white text-[#0F172A] antialiased selection:bg-blue-700 selection:text-white">
        <div class="min-h-screen flex flex-col lg:flex-row">
            <!-- Panel Izquierdo Corporativo Oscuro (Split Screen en Desktop) -->
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-900 text-white flex-col justify-between p-12 xl:p-16">
                <!-- Gradiente Sutil y Acentos Geométricos -->
                <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950"></div>
                <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-blue-600/15 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl"></div>

                <!-- Marca Superior -->
                <div class="relative z-10 flex items-center gap-3">
                    <a href="/" class="inline-flex items-center gap-3 group">
                        <x-application-logo class="h-11 w-11 text-white" />
                        <div>
                            <span class="block text-lg font-bold tracking-tight text-white">FinanControl</span>
                            <span class="block text-xs font-medium text-slate-400">Plataforma de Gestión Financiera</span>
                        </div>
                    </a>
                </div>

                <!-- Propuesta de Valor -->
                <div class="relative z-10 max-w-lg space-y-8 my-auto py-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-medium text-sky-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Control Financiero Inteligente
                    </div>

                    <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight leading-tight text-white">
                        Tu patrimonio, flujo de caja y pagos recurrentes en un solo lugar.
                    </h1>

                    <p class="text-base text-slate-300 leading-relaxed">
                        Diseñado con precisión financiera para visualizar tus ingresos, controlar egresos por categoría y recibir alertas automáticas antes de cada vencimiento.
                    </p>

                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-3.5">
                            <span class="p-2 rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/20 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white">Analítica en Tiempo Real</p>
                                <p class="text-xs text-slate-400 mt-0.5">Comparativas mensuales y distribución visual de gastos.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="p-2 rounded-xl bg-blue-500/15 text-sky-300 border border-blue-500/20 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white">Ciclos Automáticos de Pago</p>
                                <p class="text-xs text-slate-400 mt-0.5">Reprogramación semanal, mensual y anual con avisos por correo.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="p-2 rounded-xl bg-amber-500/15 text-amber-300 border border-amber-500/20 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white">Reportes Ejecutivos PDF</p>
                                <p class="text-xs text-slate-400 mt-0.5">Exporta historiales filtrados listos para auditoría personal.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pie Corporativo -->
                <div class="relative z-10 flex items-center justify-between text-xs text-slate-400 border-t border-white/10 pt-6">
                    <span>&copy; {{ date('Y') }} FinanControl</span>
                    <span>Seguridad &bull; Precisión &bull; Control</span>
                </div>
            </div>

            <!-- Panel Derecho Blanco con Formulario Minimalista -->
            <div class="w-full lg:w-1/2 flex-1 flex flex-col justify-center items-center bg-[#F8FAFC] lg:bg-white px-6 py-10 sm:px-12">
                <!-- Cabecera Móvil -->
                <div class="lg:hidden mb-8 text-center">
                    <a href="/" class="inline-flex items-center gap-2.5">
                        <x-application-logo class="h-10 w-10 text-slate-900" />
                        <span class="text-xl font-bold tracking-tight text-[#0F172A]">FinanControl</span>
                    </a>
                </div>

                <div class="w-full max-w-md bg-white lg:bg-transparent p-7 sm:p-8 lg:p-0 rounded-2xl lg:rounded-none border border-slate-200/90 lg:border-0 shadow-[0_1px_3px_rgba(15,23,42,0.06)] lg:shadow-none">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
