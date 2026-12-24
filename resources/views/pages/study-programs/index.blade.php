@extends('layouts.app')

@section('title', 'Program Studi — Pusat Inovasi & HKI Nusantara')
@section('meta_description', 'Daftar jurusan dan program studi Pusat Inovasi & HKI Nusantara yang berkontribusi menghasilkan inovasi terapan dan perlindungan HKI.')

@section('content')
    <x-page-header
        title="Program Studi Kontributor"
        subtitle="Jurusan dan program studi di Pusat Inovasi & HKI Nusantara yang aktif menghasilkan karya inovasi terapan serta luaran berpotensi Kekayaan Intelektual."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi'],
        ]"
    />

    <section class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="mb-6 text-sm text-ink-muted">
                Terdapat <span class="font-semibold text-deep-navy tabular-nums">{{ count($programs) }}</span> program studi kontributor pada katalog inovasi Nusantara.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($programs as $program)
                    <article class="bg-surface border border-border-subtle rounded-xl p-6 shadow-sm flex flex-col gap-3 min-w-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full bg-status-terdaftar-bg px-3 py-1 font-display text-xs font-semibold text-status-terdaftar-text whitespace-nowrap">
                                {{ $program['degree'] }}
                            </span>
                            <span class="text-xs font-medium text-ink-subtle truncate">{{ $program['department'] }}</span>
                        </div>

                        <h2 class="font-display text-lg font-bold text-deep-navy leading-snug">
                            {{ $program['name'] }}
                        </h2>

                        <p class="text-sm text-ink-muted leading-relaxed">
                            {{ $program['description'] }}
                        </p>

                        <div class="mt-auto pt-4 border-t border-border-subtle flex flex-wrap items-center justify-between gap-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-muted">
                                <svg class="h-4 w-4 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5" />
                                    <path d="M9 18h6" />
                                    <path d="M10 22h4" />
                                </svg>
                                <span class="tabular-nums">{{ $program['innovations_count'] }}</span> inovasi terkait
                            </span>
                            <a
                                href="{{ route('innovations.index', ['q' => $program['name']]) }}"
                                class="inline-flex items-center gap-1 font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors"
                            >
                                <span>Lihat Inovasi</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
