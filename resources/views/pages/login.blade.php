@extends('layouts.app')

@section('title', 'Login Portal Admin — Pusat Inovasi & HKI Nusantara')

@section('content')
    <section class="py-10 sm:py-16 lg:py-20">
        <div class="max-w-md mx-auto px-4 sm:px-6">
            <div class="admin-card p-6 sm:p-8">
                <div class="flex flex-col items-center text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-deep-navy text-white shadow-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                            <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                            <path d="M22 10v6" />
                        </svg>
                    </span>
                    <p class="mt-4 font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Pusat Inovasi & HKI Nusantara</p>
                    <h1 class="mt-1 font-display text-2xl font-bold text-deep-navy">Masuk ke Portal Admin</h1>
                    <p class="mt-2 text-sm text-ink-muted leading-relaxed">
                        Gunakan akun admin atau editor untuk mengelola konten dan katalog inovasi.
                    </p>
                </div>

                @if (session('success'))
                    <div class="mt-5 rounded-lg border border-status-granted-bg bg-status-granted-bg px-4 py-3 text-sm text-status-granted-text" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-lg border border-status-ditolak-bg bg-status-ditolak-bg px-4 py-3 text-sm text-status-ditolak-text" role="alert">
                        <p class="font-semibold">Login belum berhasil.</p>
                        <ul class="mt-1.5 list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="form-label">Alamat Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@nusantara-hki.test"
                            class="form-input @error('email') border-status-ditolak-text @enderror"
                        >
                    </div>

                    <div x-data="{ showPassword: false }">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="form-input pr-20 @error('password') border-status-ditolak-text @enderror"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 inline-flex items-center px-3 font-display text-xs font-semibold text-royal-blue hover:text-deep-navy"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            >
                                <span x-show="!showPassword">Tampilkan</span>
                                <span x-show="showPassword" x-cloak>Sembunyikan</span>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-ink-muted">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                            class="h-4 w-4 rounded border-border-strong text-royal-blue focus:ring-royal-blue"
                        >
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="btn-primary w-full">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                            <polyline points="10 17 15 12 10 7" />
                            <line x1="15" x2="3" y1="12" y2="12" />
                        </svg>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-border-subtle text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-display text-sm font-semibold text-royal-blue hover:text-deep-navy transition-colors">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5" />
                            <path d="m12 19-7-7 7-7" />
                        </svg>
                        <span>Kembali ke Portal Publik</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
