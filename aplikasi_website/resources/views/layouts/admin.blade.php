<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0C1322]"
      x-data="{ sidebar: false }"
      x-effect="document.body.classList.toggle('overflow-hidden', sidebar)"
      @keydown.escape.window="sidebar = false"
      @resize.window="if (window.innerWidth >= 768) sidebar = false">

    <div class="flex min-h-screen">

        {{-- Sidebar (di layar kecil: geser masuk lewat tombol menu) --}}
        <aside id="sidebar"
               class="fixed inset-y-0 left-0 z-40 w-64 overflow-y-auto border-r border-white/5 bg-[#0C1322] transition-transform duration-200 ease-out md:sticky md:top-0 md:h-screen md:translate-x-0"
               :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
            <x-sidebar />
        </aside>

        {{-- Overlay (hanya mobile) --}}
        <div x-show="sidebar" x-cloak x-transition.opacity
             @click="sidebar = false"
             class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm md:hidden"
             aria-hidden="true"></div>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-white/5 bg-[#0C1322]/50 px-4 backdrop-blur sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button"
                            class="rounded-md p-1.5 border border-white/10 md:hidden"
                            @click="sidebar = true"
                            aria-controls="sidebar"
                            :aria-expanded="sidebar.toString()"
                            aria-label="Buka menu">
                        <x-icon name="menu" class="text-white" />
                    </button>
                    <h1 class="text-base font-semibold text-white">@yield('title', 'Dasbor')</h1>
                </div>

                <div class="flex items-center gap-4 text-sm">
                    <span class="hidden text-slate-400 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-1.5 text-xs font-semibold text-slate-200 hover:bg-red-700">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 md:p-6">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>