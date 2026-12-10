<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'FinanControl — Gestión Financiera') }}</title>

        <!-- Google Fonts: Plus Jakarta Sans & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            html, body {
                font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            }
        </style>
    </head>
    <body class="bg-[#F8FAFC] text-[#0F172A] antialiased min-h-screen flex flex-col">
        <!-- Barra Superior -->
        <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/90 sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="/" class="inline-flex items-center gap-2.5">
                    <x-application-logo class="h-9 w-9 text-slate-900" />
                    <div>
                        <span class="block text-base font-bold tracking-tight text-[#0F172A] leading-none">FinanControl</span>
                        <span class="block text-[11px] font-medium text-[#475569] mt-0.5">Gestión Financiera</span>
                    </div>
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition">
                                Ir al Panel Principal
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 rounded-xl text-sm font-semibold text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 transition">
                                Iniciar Sesión
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition">
                                    Crear Cuenta
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <!-- Hero Principal -->
        <main class="flex-1 flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-xs font-semibold text-blue-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Suite Financiera Ejecutiva
                        </div>

                        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-[#0F172A] leading-[1.12]">
                            Domina tu flujo de caja y automatiza tus pagos recurrentes.
                        </h1>

                        <p class="text-lg text-[#475569] leading-relaxed max-w-2xl">
                            Centraliza ingresos, gastos por categoría, alertas tempranas de vencimiento y reportes PDF en una interfaz diseñada con claridad bancaria.
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                   class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition">
                                    Abrir Panel Principal
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition">
                                        Comenzar Ahora
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-[#0F172A] text-sm font-semibold shadow-sm transition">
                                    Ya tengo cuenta
                                </a>
                            @endauth
                        </div>
                    </div>

                    <!-- Tarjeta Preview Fintech -->
                    <div class="lg:col-span-5">
                        <div class="bg-slate-900 text-white rounded-2xl p-7 shadow-xl border border-slate-800 space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                                <div>
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Resumen Ejecutivo</p>
                                    <p class="text-2xl font-extrabold tabular-nums mt-1">S/ 12,480.00</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">
                                    +14.2% mensual
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700/60">
                                    <p class="text-xs text-slate-400">Ingresos</p>
                                    <p class="text-lg font-bold text-emerald-400 tabular-nums mt-1">S/ 18,900.00</p>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700/60">
                                    <p class="text-xs text-slate-400">Egresos</p>
                                    <p class="text-lg font-bold text-rose-400 tabular-nums mt-1">S/ 6,420.00</p>
                                </div>
                            </div>

                            <div class="space-y-3 pt-1">
                                <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-800/50">
                                    <span class="text-slate-200 font-medium">Servicios & Suscripciones</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-300 font-semibold">Vence en 2 días</span>
                                </div>
                                <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-800/50">
                                    <span class="text-slate-200 font-medium">Notificaciones Automáticas</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-300 font-semibold">Correo enviado</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#475569]">
                <span>&copy; {{ date('Y') }} FinanControl · Sistema de Gestión Financiera</span>
                <span>Diseñado para claridad y control financiero</span>
            </div>
        </footer>
    </body>
</html>
