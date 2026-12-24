@props([
    'label',
    'value' => 0,
    'subtitle' => null,
    'tone' => 'navy',
])

@php
    $toneClasses = match ($tone) {
        'amber' => 'bg-status-diajukan-bg text-status-diajukan-text',
        'blue' => 'bg-status-terdaftar-bg text-status-terdaftar-text',
        'green' => 'bg-status-granted-bg text-status-granted-text',
        default => 'bg-surface-muted text-deep-navy',
    };
@endphp

<article class="bg-surface border border-border-subtle rounded-xl p-4 sm:p-5 shadow-sm flex flex-col gap-2 min-w-0">
    <div class="flex items-center justify-between gap-2">
        <h2 class="font-display text-xs sm:text-sm font-semibold text-ink-muted truncate">{{ $label }}</h2>
        <span class="flex h-8 w-8 sm:h-9 sm:w-9 shrink-0 items-center justify-center rounded-lg {{ $toneClasses }}">
            @switch($tone)
                @case('amber')
                    <svg class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    @break
                @case('blue')
                    <svg class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" x2="8" y1="13" y2="13" />
                        <line x1="16" x2="8" y1="17" y2="17" />
                    </svg>
                    @break
                @case('green')
                    <svg class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    @break
                @default
                    <svg class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5" />
                        <path d="M9 18h6" />
                        <path d="M10 22h4" />
                    </svg>
            @endswitch
        </span>
    </div>
    <div>
        <p class="font-display text-2xl sm:text-3xl font-bold text-deep-navy tabular-nums leading-tight">{{ $value }}</p>
        @if ($subtitle)
            <p class="mt-0.5 text-xs text-ink-muted">{{ $subtitle }}</p>
        @endif
    </div>
</article>
