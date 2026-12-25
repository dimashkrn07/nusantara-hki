@extends('layouts.app')

@section('title', 'Profil & Layanan HKI — Pusat Inovasi & HKI Nusantara')
@section('meta_description', 'Profil, visi-misi, tugas pokok, dan alur layanan pengajuan Kekayaan Intelektual di Pusat Inovasi & HKI Nusantara.')

@section('content')
    <x-page-header
        title="Profil & Layanan HKI Nusantara"
        subtitle="Mengenal struktur kelembagaan, visi-misi, tugas pokok, serta alur layanan pendampingan Kekayaan Intelektual bagi sivitas akademika Pusat Inovasi & HKI Nusantara."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil & Layanan HKI'],
        ]"
    />

    {{-- Sambutan Lengkap Pimpinan --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-4">
                    <div class="mx-auto max-w-xs lg:max-w-sm rounded-xl overflow-hidden border border-border-subtle shadow-sm">
                        <img
                            src="{{ asset('images/pimpinan.jpg') }}"
                            alt="{{ $profile['leader_name'] }}"
                            class="aspect-[4/5] w-full rounded object-cover object-top"
                            loading="lazy"
                        />
                    </div>
                </div>
                <div class="lg:col-span-8 min-w-0">
                    <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Sambutan Pimpinan</p>
                    <h2 class="mt-2 font-display text-2xl sm:text-3xl font-bold text-deep-navy leading-snug">
                        {{ $profile['leader_name'] }}
                    </h2>
                    <p class="mt-1 text-sm font-medium text-royal-blue">{{ $profile['leader_title'] }}</p>

                    <div class="mt-5 space-y-3.5 text-sm sm:text-base text-ink-muted leading-relaxed">
                        @foreach ($profile['welcome_full'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="mt-7 grid grid-cols-3 gap-3 max-w-lg">
                        <div class="rounded-lg border border-border-subtle bg-surface px-3 py-3 text-center shadow-sm">
                            <p class="font-display text-xl font-bold text-deep-navy tabular-nums">{{ $stats['total'] }}</p>
                            <p class="mt-0.5 text-[11px] sm:text-xs text-ink-muted">Total Inovasi</p>
                        </div>
                        <div class="rounded-lg border border-border-subtle bg-surface px-3 py-3 text-center shadow-sm">
                            <p class="font-display text-xl font-bold text-deep-navy tabular-nums">{{ $studyProgramCount }}</p>
                            <p class="mt-0.5 text-[11px] sm:text-xs text-ink-muted">Program Studi</p>
                        </div>
                        <div class="rounded-lg border border-border-subtle bg-surface px-3 py-3 text-center shadow-sm">
                            <p class="font-display text-xl font-bold text-deep-navy tabular-nums">{{ $facilityCount }}</p>
                            <p class="mt-0.5 text-[11px] sm:text-xs text-ink-muted">Fasilitas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-12 lg:py-16 bg-surface border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Arah Pengembangan</p>
                <h2 class="mt-1 font-display text-2xl sm:text-3xl font-bold text-deep-navy">Visi &amp; Misi</h2>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 bg-canvas border border-border-subtle rounded-xl p-6 min-w-0">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-status-terdaftar-bg text-status-terdaftar-text">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </span>
                        <h3 class="font-display text-lg font-bold text-deep-navy">Visi Institusi</h3>
                    </div>
                    <p class="mt-4 text-sm sm:text-base text-ink-muted leading-relaxed">{{ $profile['vision'] }}</p>
                </div>

                <div class="lg:col-span-7 bg-canvas border border-border-subtle rounded-xl p-6 min-w-0">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-status-granted-bg text-status-granted-text">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 11l3 3L22 4" />
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                            </svg>
                        </span>
                        <h3 class="font-display text-lg font-bold text-deep-navy">Misi</h3>
                    </div>
                    <ul class="mt-4 space-y-3">
                        @foreach ($profile['missions'] as $mission)
                            <li class="flex items-start gap-3 text-sm text-ink-muted leading-relaxed">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-status-granted-bg text-status-granted-text font-display text-[10px] font-bold tabular-nums">
                                    {{ $loop->iteration }}
                                </span>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Tugas Pokok & Fungsi --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Fungsi Layanan</p>
                <h2 class="mt-1 font-display text-2xl sm:text-3xl font-bold text-deep-navy">Tugas Pokok &amp; Fungsi</h2>
                <p class="mt-2 text-sm text-ink-muted leading-relaxed">
                    Tiga fungsi utama Pusat Inovasi & HKI Nusantara dalam mendampingi luaran riset hingga siap dilindungi dan dihilirisasi.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($profile['duties'] as $duty)
                    <article class="bg-surface border border-border-subtle rounded-xl p-6 shadow-sm flex flex-col gap-3 min-w-0">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-deep-navy text-white">
                            @switch($duty['icon'])
                                @case('search')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                    @break
                                @case('document')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="16" x2="8" y1="13" y2="13" />
                                        <line x1="16" x2="8" y1="17" y2="17" />
                                    </svg>
                                    @break
                                @default
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M11 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" />
                                        <path d="M11 7v10" />
                                        <path d="M7 11h8" />
                                        <path d="m16 16 5 5" />
                                    </svg>
                            @endswitch
                        </span>
                        <h3 class="font-display text-base font-bold text-deep-navy leading-snug">{{ $duty['title'] }}</h3>
                        <p class="text-sm text-ink-muted leading-relaxed">{{ $duty['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Alur Layanan Pengajuan HKI --}}
    <section class="py-12 lg:py-16 bg-surface border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Panduan Prosedur</p>
                <h2 class="mt-1 font-display text-2xl sm:text-3xl font-bold text-deep-navy">Alur Layanan Pengajuan HKI</h2>
                <p class="mt-2 text-sm text-ink-muted leading-relaxed">
                    Lima tahap pendampingan berurutan dari konsultasi awal hingga sertifikat perlindungan hukum diterbitkan.
                </p>
            </div>

            <ol class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ($profile['service_flow'] as $flow)
                    <li class="relative bg-canvas border border-border-subtle rounded-xl p-5 flex flex-col gap-2 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-deep-navy text-white font-mono text-xs tabular-nums">
                                {{ $flow['step'] }}
                            </span>
                            @if (! $loop->last)
                                <svg class="hidden lg:block h-4 w-4 text-border-strong" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            @endif
                        </div>
                        <h3 class="font-display text-sm font-bold text-deep-navy leading-snug">{{ $flow['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">{{ $flow['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Tautan Terkait --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-surface border border-border-subtle rounded-xl shadow-sm p-6 sm:p-8">
                <h2 class="font-display text-xl font-bold text-deep-navy">Tautan Terkait</h2>
                <p class="mt-1.5 text-sm text-ink-muted">Telusuri program studi kontributor, fasilitas pendukung, dan katalog inovasi Nusantara.</p>
                <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <a href="{{ route('study-programs.index') }}" class="group flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-canvas px-4 py-3.5 hover:border-royal-blue/50 transition-colors">
                        <span class="font-display text-sm font-semibold text-deep-navy group-hover:text-royal-blue">Program Studi</span>
                        <svg class="h-4 w-4 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('facilities.index') }}" class="group flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-canvas px-4 py-3.5 hover:border-royal-blue/50 transition-colors">
                        <span class="font-display text-sm font-semibold text-deep-navy group-hover:text-royal-blue">Fasilitas Pendukung</span>
                        <svg class="h-4 w-4 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('innovations.index') }}" class="group flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-canvas px-4 py-3.5 hover:border-royal-blue/50 transition-colors">
                        <span class="font-display text-sm font-semibold text-deep-navy group-hover:text-royal-blue">Katalog Inovasi</span>
                        <svg class="h-4 w-4 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
