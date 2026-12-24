@php
    $isEdit = isset($announcement) && $announcement;
    $action = $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store');
    $publishedAt = old('published_at', $isEdit && $announcement->published_at ? $announcement->published_at->format('Y-m-d') : now()->format('Y-m-d'));
    $expiresAt = old('expires_at', $isEdit && $announcement->expires_at ? $announcement->expires_at->format('Y-m-d') : '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <div>
            <label for="title" class="form-label">Judul Pengumuman</label>
            <input id="title" name="title" type="text" value="{{ old('title', $announcement->title ?? '') }}" required class="form-input">
        </div>

        <div>
            <label for="body" class="form-label">Isi Pengumuman</label>
            <textarea id="body" name="body" rows="9" required class="form-input">{{ old('body', $announcement->body ?? '') }}</textarea>
            <p class="mt-1 text-xs text-ink-subtle">Pisahkan antarparagraf dengan baris kosong (Enter dua kali).</p>
        </div>
    </div>

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-base font-bold text-deep-navy">Tanggal &amp; Penanda</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="published_at" class="form-label">Tanggal Terbit</label>
                <input id="published_at" name="published_at" type="date" value="{{ $publishedAt }}" required class="form-input">
            </div>
            <div>
                <label for="expires_at" class="form-label">Tanggal Kedaluwarsa (opsional)</label>
                <input id="expires_at" name="expires_at" type="date" value="{{ $expiresAt }}" class="form-input">
            </div>
        </div>

        <label class="inline-flex items-start gap-2.5 text-sm text-ink-muted">
            <input type="checkbox" name="is_important" value="1" @checked(old('is_important', $announcement->is_important ?? false)) class="mt-0.5 h-4 w-4 rounded border-border-strong text-royal-blue focus:ring-royal-blue">
            <span>Tandai sebagai pengumuman penting agar lebih menonjol di halaman publik.</span>
        </label>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</button>
        <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
