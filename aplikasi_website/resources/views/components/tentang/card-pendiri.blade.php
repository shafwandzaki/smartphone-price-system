@props(['nama', 'role', 'foto', 'keahlian' => [], 'linkedin' => '#', 'github' => '#', 'instagram' => '#'])

<div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm p-5 transition hover:border-sky-500/40">
    <div>
        <!-- Foto Profil -->
        <div class="aspect-square w-full overflow-hidden rounded-xl bg-slate-800">
            @if (file_exists(public_path($foto)))
                <img src="{{ asset($foto) }}" alt="{{ $nama }}" class="h-full w-full object-cover object-top">
            @else
                {{-- Belum ada foto: tampilkan inisial --}}
                <div class="flex h-full w-full items-center justify-center text-4xl font-bold text-sky-400">
                    {{ collect(explode(' ', $nama))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}
                </div>
            @endif
        </div>

        <!-- Nama & Role -->
        <h3 class="mt-4 text-base lg:text-lg font-bold text-white">{{ $nama }}</h3>
        <p class="mt-0.5 text-xs lg:text-sm font-medium text-sky-400">{{ $role }}</p>

        <!-- Daftar Fokus Keahlian -->
        <div class="mt-4 border-t border-slate-800/80 pt-3">
            <span class="block text-[10px] lg:text-xs font-semibold tracking-wider text-slate-500 uppercase">
                Fokus Keahlian
            </span>
            <div class="mt-2 flex flex-wrap gap-1.5">
                @foreach ($keahlian as $skill)
                    <span class="rounded-md border border-white/10 bg-white/5 px-2 py-1 text-[10px] lg:text-xs font-medium text-slate-300">
                        {{ $skill }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Ikon Sosial Media -->
    <div class="mt-5 flex items-center gap-2 pt-2">
        <a href="{{ $linkedin }}" target="_blank" aria-label="LinkedIn"
           class="flex h-7 w-7 lg:h-8 lg:w-8 p-1 items-center justify-center rounded-md border border-slate-800 bg-[#131f38] text-slate-400 transition hover:border-sky-500/40 hover:text-sky-400">
            <svg class="h-full w-full fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
        </a>
        <a href="{{ $github }}" target="_blank" aria-label="GitHub"
           class="flex h-7 w-7 lg:h-8 lg:w-8 p-1 items-center justify-center rounded-md border border-slate-800 bg-[#131f38] text-slate-400 transition hover:border-sky-500/40 hover:text-sky-400">
            <svg class="h-full w-full fill-current" viewBox="0 0 24 24"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5c.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34c-.46-1.16-1.11-1.47-1.11-1.47c-.91-.62.07-.6.07-.6c1 .07 1.53 1.03 1.53 1.03c.87 1.52 2.34 1.07 2.91.83c.09-.65.35-1.09.63-1.34c-2.22-.25-4.55-1.11-4.55-4.92c0-1.11.38-2 1.03-2.71c-.1-.25-.45-1.29.1-2.64c0 0 .84-.27 2.75 1.02c.79-.22 1.65-.33 2.5-.33c.85 0 1.71.11 2.5.33c1.91-1.29 2.75-1.02 2.75-1.02c.55 1.35.2 2.39.1 2.64c.65.71 1.03 1.6 1.03 2.71c0 3.82-2.34 4.66-4.57 4.91c.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2Z"/></svg>
        </a>
        <a href="{{ $instagram }}" target="_blank" aria-label="Instagram"
           class="flex h-7 w-7 lg:h-8 lg:w-8 p-1 items-center justify-center rounded-md border border-slate-800 bg-[#131f38] text-slate-400 transition hover:border-sky-500/40 hover:text-sky-400">
            <svg class="h-full w-full fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3Z"/></svg>
        </a>
    </div>
</div>