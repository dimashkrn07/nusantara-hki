@extends('layouts.app')

@section('title', 'Fasilitas — Pusat Inovasi & HKI Nusantara')
@section('meta_description', 'Fasilitas pendukung inovasi dan layanan Kekayaan Intelektual di Pusat Inovasi & HKI Nusantara, mulai dari Sentra HKI hingga laboratorium riset dan inkubator bisnis.')

@section('content')
    <x-page-header
        title="Fasilitas Pendukung Inovasi & HKI"
        subtitle="Sarana dan prasarana yang tersedia di Pusat Inovasi & HKI Nusantara untuk mendukung penelitian terapan, pendampingan HKI, purwarupa, dan hilirisasi."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <section class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="mb-6 text-sm text-ink-muted">
                Tersedia <span class="font-semibold text-deep-navy tabular-nums">{{ count($facilities) }}</span> fasilitas unggulan untuk mendukung ekosistem inovasi kampus.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($facilities as $facility)
                    <article class="bg-surface border border-border-subtle rounded-xl overflow-hidden shadow-sm hover:border-royal-blue/50 transition-colors duration-150 flex flex-col h-full min-w-0">
                        <x-visual-placeholder
                            variant="facility"
                            :label="$facility['category']"
                            :image-path="$facility['image_path'] ?? null"
                            :alt="$facility['name']"
                            aspect="aspect-[16/9]"
                        />

                        <div class="p-5 flex flex-col gap-2.5 flex-1 min-w-0">
                            <span class="inline-flex self-start items-center rounded-md bg-surface-muted border border-border-subtle px-2.5 py-0.5 font-display text-xs font-semibold text-royal-blue">
                                {{ $facility['category'] }}
                            </span>

                            <h2 class="font-display text-base font-bold text-deep-navy leading-snug">
                                {{ $facility['name'] }}
                            </h2>

                            <p class="inline-flex items-start gap-1.5 text-xs font-medium text-ink-subtle">
                                <svg class="h-4 w-4 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <span>{{ $facility['location'] }}</span>
                            </p>

                            <p class="text-sm text-ink-muted leading-relaxed">
                                {{ $facility['description'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
