@props([
    'title' => 'Data tidak ditemukan',
    'message' => 'Tidak ada hasil yang sesuai dengan kata kunci atau filter yang dipilih.',
    'resetUrl' => null,
    'resetLabel' => 'Reset Filter',
])

<div class="bg-surface border border-border-subtle rounded-xl p-8 sm:p-12 text-center shadow-sm">
    <span class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-surface-muted text-ink-subtle">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
        </svg>
    </span>
    <h2 class="font-display text-lg font-bold text-deep-navy">{{ $title }}</h2>
    <p class="mt-1.5 text-sm text-ink-muted max-w-md mx-auto">{{ $message }}</p>
    @if ($resetUrl)
        <div class="mt-5">
            <a href="{{ $resetUrl }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-deep-navy text-white font-display text-sm font-semibold hover:bg-royal-blue transition-colors">
                {{ $resetLabel }}
            </a>
        </div>
    @endif
</div>
