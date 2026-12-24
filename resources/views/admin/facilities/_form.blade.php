@php
    $isEdit = isset($facility) && $facility;
    $action = $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <div>
            <label for="name" class="form-label">Nama Fasilitas</label>
            <input id="name" name="name" type="text" value="{{ old('name', $facility->name ?? '') }}" required class="form-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="category" class="form-label">Kategori</label>
                <input id="category" name="category" type="text" value="{{ old('category', $facility->category ?? '') }}" required placeholder="Contoh: Laboratorium Riset" class="form-input">
            </div>
            <div>
                <label for="location" class="form-label">Lokasi</label>
                <input id="location" name="location" type="text" value="{{ old('location', $facility->location ?? '') }}" required placeholder="Contoh: Gedung Pusat Inovasi Lt. 2" class="form-input">
            </div>
        </div>

        <div>
            <label for="description" class="form-label">Deskripsi</label>
            <textarea id="description" name="description" rows="6" required class="form-input">{{ old('description', $facility->description ?? '') }}</textarea>
        </div>
    </div>

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-base font-bold text-deep-navy">Foto Fasilitas</h2>
        <div>
          <label for="image" class="form-label">Unggah Foto (opsional)</label>
          <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-input">
          <p class="mt-1 text-xs text-ink-subtle">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
        </div>

        @if ($isEdit && $facility->image_path)
            <div class="space-y-2">
                <p class="text-xs font-medium text-ink-subtle">Foto saat ini:</p>
                <div class="max-w-xs rounded-lg overflow-hidden border border-border-subtle">
                    <x-visual-placeholder variant="facility" :label="$facility->category" :image-path="$facility->image_path" :alt="$facility->name" aspect="aspect-[16/9]" />
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-ink-muted">
                    <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-border-strong text-royal-blue focus:ring-royal-blue">
                    <span>Hapus foto saat ini</span>
                </label>
            </div>
        @endif
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</button>
        <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
