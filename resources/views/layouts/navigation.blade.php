@php
    $navUserName = Auth::user()->name ?? 'Usuario';
    $navUserInitials = collect(explode(' ', trim($navUserName)))
        ->filter()
        ->take(2)
        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'U';
@endphp

<!-- Sidebar Desktop Colapsable -->
<aside :class="sidebarCollapsed ? 'w-20' : 'w-64'"
       class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:flex lg:flex-col bg-slate-900 text-white border-r border-slate-800 transition-all duration-200">
    <!-- Cabecera de Marca -->
    <div class="h-16 px-4 flex items-center justify-between border-b border-slate-800/90 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
            <x-application-logo class="h-9 w-9 shrink-0 text-white" />
            <div x-show="!sidebarCollapsed" x-transition.opacity class="truncate">
                <p class="text-sm font-bold tracking-tight text-white leading-tight">FinanControl</p>
                <p class="text-[11px] font-medium text-slate-400">Gestión Financiera</p>
            </div>
        </a>

        <button type="button"
                @click="sidebarCollapsed = !sidebarCollapsed"
                class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition focus:outline-none"
                title="Colapsar barra lateral">
            <svg class="w-4 h-4 transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
        </button>
    </div>

    <!-- Navegación Principal -->
    <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
        <p x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            Menú Principal
        </p>

        <a href="{{ route('dashboard') }}"
           title="Panel Principal"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span x-show="!sidebarCollapsed" class="truncate">{{ __('Panel Principal') }}</span>
        </a>

        <a href="{{ route('movimientos.index') }}"
           title="Movimientos"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('movimientos.*') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('movimientos.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
            </svg>
            <span x-show="!sidebarCollapsed" class="truncate">{{ __('Movimientos') }}</span>
        </a>

        <a href="{{ route('pagos_recurrentes.index') }}"
           title="Pagos Recurrentes"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ (request()->routeIs('pagos_recurrentes.*') || request()->routeIs('pagos-recurrentes.*')) ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
            <svg class="w-5 h-5 shrink-0 {{ (request()->routeIs('pagos_recurrentes.*') || request()->routeIs('pagos-recurrentes.*')) ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-show="!sidebarCollapsed" class="truncate">{{ __('Pagos Recurrentes') }}</span>
        </a>

        <a href="{{ route('categorias.index') }}"
           title="Categorías"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('categorias.*') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('categorias.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <span x-show="!sidebarCollapsed" class="truncate">{{ __('Categorías') }}</span>
        </a>

        <div class="pt-4 mt-4 border-t border-slate-800/90">
            <p x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Cuenta
            </p>
            <a href="{{ route('profile.edit') }}"
               title="Perfil"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('profile.*') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('profile.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">{{ __('Mi Perfil') }}</span>
            </a>
        </div>
    </nav>

    <!-- Pie de Sidebar con Avatar y Logout -->
    <div class="p-3 border-t border-slate-800/90 space-y-2 shrink-0">
        <div class="flex items-center gap-3 px-2 py-2 rounded-xl bg-slate-800/60" :class="sidebarCollapsed ? 'justify-center' : ''">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-700 text-white text-xs font-bold shrink-0">
                {{ $navUserInitials }}
            </span>
            <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    title="Cerrar Sesión"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-rose-300 hover:text-white hover:bg-rose-600/90 transition-all"
                    :class="sidebarCollapsed ? 'justify-center' : ''">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span x-show="!sidebarCollapsed">{{ __('Cerrar Sesión') }}</span>
            </button>
        </form>
    </div>
</aside>

<!-- Drawer Responsivo para Móvil -->
<div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileMenuOpen = false"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-in-out duration-200 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-200 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="relative flex flex-col w-72 max-w-xs h-full bg-slate-900 text-white shadow-2xl">
        <div class="h-16 px-4 flex items-center justify-between border-b border-slate-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <x-application-logo class="h-9 w-9 text-white" />
                <div>
                    <p class="text-sm font-bold text-white leading-tight">FinanControl</p>
                    <p class="text-[11px] text-slate-400">Gestión Financiera</p>
                </div>
            </a>
            <button type="button" @click="mobileMenuOpen = false" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>{{ __('Panel Principal') }}</span>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('movimientos.index')" :active="request()->routeIs('movimientos.*')">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
                <span>{{ __('Movimientos') }}</span>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('pagos_recurrentes.index')" :active="request()->routeIs('pagos_recurrentes.*') || request()->routeIs('pagos-recurrentes.*')">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ __('Pagos Recurrentes') }}</span>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span>{{ __('Categorías') }}</span>
            </x-responsive-nav-link>
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-3">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-700 text-white text-xs font-bold">
                    {{ $navUserInitials }}
                </span>
                <div class="min-w-0">
                    <div class="font-semibold text-sm text-white truncate">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>{{ __('Mi Perfil') }}</span>
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-sm font-medium text-rose-300 hover:text-white hover:bg-rose-600/90 transition">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>{{ __('Cerrar Sesión') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
