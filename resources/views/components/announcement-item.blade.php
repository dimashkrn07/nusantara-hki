@props([
    'announcement',
    'headingTag' => 'h3',
])

<article class="group bg-surface border border-border-subtle rounded-xl p-4 shadow-sm hover:border-royal-blue/50 transition-colors duration-150 flex flex-col gap-2 min-w-0">
    <div class="flex flex-wrap items-center gap-2 text-xs text-ink-subtle">
        <time datetime="{{ $announcement['published_at'] }}" class="tabular-nums font-medium">
            {{ \App\Support\PortalDummyData::formatDateIndo($announcement['published_at']) }}
        </time>
        @if (! empty($announcement['is_important']))
            <span class="inline-flex items-center gap-1 rounded-full bg-accent-amber-soft px-2.5 py-0.5 font-display text-[11px] font-semibold text-on-accent-amber-soft">
                <span class="h-1.5 w-1.5 rounded-full bg-accent-amber" aria-hidden="true"></span>
                Penting
            </span>
        @endif
    </div>

    <{{ $headingTag }} class="font-display text-sm sm:text-base font-semibold text-deep-navy leading-snug group-hover:text-royal-blue transition-colors">
        <a href="{{ route('announcements.show', $announcement['slug']) }}" class="focus-visible:outline-none focus-visible:underline">
            {{ $announcement['title'] }}
        </a>
    </{{ $headingTag }}>

    @if (! empty($announcement['expires_at']))
        <p class="text-xs text-ink-muted tabular-nums">
            Berlaku hingga {{ \App\Support\PortalDummyData::formatDateIndo($announcement['expires_at']) }}
        </p>
    @endif
</article>
