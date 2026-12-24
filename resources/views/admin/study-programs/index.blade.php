@extends('layouts.admin')

@section('title', 'Kelola Program Studi')
@section('heading', 'Kelola Program Studi')

@section('content')
    <div class="space-y-5">
        <div class="admin-card p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <form method="GET" action="{{ route('admin.study-programs.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1 min-w-0">
                    <div class="flex-1 min-w-0">
                        <label for="search-program" class="form-label">Cari Program Studi</label>
                        <input id="search-program" type="search" name="q" value="{{ $search }}" placeholder="Cari nama, jenjang, atau jurusan..." class="form-input">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn-primary">Cari</button>
                        @if ($search !== '')
                            <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
                <a href="{{ route('admin.study-programs.create') }}" class="btn-primary shrink-0">+ Tambah Program Studi</a>
            </div>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-sm">
                    <thead class="bg-surface-muted">
                        <tr>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Nama</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Jenjang</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Jurusan</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Inovasi</th>
                            <th class="px-4 py-3 text-right font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-surface">
                        @forelse ($programs as $program)
                            <tr>
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="font-semibold text-deep-navy">{{ $program->name }}</p>
                                    <p class="mt-0.5 text-xs text-ink-subtle truncate">{{ $program->slug }}</p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full bg-status-terdaftar-bg px-2.5 py-1 text-xs font-semibold text-status-terdaftar-text">{{ $program->degree }}</span>
                                </td>
                                <td class="px-4 py-3 text-ink-muted">{{ $program->department }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-ink-muted tabular-nums">{{ $program->innovations_count }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex items-center min-h-9 px-3 py-1.5 rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted font-display text-xs sm:text-sm font-semibold transition-colors">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.study-programs.destroy', $program)" title="Hapus program studi ini?" :message="'Program studi “'.$program->name.'” akan dihapus. Inovasi terkait tetap tersimpan tanpa relasi program studi.'" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-ink-muted">Belum ada data program studi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 border-t border-border-subtle">
                {{ $programs->links() }}
            </div>
        </div>
    </div>
@endsection
