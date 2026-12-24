@extends('layouts.app')

@section('title', 'Portal Admin — Pusat Inovasi & HKI Poliban')

@section('content')
    <x-page-header
        title="Portal Admin"
        subtitle="Area pengelolaan konten Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Portal Admin'],
        ]"
    />

    <section class="py-12 lg:py-16">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-surface border border-border-subtle rounded-xl p-6 sm:p-8 shadow-sm text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface-muted text-deep-navy">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </span>
                <h2 class="mt-4 font-display text-xl font-bold text-deep-navy">Halaman Login Admin Segera Hadir</h2>
                <p class="mt-2 text-sm text-ink-muted leading-relaxed">
                    Fitur autentikasi dan dashboard pengelolaan konten akan diaktifkan pada tahap pengembangan berikutnya. Sementara ini, seluruh informasi publik dapat diakses melalui halaman katalog inovasi dan berita.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-lg bg-deep-navy text-white hover:bg-royal-blue font-display text-sm font-semibold transition-colors duration-150"
                    >
                        Kembali ke Beranda
                    </a>
                    <a
                        href="{{ route('innovations.index') }}"
                        class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-lg bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted font-display text-sm font-semibold transition-colors duration-150"
                    >
                        Lihat Katalog Inovasi
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
