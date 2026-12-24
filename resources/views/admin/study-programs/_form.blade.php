@php
    $isEdit = isset($program) && $program;
    $action = $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <div>
            <label for="name" class="form-label">Nama Program Studi</label>
            <input id="name" name="name" type="text" value="{{ old('name', $program->name ?? '') }}" required class="form-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="degree" class="form-label">Jenjang</label>
                <select id="degree" name="degree" required class="form-input">
                    @foreach (\App\Models\StudyProgram::DEGREE_OPTIONS as $value => $label)
                        <option value="{{ $value }}" @selected(old('degree', $program->degree ?? 'D3') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="department" class="form-label">Jurusan</label>
                <input id="department" name="department" type="text" value="{{ old('department', $program->department ?? '') }}" required class="form-input">
            </div>
        </div>

        <div>
            <label for="description" class="form-label">Deskripsi (opsional)</label>
            <textarea id="description" name="description" rows="5" class="form-input">{{ old('description', $program->description ?? '') }}</textarea>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</button>
        <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
