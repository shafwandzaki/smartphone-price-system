@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-400" aria-label="Navigasi halaman">
        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }} &middot; {{ number_format($paginator->total(), 0, ',', '.') }} data</span>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="rounded-full bg-ink-800 px-4 py-1.5 text-slate-600">&larr; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-full bg-ink-700 px-4 py-1.5 text-slate-200 hover:bg-ink-600">&larr; Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-full bg-ink-700 px-4 py-1.5 text-slate-200 hover:bg-ink-600">Berikutnya &rarr;</a>
            @else
                <span class="rounded-full bg-ink-800 px-4 py-1.5 text-slate-600">Berikutnya &rarr;</span>
            @endif
        </div>
    </nav>
@endif