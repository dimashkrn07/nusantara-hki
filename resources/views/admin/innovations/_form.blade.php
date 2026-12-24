@php
    $isEdit = isset($innovation) && $innovation;
    $action = $isEdit ? route('admin.innovations.update', $innovation) : route('admin.innovations.store');
    $currentDescription = $isEdit ? $innovation->plainDescription() : '';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-base font-bold text-deep-navy">Informasi Umum Inovasi</h2>

        <div>
            <label for="title" class="form-label">Judul Inovasi</label>
            <input id="title" name="title" type="text" value="{{ old('title', $innovation->title ?? '') }}" required class="form-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="inventors" class="form-label">Nama Inventor</label>
                <input id="inventors" name="inventors" type="text" value="{{ old('inventors', $innovation->inventors ?? '') }}" required placeholder="Pisahkan nama dengan koma" class="form-input">
            </div>
            <div>
                <label for="category" class="form-label">Kategori Inovasi</label>
                <input id="category" name="category" type="text" value="{{ old('category', $innovation->category ?? '') }}" required placeholder="Contoh: Energi Terbarukan" class="form-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="study_program_id" class="form-label">Program Studi Terkait</label>
                <select id="study_program_id" name="study_program_id" class="form-input">
                    <option value="">Tidak terkait / lintas prodi</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program->id }}" @selected((string) old('study_program_id', $innovation->study_program_id ?? '') === (string) $program->id)>
                            {{ $program->name }} ({{ $program->degree }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="year" class="form-label">Tahun</label>
                <input id="year" name="year" type="number" min="2000" max="2100" value="{{ old('year', $innovation->year ?? now()->year) }}" required class="form-input">
            </div>
        </div>

        <div>
            <label for="summary" class="form-label">Ringkasan Singkat</label>
            <textarea id="summary" name="summary" rows="3" required class="form-input">{{ old('summary', $innovation->summary ?? '') }}</textarea>
        </div>

        <div>
            <label for="description" class="form-label">Deskripsi Lengkap</label>
            <textarea id="description" name="description" rows="10" required class="form-input">{{ old('description', $currentDescription) }}</textarea>
            <p class="mt-1 text-xs text-ink-subtle">
                Pisahkan 3 bagian dengan baris kosong (Enter dua kali): paragraf pertama menjadi latar belakang, kedua keunggulan teknologi, ketiga potensi penerapan industri.
            </p>
        </div>
    </div>

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-base font-bold text-deep-navy">Status HKI &amp; Publikasi</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="ip_type" class="form-label">Jenis HKI</label>
                <select id="ip_type" name="ip_type" required class="form-input">
                    @foreach ($ipTypeOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('ip_type', $innovation->ip_type ?? 'hak_cipta') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="ip_status" class="form-label">Status HKI</label>
                <select id="ip_status" name="ip_status" required class="form-input">
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('ip_status', $innovation->ip_status ?? 'draft') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="registration_number" class="form-label">Nomor Pendaftaran (opsional)</label>
                <input id="registration_number" name="registration_number" type="text" value="{{ old('registration_number', $innovation->registration_number ?? '') }}" placeholder="Contoh: P00202501842" class="form-input">
            </div>
            <div>
                <label for="image" class="form-label">Foto / Poster (opsional)</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-input">
                <p class="mt-1 text-xs text-ink-subtle">JPG, JPEG, PNG, WEBP. Maks. 2 MB.</p>
            </div>
        </div>

        @if ($isEdit && $innovation->image_path)
            <div class="space-y-2">
                <p class="text-xs font-medium text-ink-subtle">Foto / poster saat ini:</p>
                <div class="max-w-xs rounded-lg overflow-hidden border border-border-subtle">
                    <x-visual-placeholder variant="innovation" :label="$innovation->category" :image-path="$innovation->image_path" :alt="$innovation->title" aspect="aspect-[16/9]" />
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-ink-muted">
                    <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-border-strong text-royal-blue focus:ring-royal-blue">
                    <span>Hapus foto/poster saat ini</span>
                </label>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row gap-4 pt-1">
            <label class="inline-flex items-start gap-2.5 text-sm text-ink-muted">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $innovation->is_published ?? true)) class="mt-0.5 h-4 w-4 rounded border-border-strong text-royal-blue focus:ring-royal-blue">
                <span><span class="font-semibold text-deep-navy">Tampilkan di katalog publik</span><br>Nonaktifkan untuk menyembunyikan inovasi dari halaman publik.</span>
            </label>
            <label class="inline-flex items-start gap-2.5 text-sm text-ink-muted">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $innovation->is_featured ?? false)) class="mt-0.5 h-4 w-4 rounded border-border-strong text-royal-blue focus:ring-royal-blue">
                <span><span class="font-semibold text-deep-navy">Jadikan inovasi unggulan</span><br>Tampil pada cuplikan inovasi unggulan di beranda.</span>
            </label>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Inovasi' }}</button>
        <a href="{{ route('admin.innovations.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
