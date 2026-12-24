@php
    $isEdit = isset($news) && $news;
    $action = $isEdit ? route('admin.news.update', $news) : route('admin.news.store');
    $publishedAt = old('published_at', $isEdit && $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <div>
            <label for="title" class="form-label">Judul Berita</label>
            <input id="title" name="title" type="text" value="{{ old('title', $news->title ?? '') }}" required class="form-input">
        </div>

        <div>
            <label for="excerpt" class="form-label">Ringkasan</label>
            <textarea id="excerpt" name="excerpt" rows="3" required class="form-input">{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
            <p class="mt-1 text-xs text-ink-subtle">Tampil pada kartu berita dan halaman daftar berita.</p>
        </div>

        <div>
            <label for="body" class="form-label">Isi Berita</label>
            <textarea id="body" name="body" rows="10" required class="form-input">{{ old('body', $news->body ?? '') }}</textarea>
            <p class="mt-1 text-xs text-ink-subtle">Pisahkan antarparagraf dengan baris kosong (Enter dua kali).</p>
        </div>
    </div>

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-base font-bold text-deep-navy">Publikasi &amp; Thumbnail</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" required class="form-input">
                    @foreach (\App\Models\News::STATUS_OPTIONS as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $news->status ?? 'draft') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="published_at" class="form-label">Tanggal Terbit</label>
                <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedAt }}" class="form-input">
                <p class="mt-1 text-xs text-ink-subtle">Kosongkan saat status terbit untuk mengisi otomatis waktu sekarang.</p>
            </div>
        </div>

        <div>
            <label for="thumbnail" class="form-label">Thumbnail (opsional)</label>
            <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-input">
            <p class="mt-1 text-xs text-ink-subtle">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
        </div>

        @if ($isEdit && $news->thumbnail_path)
            <div class="space-y-2">
                <p class="text-xs font-medium text-ink-subtle">Thumbnail saat ini:</p>
                <div class="max-w-xs rounded-lg overflow-hidden border border-border-subtle">
                    <x-visual-placeholder variant="news" label="Berita Nusantara" :image-path="$news->thumbnail_path" :alt="$news->title" aspect="aspect-[16/9]" />
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-ink-muted">
                    <input type="checkbox" name="remove_thumbnail" value="1" class="h-4 w-4 rounded border-border-strong text-royal-blue focus:ring-royal-blue">
                    <span>Hapus thumbnail saat ini</span>
                </label>
            </div>
        @endif
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</button>
        <a href="{{ route('admin.news.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
