@props([
    'innovation',
    'headingTag' => 'h3',
])

<article class="group bg-surface border border-border-subtle rounded-xl overflow-hidden shadow-sm hover:border-royal-blue/60 hover:shadow-md transition-all duration-150 flex flex-col h-full min-w-0">
    <a href="{{ route('innovations.show', $innovation['slug']) }}" class="block relative focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-royal-blue">
        <x-visual-placeholder
            variant="innovation"
            :label="$innovation['category']"
            :image-path="$innovation['image_path'] ?? null"
            :alt="$innovation['title']"
            aspect="aspect-[16/9]"
        />
        <div class="absolute top-3 right-3">
            <x-status-badge :status="$innovation['ip_status']" />
        </div>
    </a>

    <div class="p-5 flex flex-col flex-1 gap-3 min-w-0">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-ip-type-tag :type="$innovation['ip_type']" />
            <span class="font-display text-xs font-semibold text-ink-subtle tabular-nums">{{ $innovation['year'] }}</span>
        </div>

        <{{ $headingTag }} class="font-display text-base font-bold text-deep-navy leading-snug line-clamp-2 group-hover:text-royal-blue transition-colors">
            <a href="{{ route('innovations.show', $innovation['slug']) }}" class="focus-visible:outline-none focus-visible:underline">
                {{ $innovation['title'] }}
            </a>
        </{{ $headingTag }}>

        <p class="text-sm text-ink-muted line-clamp-2">{{ $innovation['summary'] }}</p>

        <div class="mt-auto pt-3 border-t border-border-subtle flex flex-col gap-1.5 text-xs text-ink-muted">
            <p class="flex items-start gap-1.5 min-w-0">
                <svg class="h-3.5 w-3.5 mt-0.5 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span class="truncate">{{ $innovation['inventors'] }}</span>
            </p>
            <div class="flex items-center justify-between gap-2 min-w-0">
                <span class="truncate text-ink-subtle">{{ $innovation['study_program_name'] }}</span>
                <span class="font-mono text-[11px] text-deep-navy bg-surface-muted px-2 py-0.5 rounded shrink-0 tabular-nums">
                    {{ $innovation['registration_number'] ?? 'Belum terbit' }}
                </span>
            </div>
        </div>
    </div>
</article>
