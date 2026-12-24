@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
    <div class="space-y-5">
        <div class="admin-card p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1 min-w-0">
                    <div class="flex-1 min-w-0">
                        <label for="search-user" class="form-label">Cari Pengguna</label>
                        <input id="search-user" type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="form-input">
                    </div>
                    <div class="sm:w-40">
                        <label for="role-user" class="form-label">Peran</label>
                        <select id="role-user" name="role" class="form-input">
                            <option value="">Semua Peran</option>
                            @foreach ($roleOptions as $value => $label)
                                <option value="{{ $value }}" @selected($role === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn-primary">Cari</button>
                        @if ($search !== '' || $role !== '')
                            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
                <a href="{{ route('admin.users.create') }}" class="btn-primary shrink-0">+ Tambah Pengguna</a>
            </div>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-sm">
                    <thead class="bg-surface-muted">
                        <tr>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Nama</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Email</th>
                            <th class="px-4 py-3 text-left font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Peran</th>
                            <th class="px-4 py-3 text-right font-display text-xs font-semibold uppercase tracking-wider text-ink-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-surface">
                        @forelse ($users as $userItem)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-deep-navy whitespace-nowrap">{{ $userItem->name }}</p>
                                    @if ($userItem->id === auth()->id())
                                        <span class="mt-1 inline-flex items-center rounded-full bg-status-granted-bg px-2 py-0.5 text-[11px] font-semibold text-status-granted-text">Akun Aktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-ink-muted">{{ $userItem->email }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-status-granted-bg text-status-granted-text' => $userItem->isAdmin(),
                                        'bg-status-terdaftar-bg text-status-terdaftar-text' => ! $userItem->isAdmin(),
                                    ])>
                                        {{ $userItem->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $userItem) }}" class="inline-flex items-center min-h-9 px-3 py-1.5 rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted font-display text-xs sm:text-sm font-semibold transition-colors">Ubah</a>
                                        @if ($userItem->id !== auth()->id())
                                            <x-admin.delete-button :action="route('admin.users.destroy', $userItem)" title="Hapus akun pengguna ini?" :message="'Akun “'.$userItem->name.'” ('.$userItem->email.') akan dihapus permanen.'" />
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-sm text-ink-muted">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 border-t border-border-subtle">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
