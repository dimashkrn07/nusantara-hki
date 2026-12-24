@extends('layouts.app')

@section('title', 'Katalog Inovasi & Status HKI — Pusat Inovasi & HKI Nusantara')
@section('meta_description', 'Jelajahi katalog inovasi terapan Pusat Inovasi & HKI Nusantara beserta status perlindungan Kekayaan Intelektual: granted, terdaftar, diajukan, draft, dan ditolak.')

@section('content')
    <x-page-header
        title="Katalog Inovasi dan Status HKI"
        subtitle="Telusuri karya inovasi terapan sivitas akademika Nusantara beserta jenis perlindungan dan status pendaftaran Kekayaan Intelektualnya."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Inovasi & HKI'],
        ]"
    />

    <section class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                x-data="{ filterOpen: window.innerWidth >= 1024 }"
                @resize.window="if (window.innerWidth >= 1024) filterOpen = true"
            >
                {{-- Tombol toggle filter mobile --}}
                <div class="lg:hidden mb-4">
                    <button
                        type="button"
                        @click="filterOpen = !filterOpen"
                        :aria-expanded="filterOpen.toString()"
                        aria-controls="panel-filter-inovasi"
                        class="w-full inline-flex items-center justify-between gap-3 min-h-11 px-4 py-2.5 rounded-lg bg-surface border border-border-subtle text-deep-navy font-display text-sm font-semibold shadow-sm hover:bg-surface-muted transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
                    >
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4 text-royal-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M7 12h10" />
                                <path d="M10 18h4" />
                            </svg>
                            <span>Filter Pencarian</span>
                            @if ($activeFilterCount > 0)
                                <span class="inline-flex items-center rounded-full bg-accent-amber-soft px-2 py-0.5 text-[11px] font-semibold text-on-accent-amber-soft tabular-nums">
                                    {{ $activeFilterCount }} aktif
                                </span>
                            @endif
                        </span>
                        <svg
                            class="h-4 w-4 shrink-0 transition-transform duration-150"
                            :class="{ 'rotate-180': filterOpen }"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>

                {{-- Form Pencarian & Filter (GET) --}}
                <form
                    id="panel-filter-inovasi"
                    method="GET"
                    action="{{ route('innovations.index') }}"
                    x-show="filterOpen"
                    x-cloak
                    class="bg-surface border border-border-subtle rounded-xl p-4 sm:p-5 shadow-sm mb-6"
                >
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-2 lg:col-span-4 min-w-0">
                            <label for="filter-q" class="block mb-1.5 font-display text-xs font-semibold text-deep-navy">Pencarian</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                                <input
                                    id="filter-q"
                                    type="search"
                                    name="q"
                                    value="{{ $filters['q'] }}"
                                    placeholder="Cari judul inovasi atau inventor..."
                                    class="w-full min-h-11 rounded-lg border border-border-subtle bg-surface pl-9 pr-3 py-2 text-sm text-ink placeholder:text-ink-subtle focus:outline-none focus:ring-2 focus:ring-royal-blue focus:border-royal-blue"
                                >
                            </div>
                        </div>

                        <div class="lg:col-span-2 min-w-0">
                            <label for="filter-status" class="block mb-1.5 font-display text-xs font-semibold text-deep-navy">Status HKI</label>
                            <select
                                id="filter-status"
                                name="status"
                                class="w-full min-h-11 rounded-lg border border-border-subtle bg-surface px-3 py-2 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-royal-blue focus:border-royal-blue"
                            >
                                <option value="">Semua Status</option>
                                @foreach ($statusOptions as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-2 min-w-0">
                            <label for="filter-jenis" class="block mb-1.5 font-display text-xs font-semibold text-deep-navy">Jenis HKI</label>
                            <select
                                id="filter-jenis"
                                name="jenis"
                                class="w-full min-h-11 rounded-lg border border-border-subtle bg-surface px-3 py-2 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-royal-blue focus:border-royal-blue"
                            >
                                <option value="">Semua Jenis</option>
                                @foreach ($ipTypeOptions as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['jenis'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-2 min-w-0">
                            <label for="filter-tahun" class="block mb-1.5 font-display text-xs font-semibold text-deep-navy">Tahun</label>
                            <select
                                id="filter-tahun"
                                name="tahun"
                                class="w-full min-h-11 rounded-lg border border-border-subtle bg-surface px-3 py-2 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-royal-blue focus:border-royal-blue"
                            >
                                <option value="">Semua Tahun</option>
                                @foreach ($yearOptions as $year)
                                    <option value="{{ $year }}" @selected((string) $filters['tahun'] === (string) $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-2 flex items-center gap-2 min-w-0">
                            <button
                                type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 min-h-11 px-4 py-2 rounded-lg bg-deep-navy text-white hover:bg-royal-blue font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue focus-visible:ring-offset-2"
                            >
                                <span>Terapkan</span>
                            </button>
                            <a
                                href="{{ route('innovations.index') }}"
                                class="flex-1 inline-flex items-center justify-center min-h-11 px-3 py-2 rounded-lg bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
                            >
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Info Hasil & Chip Filter Aktif --}}
                <div class="mb-6 flex flex-col gap-3">
                    <p class="text-sm text-ink-muted">
                        @if ($innovations->total() > 0)
                            Menampilkan
                            <span class="font-semibold text-deep-navy tabular-nums">{{ $innovations->firstItem() }}–{{ $innovations->lastItem() }}</span>
                            dari
                            <span class="font-semibold text-deep-navy tabular-nums">{{ $innovations->total() }}</span>
                            inovasi
                        @else
                            Tidak ada inovasi yang sesuai dengan kriteria pencarian.
                        @endif
                    </p>

                    @if ($activeFilterCount > 0)
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-medium text-ink-subtle">Filter aktif:</span>

                            @if ($filters['q'] !== '')
                                <a
                                    href="{{ route('innovations.index', array_filter(['status' => $filters['status'], 'jenis' => $filters['jenis'], 'tahun' => $filters['tahun']])) }}"
                                    class="inline-flex items-center gap-1.5 max-w-full rounded-full border border-border-subtle bg-surface px-3 py-1 text-xs font-medium text-deep-navy hover:border-royal-blue/50 transition-colors"
                                >
                                    <span class="truncate">Kata kunci: {{ $filters['q'] }}</span>
                                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </a>
                            @endif

                            @if ($filters['status'] !== '')
                                <a
                                    href="{{ route('innovations.index', array_filter(['q' => $filters['q'], 'jenis' => $filters['jenis'], 'tahun' => $filters['tahun']])) }}"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-border-subtle bg-surface px-3 py-1 text-xs font-medium text-deep-navy hover:border-royal-blue/50 transition-colors"
                                >
                                    <span>Status: {{ $statusOptions[$filters['status']] ?? $filters['status'] }}</span>
                                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </a>
                            @endif

                            @if ($filters['jenis'] !== '')
                                <a
                                    href="{{ route('innovations.index', array_filter(['q' => $filters['q'], 'status' => $filters['status'], 'tahun' => $filters['tahun']])) }}"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-border-subtle bg-surface px-3 py-1 text-xs font-medium text-deep-navy hover:border-royal-blue/50 transition-colors"
                                >
                                    <span>Jenis: {{ $ipTypeOptions[$filters['jenis']] ?? $filters['jenis'] }}</span>
                                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </a>
                            @endif

                            @if ($filters['tahun'] !== '')
                                <a
                                    href="{{ route('innovations.index', array_filter(['q' => $filters['q'], 'status' => $filters['status'], 'jenis' => $filters['jenis']])) }}"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-border-subtle bg-surface px-3 py-1 text-xs font-medium text-deep-navy hover:border-royal-blue/50 transition-colors"
                                >
                                    <span>Tahun: {{ $filters['tahun'] }}</span>
                                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </a>
                            @endif

                            <a href="{{ route('innovations.index') }}" class="text-xs font-semibold text-royal-blue hover:text-deep-navy transition-colors">Hapus semua</a>
                        </div>
                    @endif
                </div>

                {{-- Grid Kartu Inovasi --}}
                @if ($innovations->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($innovations as $innovation)
                            <x-innovation-card :innovation="$innovation" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $innovations->withQueryString()->links() }}
                    </div>
                @else
                    <x-empty-state
                        title="Inovasi tidak ditemukan"
                        message="Tidak ada inovasi yang cocok dengan kata kunci atau kombinasi filter yang dipilih. Silakan ubah kriteria pencarian Anda."
                        :reset-url="route('innovations.index')"
                        reset-label="Reset Filter"
                    />
                @endif
            </div>
        </div>
    </section>
@endsection
