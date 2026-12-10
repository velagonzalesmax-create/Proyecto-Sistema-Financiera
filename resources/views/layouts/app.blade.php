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

        <!-- SweetAlert2 CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            html, body {
                font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-[#F8FAFC] text-[#0F172A] antialiased selection:bg-blue-700 selection:text-white">
        <div x-data="{ mobileMenuOpen: false, sidebarCollapsed: false }" class="min-h-screen bg-[#F8FAFC]">
            @include('layouts.navigation')

            <!-- Contenido Principal -->
            <div :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64'" class="flex flex-col min-h-screen transition-all duration-200">
                <!-- Barra Superior -->
                <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur-md border-b border-slate-200/90">
                    <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <!-- Botón Menú Móvil -->
                            <button type="button"
                                    @click="mobileMenuOpen = true"
                                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 focus:outline-none transition"
                                    aria-label="Abrir navegación">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <!-- Encabezado de Página -->
                            @isset($header)
                                <div class="truncate">
                                    {{ $header }}
                                </div>
                            @endisset
                        </div>

                        <!-- Perfil de Usuario y Cierre de Sesión Rápido -->
                        <div class="flex items-center gap-3 shrink-0">
                            @php
                                $userName = Auth::user()->name ?? 'Usuario';
                                $userInitials = collect(explode(' ', trim($userName)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                    ->implode('') ?: 'U';
                            @endphp

                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button type="button" class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-full border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 transition shadow-xs focus:outline-none">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-900 text-white text-xs font-bold tracking-wide">
                                            {{ $userInitials }}
                                        </span>
                                        <div class="hidden sm:block text-left leading-tight">
                                            <p class="text-xs font-semibold text-[#0F172A]">{{ Auth::user()->name }}</p>
                                            <p class="text-[11px] text-[#475569] truncate max-w-[140px]">{{ Auth::user()->email }}</p>
                                        </div>
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <div class="px-4 py-2.5 border-b border-slate-100">
                                        <p class="text-xs font-semibold text-[#0F172A] truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-[11px] text-[#475569] truncate">{{ Auth::user()->email }}</p>
                                    </div>

                                    <x-dropdown-link :href="route('profile.edit')">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>{{ __('Mi Perfil') }}</span>
                                    </x-dropdown-link>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                                class="text-rose-600 hover:bg-rose-50 hover:text-rose-700"
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span>{{ __('Cerrar Sesión') }}</span>
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
