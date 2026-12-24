@php
    $registrationNumber = $innovation['registration_number'] ?? null;
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-5 sm:p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-display text-base font-bold text-deep-navy">Informasi Status HKI</h2>
        <x-status-badge :status="$innovation['ip_status']" />
    </div>

    <dl class="mt-4 divide-y divide-border-subtle text-sm">
        <div class="py-3 flex flex-wrap items-center justify-between gap-2">
            <dt class="text-xs font-medium text-ink-subtle">Jenis HKI</dt>
            <dd><x-ip-type-tag :type="$innovation['ip_type']" /></dd>
        </div>

        <div class="py-3">
            <dt class="text-xs font-medium text-ink-subtle">Nomor Pendaftaran</dt>
            <dd class="mt-1.5 flex flex-wrap items-center gap-2">
                @if ($registrationNumber)
                    <span class="font-mono text-xs sm:text-sm font-medium text-deep-navy tabular-nums break-all">{{ $registrationNumber }}</span>
                    <span x-data="{ copied: false }" class="inline-flex items-center">
                        <button
                            type="button"
                            @click='navigator.clipboard.writeText(@js($registrationNumber)).then(() => { copied = true; setTimeout(() => copied = false, 1500); }).catch(() => {});'
                            class="inline-flex items-center gap-1.5 min-h-8 px-2.5 py-1 rounded-md border border-border-subtle bg-surface text-xs font-display font-semibold text-royal-blue hover:bg-surface-muted transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                            </svg>
                            <span x-show="!copied">Salin</span>
                            <span x-show="copied" x-cloak>Tersalin!</span>
                        </button>
                    </span>
                @else
                    <span class="text-sm text-ink-subtle">Belum diterbitkan</span>
                @endif
            </dd>
        </div>

        <div class="py-3 flex items-center justify-between gap-2">
            <dt class="text-xs font-medium text-ink-subtle">Tahun</dt>
            <dd class="font-display text-sm font-semibold text-deep-navy tabular-nums">{{ $innovation['year'] }}</dd>
        </div>

        <div class="py-3">
            <dt class="text-xs font-medium text-ink-subtle">Nama Inventor</dt>
            <dd class="mt-1 text-sm text-deep-navy leading-relaxed break-words">{{ $innovation['inventors'] }}</dd>
        </div>

        <div class="py-3">
            <dt class="text-xs font-medium text-ink-subtle">Program Studi Terkait</dt>
            <dd class="mt-1 text-sm text-deep-navy leading-relaxed break-words">{{ $innovation['study_program_name'] }}</dd>
        </div>

        <div class="py-3">
            <dt class="text-xs font-medium text-ink-subtle">Kategori Inovasi</dt>
            <dd class="mt-1 text-sm text-deep-navy leading-relaxed break-words">{{ $innovation['category'] }}</dd>
        </div>
    </dl>

    <a
        href="{{ route('innovations.index') }}"
        class="mt-5 inline-flex w-full items-center justify-center gap-2 min-h-11 px-4 py-2.5 rounded-lg bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted font-display text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5" />
            <path d="m12 19-7-7 7-7" />
        </svg>
        <span>Kembali ke Katalog</span>
    </a>
</div>
