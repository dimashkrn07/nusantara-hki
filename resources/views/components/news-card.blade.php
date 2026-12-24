@props([
    'article',
    'compact' => false,
    'headingTag' => 'h3',
])

@if ($compact)
    <article class="group bg-surface border border-border-subtle rounded-xl p-4 shadow-sm hover:border-royal-blue/50 transition-colors duration-150 flex flex-col sm:flex-row gap-4 min-w-0">
        <a href="{{ route('news.show', $article['slug']) }}" class="sm:w-40 shrink-0 rounded-lg overflow-hidden block">
            <x-visual-placeholder
                variant="news"
                :image-path="$article['thumbnail_path'] ?? null"
                :alt="$article['title']"
                aspect="aspect-[16/10]"
            />
        </a>
        <div class="flex flex-col gap-1.5 min-w-0 flex-1">
            <p class="text-xs font-medium text-ink-subtle tabular-nums">
                {{ \App\Support\PortalDummyData::formatDateIndo($article['published_at']) }} &bull; {{ $article['author_name'] }}
            </p>
            <{{ $headingTag }} class="font-display text-base font-bold text-deep-navy leading-snug line-clamp-2 group-hover:text-royal-blue transition-colors">
                <a href="{{ route('news.show', $article['slug']) }}" class="focus-visible:outline-none focus-visible:underline">
                    {{ $article['title'] }}
                </a>
            </{{ $headingTag }}>
            <p class="text-sm text-ink-muted line-clamp-2">{{ $article['excerpt'] }}</p>
        </div>
    </article>
@else
    <article class="group bg-surface border border-border-subtle rounded-xl overflow-hidden shadow-sm hover:border-royal-blue/50 hover:shadow-md transition-all duration-150 flex flex-col h-full min-w-0">
        <a href="{{ route('news.show', $article['slug']) }}" class="block">
            <x-visual-placeholder
                variant="news"
                label="Berita Nusantara"
                :image-path="$article['thumbnail_path'] ?? null"
                :alt="$article['title']"
                aspect="aspect-[16/9]"
            />
        </a>
        <div class="p-5 flex flex-col gap-2.5 flex-1 min-w-0">
            <p class="text-xs font-medium text-ink-subtle tabular-nums">
                {{ \App\Support\PortalDummyData::formatDateIndo($article['published_at']) }} &bull; {{ $article['author_name'] }}
            </p>
            <{{ $headingTag }} class="font-display text-base font-bold text-deep-navy leading-snug line-clamp-2 group-hover:text-royal-blue transition-colors">
                <a href="{{ route('news.show', $article['slug']) }}" class="focus-visible:outline-none focus-visible:underline">
                    {{ $article['title'] }}
                </a>
            </{{ $headingTag }}>
            <p class="text-sm text-ink-muted line-clamp-3">{{ $article['excerpt'] }}</p>
            <div class="mt-auto pt-3">
                <a href="{{ route('news.show', $article['slug']) }}" class="inline-flex items-center gap-1 font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors">
                    <span>Baca Selengkapnya</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </article>
@endif
