@extends('layouts.app')

@section('title', 'Berita Terbaru — Pusat Inovasi & HKI Poliban')
@section('meta_description', 'Kabar terbaru seputar inovasi terapan, perlindungan Kekayaan Intelektual, dan kegiatan Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin.')

@section('content')
    <x-page-header
        title="Berita Terbaru"
        subtitle="Ikuti kabar terkini seputar penelitian terapan, pendampingan HKI, dan kolaborasi industri Pusat Inovasi dan HKI Poliban."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]"
    />

    <section class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Form Pencarian Judul --}}
            <form method="GET" action="{{ route('news.index') }}" class="mb-8 bg-surface border border-border-subtle rounded-xl p-4 sm:p-5 shadow-sm">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1 min-w-0">
                        <label for="news-search" class="sr-only">Cari judul berita</label>
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input
                            id="news-search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari judul berita..."
                            class="w-full min-h-11 rounded-lg border border-border-subtle bg-surface pl-9 pr-3 py-2 text-sm text-ink placeholder:text-ink-subtle focus:outline-none focus:ring-2 focus:ring-royal-blue focus:border-royal-blue"
                        >
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-1.5 min-h-11 px-5 py-2 rounded-lg bg-deep-navy text-white hover:bg-royal-blue font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue focus-visible:ring-offset-2"
                        >
                            <span>Cari</span>
                        </button>
                        @if ($search !== '')
                            <a
                                href="{{ route('news.index') }}"
                                class="inline-flex items-center justify-center min-h-11 px-4 py-2 rounded-lg bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted font-display text-sm font-semibold transition-colors duration-150"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
                @if ($search !== '')
                    <p class="mt-3 text-xs text-ink-muted">
                        Hasil pencarian untuk <span class="font-semibold text-deep-navy">&ldquo;{{ $search }}&rdquo;</span>.
                    </p>
                @endif
            </form>

            <p class="mb-5 text-sm text-ink-muted">
                @if ($newsList->total() > 0)
                    Menampilkan
                    <span class="font-semibold text-deep-navy tabular-nums">{{ $newsList->firstItem() }}–{{ $newsList->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-deep-navy tabular-nums">{{ $newsList->total() }}</span>
                    berita
                @else
                    Tidak ada berita yang sesuai dengan pencarian.
                @endif
            </p>

            @if ($newsList->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($newsList as $article)
                        <x-news-card :article="$article" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $newsList->withQueryString()->links() }}
                </div>
            @else
                <x-empty-state
                    title="Berita tidak ditemukan"
                    message="Belum ada berita yang cocok dengan kata kunci tersebut. Coba gunakan kata kunci lain atau reset pencarian."
                    :reset-url="route('news.index')"
                    reset-label="Reset Pencarian"
                />
            @endif
        </div>
    </section>
@endsection
