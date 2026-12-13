@props(['layouts.app'])

@php
    $menus = [
        ['label' => 'Beranda',  'route' => 'pages.beranda'],
        ['label' => 'Tentang',  'route' => 'pages.tentang'],
        ['label' => 'Prediksi', 'route' => 'prediksi.create'],
    ];

    $linkBase   = 'block px-4 py-2.5 rounded-xl transition-all duration-200 text-sm font-medium';
    $linkActive = 'bg-white/5 backdrop-blur-md text-white font-medium';
    $linkIdle   = 'text-gray-400 hover:bg-white/5 hover:text-white';
@endphp

<nav
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 10"
    @scroll.window="scrolled = window.scrollY > 10"
    class="sticky top-0 z-50 flex items-center justify-between px-8 py-4">

    {{-- Background (berubah saat di-scroll) --}}
    <div
        x-cloak
        :class="scrolled
            ? 'bg-white/5 backdrop-blur-lg border-white/5'
            : 'bg-transparent backdrop-blur-none border-transparent'"
        class="absolute inset-0 -z-10 border-b transition-colors duration-300"></div>

    {{-- Logo --}}
    <a href="{{ route('pages.beranda') }}" class="flex items-center gap-4">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-8 h-8 text-blue-500">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
        </svg>
        <h2 class="text-lg md:text-2xl font-semibold text-white">{{ config('app.name') }}</h2>
    </a>

    {{-- Menu desktop --}}
    <div class="hidden md:flex items-center gap-1">
        @foreach ($menus as $menu)
            <a href="{{ route($menu['route']) }}"
               class="{{ $linkBase }} {{ request()->routeIs($menu['route']) ? $linkActive : $linkIdle }}">
                {{ $menu['label'] }}
            </a>
        @endforeach
    </div>

    {{-- Tombol hamburger (mobile) --}}
    <button @click="open = !open" aria-label="Buka menu" class="md:hidden text-white focus:outline-none">
        <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg x-show="open" x-cloak class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    {{-- Menu mobile (dropdown) --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="open = false"
        class="md:hidden absolute top-full left-0 w-full bg-white/5 backdrop-blur-lg border-white/5 px-3 py-4 space-y-1">
        @foreach ($menus as $menu)
            <a href="{{ route($menu['route']) }}"
               @click="open = false"
               class="{{ $linkBase }} {{ request()->routeIs($menu['route']) ? $linkActive : $linkIdle }}">
                {{ $menu['label'] }}
            </a>
        @endforeach
    </div>
</nav>