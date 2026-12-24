@extends('layouts.app')

@section('title', $innovation['title'].' — Pusat Inovasi & HKI Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit($innovation['summary'], 150))

@section('content')
    {{-- Breadcrumb --}}
    <section class="bg-gradient-to-br from-deep-navy via-royal-blue to-deep-navy text-white border-b border-deep-navy/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 text-xs text-slate-300">
                    <li class="flex items-center gap-1.5">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors whitespace-nowrap">Beranda</a>
                        <svg class="h-3.5 w-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <a href="{{ route('innovations.index') }}" class="hover:text-white transition-colors whitespace-nowrap">Inovasi &amp; HKI</a>
                        <svg class="h-3.5 w-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </li>
                    <li class="min-w-0">
                        <span class="text-amber-300 font-medium line-clamp-1" aria-current="page">{{ $innovation['title'] }}</span>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                {{-- Kolom Kiri --}}
                <div class="lg:col-span-8 min-w-0">
                    <x-visual-placeholder
                        variant="innovation"
                        :label="$innovation['category']"
                        :image-path="$innovation['image_path'] ?? null"
                        :alt="$innovation['title']"
                        aspect="aspect-[16/9]"
                        class="rounded-xl overflow-hidden border border-border-subtle shadow-sm"
                    />

                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$innovation['ip_status']" />
                        <x-ip-type-tag :type="$innovation['ip_type']" />
                        <span class="inline-flex items-center rounded-md bg-surface-muted border border-border-subtle px-2.5 py-0.5 font-display text-xs font-semibold text-ink-muted tabular-nums">
                            {{ $innovation['year'] }}
                        </span>
                        <span class="text-xs font-medium text-ink-subtle">{{ $innovation['category'] }}</span>
                    </div>

                    <h1 class="mt-3 font-display text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-deep-navy leading-tight">
                        {{ $innovation['title'] }}
                    </h1>

                    <p class="mt-3 text-base text-ink-muted leading-relaxed">
                        {{ $innovation['summary'] }}
                    </p>

                    {{-- Kartu status strategis di mobile --}}
                    <div class="mt-6 lg:hidden">
                        @include('pages.innovations._metadata', ['innovation' => $innovation])
                    </div>

                    {{-- Deskripsi Terstruktur --}}
                    <div class="mt-8 space-y-5">
                        @if (! empty($innovation['description']['background']))
                            <article class="bg-surface border border-border-subtle rounded-xl p-5 sm:p-6 shadow-sm">
                                <h2 class="font-display text-lg font-bold text-deep-navy">Latar Belakang &amp; Permasalahan</h2>
                                <p class="mt-2.5 text-sm sm:text-base text-ink-muted leading-relaxed">
                                    {{ $innovation['description']['background'] }}
                                </p>
                            </article>
                        @endif

                        @if (! empty($innovation['description']['advantages']))
                            <article class="bg-surface border border-border-subtle rounded-xl p-5 sm:p-6 shadow-sm">
                                <h2 class="font-display text-lg font-bold text-deep-navy">Keunggulan Teknologi</h2>
                                <p class="mt-2.5 text-sm sm:text-base text-ink-muted leading-relaxed">
                                    {{ $innovation['description']['advantages'] }}
                                </p>
                            </article>
                        @endif

                        @if (! empty($innovation['description']['industry_potential']))
                            <article class="bg-surface border border-border-subtle rounded-xl p-5 sm:p-6 shadow-sm">
                                <h2 class="font-display text-lg font-bold text-deep-navy">Potensi Penerapan Industri</h2>
                                <p class="mt-2.5 text-sm sm:text-base text-ink-muted leading-relaxed">
                                    {{ $innovation['description']['industry_potential'] }}
                                </p>
                            </article>
                        @endif
                    </div>
                </div>

                {{-- Kolom Kanan (sticky desktop) --}}
                <div class="hidden lg:block lg:col-span-4 min-w-0">
                    <div class="lg:sticky lg:top-24">
                        @include('pages.innovations._metadata', ['innovation' => $innovation])
                    </div>
                </div>
            </div>

            {{-- Inovasi Terkait --}}
            @if (count($relatedInnovations) > 0)
                <div class="mt-14 pt-10 border-t border-border-subtle">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
                        <div>
                            <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Jelajahi Lebih Lanjut</p>
                            <h2 class="mt-1 font-display text-2xl font-bold text-deep-navy">Inovasi Terkait</h2>
                        </div>
                        <a href="{{ route('innovations.index') }}" class="font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors whitespace-nowrap">Lihat Semua Inovasi</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($relatedInnovations as $related)
                            <x-innovation-card :innovation="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
