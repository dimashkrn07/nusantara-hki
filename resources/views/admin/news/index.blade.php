@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('heading', 'Kelola Berita')

@section('content')
    <div class="space-y-5">
        <div class="admin-card p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1 min-w-0">
                    <div class="flex-1 min-w-0">
                        <label for="search-news" class="form-label">Cari Berita</label>
                        <input id="search-news" type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau ringkasan..." class="form-input">
                    </div>
                    <div class="sm:w-40">
                        <label for="status-news" class="form-label">Status</label>
                        <select id="status-news" name="status" class="form-input">
                            <option value="">Semua Status</option>
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn-primary">Cari</button>
                        @if ($search !== '' || $status !== '')
                            <a href="{{ route('admin.news.index') }}" class="btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
                <a href="{{ route('admin.news.create') }}" class="btn-primary shrink-0">+ Tambah Berita</a>
            </div>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-sm">
                    <thead class="bg-surface-muted">
                        <tr>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Judul</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Status</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Tanggal Terbit</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Penulis</th>
                            <th class="px-4 py-3 text-right font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-surface">
                        @forelse ($newsList as $article)
                            <tr>
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="font-semibold text-deep-navy line-clamp-2">{{ $article->title }}</p>
                                    <p class="mt-0.5 text-xs text-ink-subtle truncate">{{ $article->slug }}</p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-status-granted-bg text-status-granted-text' => $article->status === 'published',
                                        'bg-status-draft-bg text-status-draft-text' => $article->status !== 'published',
                                    ])>
                                        {{ $statusOptions[$article->status] ?? $article->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-ink-muted tabular-nums">
                                    {{ \App\Support\PortalDummyData::formatDateIndo($article->published_at?->format('Y-m-d')) }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-ink-muted">{{ $article->user?->name ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.news.edit', $article) }}" class="inline-flex items-center min-h-9 px-3 py-1.5 rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted font-display text-xs sm:text-sm font-semibold transition-colors">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.news.destroy', $article)" title="Hapus berita ini?" :message="'Berita “'.$article->title.'” akan dihapus permanen beserta thumbnail-nya.'" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-ink-muted">Belum ada data berita.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 border-t border-border-subtle">
                {{ $newsList->links() }}
            </div>
        </div>
    </div>
@endsection
