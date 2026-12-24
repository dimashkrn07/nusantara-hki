@php
    $isEdit = isset($user) && $user;
    $action = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-card p-5 sm:p-6 space-y-4">
        <div>
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required class="form-input">
        </div>

        <div>
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required class="form-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="role" class="form-label">Peran</label>
                <select id="role" name="role" required class="form-input">
                    @foreach ($roleOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role ?? 'editor') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-ink-subtle">Editor hanya dapat mengelola inovasi, berita, dan pengumuman.</p>
            </div>
            <div>
                <label for="password" class="form-label">{{ $isEdit ? 'Kata Sandi Baru (opsional)' : 'Kata Sandi' }}</label>
                <input id="password" name="password" type="password" @required(! $isEdit) autocomplete="new-password" minlength="8" class="form-input">
                <p class="mt-1 text-xs text-ink-subtle">{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.' }}</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
