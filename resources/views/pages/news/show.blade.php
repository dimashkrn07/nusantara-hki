@extends('layouts.app')

@section('title', $article['title'].' — Pusat Inovasi & HKI Poliban')
@section('meta_description', \Illuminate\Support\Str::limit($article['excerpt'], 150))

@section('content')
    <x-page-header
        :title="$article['title']"
        subtitle="Berita Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('news.index')],
            ['label' => 'Detail Berita'],
        ]"
    />

    <section class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="max-w-3xl mx-auto">
                <div class="rounded-xl overflow-hidden border border-border-subtle shadow-sm">
                    <x-visual-placeholder
                        variant="news"
                        label="Berita Poliban"
                        :image-path="$article['thumbnail_path'] ?? null"
                        :alt="$article['title']"
                        aspect="aspect-[16/9]"
                    />
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs sm:text-sm text-ink-subtle">
                    <span class="inline-flex items-center gap-1.5 tabular-nums">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="4" rx="2" />
                            <path d="M16 2v4" />
                            <path d="M8 2v4" />
                            <path d="M3 10h18" />
                        </svg>
                        {{ \App\Support\PortalDummyData::formatDateIndo($article['published_at']) }}
                    </span>
                    <span class="text-border-strong" aria-hidden="true">&bull;</span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        {{ $article['author_name'] }}
                    </span>
                </div>

                <p class="mt-5 text-base sm:text-lg font-medium text-deep-navy leading-relaxed">
                    {{ $article['excerpt'] }}
                </p>

                <div class="mt-5 space-y-4 text-sm sm:text-base text-ink-muted leading-relaxed">
                    @foreach ($article['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 pt-6 border-t border-border-subtle">
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex items-center gap-2 min-h-11 px-4 py-2.5 rounded-lg bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5" />
                            <path d="m12 19-7-7 7-7" />
                        </svg>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                </div>
            </article>

            @if (count($latestNews) > 0)
                <div class="mt-14 pt-10 border-t border-border-subtle">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
                        <h2 class="font-display text-2xl font-bold text-deep-navy">Berita Lainnya</h2>
                        <a href="{{ route('news.index') }}" class="font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors whitespace-nowrap">Lihat Semua Berita</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($latestNews as $latest)
                            <x-news-card :article="$latest" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
