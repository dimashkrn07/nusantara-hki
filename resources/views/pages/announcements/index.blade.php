@extends('layouts.app')

@section('title', 'Pengumuman — Pusat Inovasi & HKI Poliban')
@section('meta_description', 'Daftar pengumuman resmi Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin seputar hibah HKI, jadwal konsultasi, dan layanan pendaftaran.')

@section('content')
    <x-page-header
        title="Pengumuman"
        subtitle="Informasi resmi terkini mengenai layanan HKI, jadwal konsultasi, hibah insentif pendaftaran, dan kegiatan Pusat Inovasi dan HKI Poliban."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman'],
        ]"
    />

    <section class="py-8 lg:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="mb-5 text-sm text-ink-muted">
                @if ($announcements->total() > 0)
                    Menampilkan
                    <span class="font-semibold text-deep-navy tabular-nums">{{ $announcements->firstItem() }}–{{ $announcements->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-deep-navy tabular-nums">{{ $announcements->total() }}</span>
                    pengumuman
                @else
                    Belum ada pengumuman yang tersedia.
                @endif
            </p>

            @if ($announcements->count() > 0)
                <div class="space-y-4">
                    @foreach ($announcements as $announcement)
                        <x-announcement-item :announcement="$announcement" heading-tag="h2" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $announcements->links() }}
                </div>
            @else
                <x-empty-state
                    title="Belum ada pengumuman"
                    message="Pengumuman resmi dari Pusat Inovasi dan HKI Poliban akan ditampilkan di halaman ini."
                />
            @endif
        </div>
    </section>
@endsection
