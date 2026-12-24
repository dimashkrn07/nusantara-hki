@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('heading', 'Kelola Pengumuman')

@section('content')
    <div class="space-y-5">
        <div class="admin-card p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1 min-w-0">
                    <div class="flex-1 min-w-0">
                        <label for="search-announcement" class="form-label">Cari Pengumuman</label>
                        <input id="search-announcement" type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau isi pengumuman..." class="form-input">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn-primary">Cari</button>
                        @if ($search !== '')
                            <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
                <a href="{{ route('admin.announcements.create') }}" class="btn-primary shrink-0">+ Tambah Pengumuman</a>
            </div>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-sm">
                    <thead class="bg-surface-muted">
                        <tr>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Judul</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Terbit</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Kedaluwarsa</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Penting</th>
                            <th class="px-4 py-3 text-right font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-surface">
                        @forelse ($announcements as $announcement)
                            <tr>
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="font-semibold text-deep-navy line-clamp-2">{{ $announcement->title }}</p>
                                    <p class="mt-0.5 text-xs text-ink-subtle truncate">{{ $announcement->slug }}</p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-ink-muted tabular-nums">{{ \App\Support\PortalDummyData::formatDateIndo($announcement->published_at?->format('Y-m-d')) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-ink-muted tabular-nums">{{ \App\Support\PortalDummyData::formatDateIndo($announcement->expires_at?->format('Y-m-d')) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($announcement->is_important)
                                        <span class="inline-flex items-center rounded-full bg-accent-amber-soft px-2.5 py-1 text-xs font-semibold text-on-accent-amber-soft">Penting</span>
                                    @else
                                        <span class="text-xs text-ink-subtle">Tidak</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="inline-flex items-center min-h-9 px-3 py-1.5 rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted font-display text-xs sm:text-sm font-semibold transition-colors">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.announcements.destroy', $announcement)" title="Hapus pengumuman ini?" :message="'Pengumuman “'.$announcement->title.'” akan dihapus permanen.'" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-ink-muted">Belum ada data pengumuman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 border-t border-border-subtle">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
@endsection
