@extends('layouts.admin')

@section('title', 'Profil Institusi')
@section('heading', 'Profil Institusi')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="admin-card p-5 sm:p-6 space-y-4">
            <h2 class="font-display text-base font-bold text-deep-navy">Identitas &amp; Kontak</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="unit_name" class="form-label">Nama Unit</label>
                    <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $profile->unit_name) }}" required class="form-input">
                </div>
                <div>
                    <label for="institution" class="form-label">Institusi</label>
                    <input id="institution" name="institution" type="text" value="{{ old('institution', $profile->institution) }}" required class="form-input">
                </div>
            </div>

            <div>
                <label for="address" class="form-label">Alamat</label>
                <input id="address" name="address" type="text" value="{{ old('address', $profile->address) }}" required class="form-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" required class="form-input">
                </div>
                <div>
                    <label for="phone" class="form-label">Telepon</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $profile->phone) }}" required class="form-input">
                </div>
                <div>
                    <label for="hours" class="form-label">Jam Layanan</label>
                    <input id="hours" name="hours" type="text" value="{{ old('hours', $profile->hours) }}" required class="form-input">
                </div>
            </div>
        </div>

        <div class="admin-card p-5 sm:p-6 space-y-4">
            <h2 class="font-display text-base font-bold text-deep-navy">Sambutan, Visi &amp; Misi</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="leader_name" class="form-label">Nama Pimpinan</label>
                    <input id="leader_name" name="leader_name" type="text" value="{{ old('leader_name', $profile->leader_name) }}" required class="form-input">
                </div>
                <div>
                    <label for="leader_title" class="form-label">Jabatan Pimpinan</label>
                    <input id="leader_title" name="leader_title" type="text" value="{{ old('leader_title', $profile->leader_title) }}" required class="form-input">
                </div>
            </div>

            <div>
                <label for="welcome_short" class="form-label">Sambutan Singkat (Hero Beranda)</label>
                <textarea id="welcome_short" name="welcome_short" rows="3" required class="form-input">{{ old('welcome_short', $profile->welcome_short) }}</textarea>
            </div>

            <div>
                <label for="welcome_leader" class="form-label">Sambutan Pimpinan (Beranda)</label>
                <textarea id="welcome_leader" name="welcome_leader" rows="4" required class="form-input">{{ old('welcome_leader', $profile->welcome_leader) }}</textarea>
            </div>

            <div>
                <label for="welcome_full" class="form-label">Sambutan Lengkap (Halaman Profil)</label>
                <textarea id="welcome_full" name="welcome_full" rows="6" required class="form-input">{{ old('welcome_full', implode("\n", $profile->welcome_full ?? [])) }}</textarea>
                <p class="mt-1 text-xs text-ink-subtle">Satu paragraf per baris.</p>
            </div>

            <div>
                <label for="vision" class="form-label">Visi</label>
                <textarea id="vision" name="vision" rows="4" required class="form-input">{{ old('vision', $profile->vision) }}</textarea>
            </div>

            <div>
                <label for="missions" class="form-label">Misi</label>
                <textarea id="missions" name="missions" rows="6" required class="form-input">{{ old('missions', implode("\n", $profile->missions ?? [])) }}</textarea>
                <p class="mt-1 text-xs text-ink-subtle">Satu poin misi per baris.</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <button type="submit" class="btn-primary">Simpan Profil</button>
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Kembali ke Dashboard</a>
        </div>
    </form>
@endsection
