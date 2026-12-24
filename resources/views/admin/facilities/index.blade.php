@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('heading', 'Kelola Fasilitas')

@section('content')
    <div class="space-y-5">
        <div class="admin-card p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1 min-w-0">
                    <div class="flex-1 min-w-0">
                        <label for="search-facility" class="form-label">Cari Fasilitas</label>
                        <input id="search-facility" type="search" name="q" value="{{ $search }}" placeholder="Cari nama, kategori, atau lokasi..." class="form-input">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn-primary">Cari</button>
                        @if ($search !== '')
                            <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
                <a href="{{ route('admin.facilities.create') }}" class="btn-primary shrink-0">+ Tambah Fasilitas</a>
            </div>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-sm">
                    <thead class="bg-surface-muted">
                        <tr>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Fasilitas</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Kategori</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Lokasi</th>
                            <th class="px-4 py-3 text-right font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-surface">
                        @forelse ($facilities as $facility)
                            <tr>
                                <td class="px-4 py-3 max-w-xs">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-16 shrink-0 rounded-lg overflow-hidden border border-border-subtle">
                                            <x-visual-placeholder variant="facility" :label="null" :image-path="$facility->image_path" :alt="$facility->name" aspect="aspect-square" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-deep-navy line-clamp-2">{{ $facility->name }}</p>
                                            <p class="mt-0.5 text-xs text-ink-subtle truncate">{{ $facility->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-md bg-surface-muted border border-border-subtle px-2 py-0.5 text-xs font-semibold text-royal-blue">{{ $facility->category }}</span>
                                </td>
                                <td class="px-4 py-3 text-ink-muted">{{ $facility->location }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center min-h-9 px-3 py-1.5 rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted font-display text-xs sm:text-sm font-semibold transition-colors">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.facilities.destroy', $facility)" title="Hapus fasilitas ini?" :message="'Fasilitas “'.$facility->name.'” akan dihapus permanen beserta fotonya.'" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-sm text-ink-muted">Belum ada data fasilitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 border-t border-border-subtle">
                {{ $facilities->links() }}
            </div>
        </div>
    </div>
@endsection
