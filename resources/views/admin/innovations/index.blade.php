@extends('layouts.admin')

@section('title', 'Kelola Inovasi & HKI')
@section('heading', 'Kelola Inovasi & HKI')

@section('content')
    <div class="space-y-5">
        <div class="admin-card p-4 sm:p-5">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="font-display text-base font-bold text-deep-navy">Katalog Inovasi &amp; Status HKI</h2>
                        <p class="mt-0.5 text-sm text-ink-muted">Kelola data katalog inovasi, status HKI, dan publikasi ke halaman publik.</p>
                    </div>
                    <a href="{{ route('admin.innovations.create') }}" class="btn-primary shrink-0">+ Tambah Inovasi</a>
                </div>

                <form method="GET" action="{{ route('admin.innovations.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-4 min-w-0">
                        <label for="search-innovation" class="form-label">Cari</label>
                        <input id="search-innovation" type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau inventor..." class="form-input">
                    </div>
                    <div class="lg:col-span-2 min-w-0">
                        <label for="filter-status" class="form-label">Status HKI</label>
                        <select id="filter-status" name="status" class="form-input">
                            <option value="">Semua Status</option>
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2 min-w-0">
                        <label for="filter-jenis" class="form-label">Jenis HKI</label>
                        <select id="filter-jenis" name="jenis" class="form-input">
                            <option value="">Semua Jenis</option>
                            @foreach ($ipTypeOptions as $value => $label)
                                <option value="{{ $value }}" @selected($ipType === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2 min-w-0">
                        <label for="filter-tahun" class="form-label">Tahun</label>
                        <select id="filter-tahun" name="tahun" class="form-input">
                            <option value="">Semua Tahun</option>
                            @foreach ($yearOptions as $optionYear)
                                <option value="{{ $optionYear }}" @selected((string) $year === (string) $optionYear)>{{ $optionYear }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2 flex items-center gap-2">
                        <button type="submit" class="btn-primary flex-1">Terapkan</button>
                        @if ($search !== '' || $status !== '' || $ipType !== '' || $year !== '')
                            <a href="{{ route('admin.innovations.index') }}" class="btn-secondary px-3">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-sm">
                    <thead class="bg-surface-muted">
                        <tr>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Inovasi</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Program Studi</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Jenis HKI</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Status HKI</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Tahun</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Publikasi</th>
                            <th class="px-4 py-3 text-right font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-surface">
                        @forelse ($innovations as $innovation)
                            <tr>
                                <td class="px-4 py-3 max-w-xs">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-16 shrink-0 rounded-lg overflow-hidden border border-border-subtle">
                                            <x-visual-placeholder variant="innovation" :label="null" :image-path="$innovation->image_path" :alt="$innovation->title" aspect="aspect-square" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-deep-navy line-clamp-2">{{ $innovation->title }}</p>
                                            <p class="mt-0.5 text-xs text-ink-muted truncate">{{ $innovation->inventors }}</p>
                                            <p class="mt-0.5 text-[11px] text-ink-subtle font-mono truncate">{{ $innovation->registration_number ?? 'Belum terbit' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-ink-muted max-w-[150px] truncate">{{ $innovation->studyProgram?->name ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap"><x-ip-type-tag :type="$innovation->ip_type" /></td>
                                <td class="px-4 py-3 whitespace-nowrap"><x-status-badge :status="$innovation->ip_status" /></td>
                                <td class="px-4 py-3 whitespace-nowrap text-ink-muted tabular-nums">{{ $innovation->year }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex flex-col gap-1">
                                        <span @class([
                                            'inline-flex w-fit items-center rounded-full px-2 py-0.5 text-[11px] font-semibold',
                                            'bg-status-granted-bg text-status-granted-text' => $innovation->is_published,
                                            'bg-status-draft-bg text-status-draft-text' => ! $innovation->is_published,
                                        ])>
                                            {{ $innovation->is_published ? 'Tampil' : 'Tersembunyi' }}
                                        </span>
                                        @if ($innovation->is_featured)
                                            <span class="inline-flex w-fit items-center rounded-full bg-accent-amber-soft px-2 py-0.5 text-[11px] font-semibold text-on-accent-amber-soft">Unggulan</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.innovations.edit', $innovation) }}" class="inline-flex items-center min-h-9 px-3 py-1.5 rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted font-display text-xs sm:text-sm font-semibold transition-colors">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.innovations.destroy', $innovation)" title="Hapus data inovasi ini?" :message="'Inovasi “'.$innovation->title.'” akan dihapus permanen dari katalog.'" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-sm text-ink-muted">Belum ada data inovasi yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 border-t border-border-subtle">
                {{ $innovations->links() }}
            </div>
        </div>
    </div>
@endsection
