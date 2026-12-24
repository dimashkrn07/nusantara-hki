@extends('layouts.app')

@section('title', $announcement['title'].' — Pusat Inovasi & HKI Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit(implode(' ', $announcement['body']), 150))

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
                        <a href="{{ route('announcements.index') }}" class="hover:text-white transition-colors whitespace-nowrap">Pengumuman</a>
                        <svg class="h-3.5 w-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </li>
                    <li class="min-w-0">
                        <span class="text-amber-300 font-medium line-clamp-1" aria-current="page">{{ $announcement['title'] }}</span>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-8 lg:py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="bg-surface border border-border-subtle rounded-xl shadow-sm p-5 sm:p-8 lg:p-10">
                <div class="flex flex-wrap items-center gap-2">
                    @if (! empty($announcement['is_important']))
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-accent-amber-soft px-3 py-1 font-display text-xs font-semibold text-on-accent-amber-soft">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent-amber" aria-hidden="true"></span>
                            Penting
                        </span>
                    @endif
                    <span class="inline-flex items-center rounded-full bg-status-terdaftar-bg px-3 py-1 font-display text-xs font-semibold text-status-terdaftar-text">
                        Pengumuman Resmi
                    </span>
                </div>

                <h1 class="mt-4 font-display text-2xl sm:text-3xl font-bold tracking-tight text-deep-navy leading-snug">
                    {{ $announcement['title'] }}
                </h1>

                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs sm:text-sm text-ink-subtle">
                    <span class="inline-flex items-center gap-1.5 tabular-nums">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="4" rx="2" />
                            <path d="M16 2v4" />
                            <path d="M8 2v4" />
                            <path d="M3 10h18" />
                        </svg>
                        Diterbitkan {{ \App\Support\PortalDummyData::formatDateIndo($announcement['published_at']) }}
                    </span>
                    @if (! empty($announcement['expires_at']))
                        <span class="inline-flex items-center gap-1.5 tabular-nums">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            Berlaku hingga {{ \App\Support\PortalDummyData::formatDateIndo($announcement['expires_at']) }}
                        </span>
                    @endif
                </div>

                <div class="mt-6 pt-6 border-t border-border-subtle space-y-4 text-sm sm:text-base text-ink-muted leading-relaxed">
                    @foreach ($announcement['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </article>

            <div class="mt-6">
                <a
                    href="{{ route('announcements.index') }}"
                    class="inline-flex items-center gap-2 min-h-11 px-4 py-2.5 rounded-lg bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5" />
                        <path d="m12 19-7-7 7-7" />
                    </svg>
                    <span>Kembali ke Daftar Pengumuman</span>
                </a>
            </div>
        </div>
    </section>
@endsection
