@extends('layouts.app')

@section('title', 'Beranda — Pusat Inovasi & HKI Nusantara')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-deep-navy via-royal-blue to-deep-navy text-white">
        <div class="pointer-events-none absolute inset-0 opacity-15" aria-hidden="true">
            <svg class="h-full w-full" viewBox="0 0 1200 420" preserveAspectRatio="xMidYMid slice" fill="none">
                <circle cx="1040" cy="80" r="220" stroke="currentColor" stroke-width="1.5" />
                <circle cx="140" cy="380" r="190" stroke="currentColor" stroke-width="1.2" />
                <path d="M0 320 L260 210 L520 285 L800 150 L1040 220 L1200 170" stroke="currentColor" stroke-width="1.2" />
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <div class="max-w-3xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 font-display text-xs font-semibold tracking-wide text-amber-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-300" aria-hidden="true"></span>
                    Pusat Inovasi & HKI Nusantara
                </p>
                <h1 class="mt-5 font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                    Mendorong Inovasi Terapan dan Perlindungan HKI Nusantara
                </h1>
                <p class="mt-5 text-sm sm:text-base lg:text-lg text-slate-200 leading-relaxed max-w-2xl">
                    {{ $profile['welcome_short'] }}
                </p>
                <div class="mt-7 flex flex-col sm:flex-row gap-3">
                    <a
                        href="{{ route('innovations.index') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-11 px-5 py-2.5 rounded-lg bg-accent-amber hover:bg-accent-amber-hover text-white font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-200 focus-visible:ring-offset-2 focus-visible:ring-offset-deep-navy"
                    >
                        <span>Jelajahi Katalog Inovasi</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                    <a
                        href="{{ route('profile') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-11 px-5 py-2.5 rounded-lg bg-white/10 border border-white/25 text-white hover:bg-white/15 font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-royal-blue"
                    >
                        <span>Profil &amp; Layanan HKI</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 Kartu KPI --}}
    <section aria-label="Statistik inovasi dan status HKI" class="relative z-10 -mt-8 sm:-mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
                <x-kpi-card label="Total Inovasi" :value="$stats['total']" :subtitle="'Termasuk '.$stats['draft'].' Draft dan '.$stats['ditolak'].' Ditolak'" tone="navy" />
                <x-kpi-card label="Diajukan" :value="$stats['diajukan']" subtitle="Dalam proses pengajuan" tone="amber" />
                <x-kpi-card label="Terdaftar" :value="$stats['terdaftar']" subtitle="Telah tercatat resmi" tone="blue" />
                <x-kpi-card label="Granted" :value="$stats['granted']" subtitle="Sertifikat diterbitkan" tone="green" />
            </div>
        </div>
    </section>

    {{-- Sambutan Kepala Pusat --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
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
                    <p class="mt-4 text-sm sm:text-base text-ink-muted leading-relaxed">
                        {{ $profile['welcome_leader'] }}
                    </p>
                    <div class="mt-6">
                        <a
                            href="{{ route('profile') }}"
                            class="inline-flex items-center gap-1.5 font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors duration-150"
                        >
                            <span>Baca profil dan layanan lengkap</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Inovasi Unggulan --}}
    <section class="py-12 lg:py-16 bg-surface border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                <div>
                    <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Katalog Pilihan</p>
                    <h2 class="mt-1 font-display text-2xl sm:text-3xl font-bold text-deep-navy">Inovasi Unggulan</h2>
                    <p class="mt-2 text-sm text-ink-muted max-w-2xl">
                        Karya riset terapan unggulan sivitas akademika Nusantara yang telah melalui pendampingan Sentra HKI.
                    </p>
                </div>
                <a
                    href="{{ route('innovations.index') }}"
                    class="inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-lg bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted font-display text-sm font-semibold transition-colors duration-150 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
                >
                    <span>Lihat Semua Inovasi</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredInnovations as $innovation)
                    <x-innovation-card :innovation="$innovation" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Ringkasan Visi & Misi --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-surface border border-border-subtle rounded-xl shadow-sm p-6 sm:p-8 lg:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <div class="lg:col-span-5 min-w-0">
                        <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Arah Institusi</p>
                        <h2 class="mt-1 font-display text-2xl font-bold text-deep-navy">Visi &amp; Misi</h2>
                        <h3 class="mt-5 font-display text-sm font-semibold text-deep-navy">Visi</h3>
                        <p class="mt-2 text-sm text-ink-muted leading-relaxed">{{ $profile['vision'] }}</p>
                        <a
                            href="{{ route('profile') }}"
                            class="mt-5 inline-flex items-center gap-1.5 font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors duration-150"
                        >
                            <span>Selengkapnya</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    <div class="lg:col-span-7 min-w-0">
                        <h3 class="font-display text-sm font-semibold text-deep-navy">Misi</h3>
                        <ul class="mt-3 space-y-3">
                            @foreach (array_slice($profile['missions'], 0, 3) as $mission)
                                <li class="flex items-start gap-3 text-sm text-ink-muted leading-relaxed">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-status-granted-bg text-status-granted-text">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12 4 4L19 6" />
                                        </svg>
                                    </span>
                                    <span>{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru & Pengumuman Terbaru --}}
    <section class="py-12 lg:py-16 bg-surface border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
                <div class="lg:col-span-7 min-w-0">
                    <div class="flex items-end justify-between gap-4 mb-5">
                        <div>
                            <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Informasi Terkini</p>
                            <h2 class="mt-1 font-display text-2xl font-bold text-deep-navy">Berita Terbaru</h2>
                        </div>
                        <a href="{{ route('news.index') }}" class="font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors whitespace-nowrap">Semua Berita</a>
                    </div>
                    <div class="space-y-4">
                        @foreach ($latestNews as $article)
                            <x-news-card :article="$article" :compact="true" heading-tag="h3" />
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5 min-w-0">
                    <div class="flex items-end justify-between gap-4 mb-5">
                        <div>
                            <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Pemberitahuan Resmi</p>
                            <h2 class="mt-1 font-display text-2xl font-bold text-deep-navy">Pengumuman Terbaru</h2>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors whitespace-nowrap">Arsip</a>
                    </div>
                    <div class="space-y-3">
                        @foreach ($latestAnnouncements as $announcement)
                            <x-announcement-item :announcement="$announcement" heading-tag="h3" />
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Strip Program Studi & Fasilitas --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-surface border border-border-subtle rounded-xl shadow-sm p-6 flex flex-col gap-4 min-w-0">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-status-terdaftar-bg text-status-terdaftar-text">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                                <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                            </svg>
                        </span>
                        <h2 class="font-display text-lg font-bold text-deep-navy">Program Studi Kontributor</h2>
                    </div>
                    <ul class="space-y-2.5 text-sm">
                        @foreach ($studyProgramsPreview as $program)
                            <li class="flex items-center justify-between gap-3 border-b border-border-subtle pb-2.5 last:border-0 last:pb-0">
                                <span class="text-ink-muted min-w-0 truncate">{{ $program['name'] }}</span>
                                <span class="inline-flex shrink-0 items-center rounded-md bg-surface-muted px-2 py-0.5 font-display text-[11px] font-semibold text-royal-blue">{{ $program['degree'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a
                        href="{{ route('study-programs.index') }}"
                        class="mt-auto inline-flex items-center gap-1.5 font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors"
                    >
                        <span>Lihat Semua Program Studi</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="bg-surface border border-border-subtle rounded-xl shadow-sm p-6 flex flex-col gap-4 min-w-0">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent-amber-soft text-on-accent-amber-soft">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 21h18" />
                                <path d="M5 21V7l8-4v18" />
                                <path d="M19 21V11l-6-4" />
                            </svg>
                        </span>
                        <h2 class="font-display text-lg font-bold text-deep-navy">Fasilitas &amp; Sentra HKI</h2>
                    </div>
                    <ul class="space-y-2.5 text-sm">
                        @foreach ($facilitiesPreview as $facility)
                            <li class="flex items-start justify-between gap-3 border-b border-border-subtle pb-2.5 last:border-0 last:pb-0">
                                <span class="text-ink-muted min-w-0">{{ $facility['name'] }}</span>
                                <span class="shrink-0 text-xs font-medium text-ink-subtle">{{ $facility['category'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a
                        href="{{ route('facilities.index') }}"
                        class="mt-auto inline-flex items-center gap-1.5 font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors"
                    >
                        <span>Lihat Semua Fasilitas</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
