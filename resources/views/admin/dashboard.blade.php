@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <section class="admin-card p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Ringkasan Portal</p>
                    <h2 class="mt-1 font-display text-xl sm:text-2xl font-bold text-deep-navy">Selamat datang, {{ auth()->user()->name }}</h2>
                    <p class="mt-1 text-sm text-ink-muted">Pantau data katalog inovasi, HKI, dan konten portal dari satu tempat.</p>
                </div>
                <a href="{{ route('admin.innovations.create') }}" class="btn-primary shrink-0">
                    <span>+ Tambah Inovasi</span>
                </a>
            </div>

            <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <div class="rounded-xl border border-border-subtle bg-canvas p-4 min-w-0">
                    <p class="text-xs font-medium text-ink-subtle">Total Inovasi</p>
                    <p class="mt-1 font-display text-2xl font-bold text-deep-navy tabular-nums">{{ $totalInnovations }}</p>
                </div>
                @foreach ($statusCounts as $status => $count)
                    <div class="rounded-xl border border-border-subtle bg-canvas p-4 min-w-0">
                        <x-status-badge :status="$status" />
                        <p class="mt-2 font-display text-2xl font-bold text-deep-navy tabular-nums">{{ $count }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.news.index') }}" class="admin-card p-5 hover:border-royal-blue/50 transition-colors min-w-0">
                <p class="font-display text-xs font-semibold uppercase tracking-wider text-ink-subtle">Berita</p>
                <p class="mt-1 font-display text-2xl font-bold text-deep-navy tabular-nums">{{ $newsCount }}</p>
                <p class="mt-1 text-xs text-ink-muted">{{ $publishedNewsCount }} berita terbit</p>
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="admin-card p-5 hover:border-royal-blue/50 transition-colors min-w-0">
                <p class="font-display text-xs font-semibold uppercase tracking-wider text-ink-subtle">Pengumuman</p>
                <p class="mt-1 font-display text-2xl font-bold text-deep-navy tabular-nums">{{ $announcementCount }}</p>
                <p class="mt-1 text-xs text-ink-muted">Informasi resmi portal</p>
            </a>
            <a href="{{ route('admin.study-programs.index') }}" class="admin-card p-5 hover:border-royal-blue/50 transition-colors min-w-0">
                <p class="font-display text-xs font-semibold uppercase tracking-wider text-ink-subtle">Program Studi</p>
                <p class="mt-1 font-display text-2xl font-bold text-deep-navy tabular-nums">{{ $studyProgramCount }}</p>
                <p class="mt-1 text-xs text-ink-muted">Program studi kontributor</p>
            </a>
            <a href="{{ route('admin.facilities.index') }}" class="admin-card p-5 hover:border-royal-blue/50 transition-colors min-w-0">
                <p class="font-display text-xs font-semibold uppercase tracking-wider text-ink-subtle">Fasilitas</p>
                <p class="mt-1 font-display text-2xl font-bold text-deep-navy tabular-nums">{{ $facilityCount }}</p>
                <p class="mt-1 text-xs text-ink-muted">Sarana pendukung inovasi</p>
            </a>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="admin-card overflow-hidden min-w-0">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-border-subtle">
                    <h2 class="font-display text-base font-bold text-deep-navy">Inovasi Terbaru</h2>
                    <a href="{{ route('admin.innovations.index') }}" class="font-display text-xs font-semibold text-royal-blue hover:text-deep-navy">Lihat Semua</a>
                </div>
                <div class="p-4 space-y-3">
                    @forelse ($recentInnovations as $innovation)
                        <div class="flex items-start justify-between gap-3 rounded-lg border border-border-subtle p-3 bg-canvas min-w-0">
                            <div class="min-w-0">
                                <p class="font-display text-sm font-semibold text-deep-navy line-clamp-2">{{ $innovation->title }}</p>
                                <p class="mt-1 text-xs text-ink-muted truncate">{{ $innovation->studyProgram?->name ?? 'Lintas Program Studi' }} • {{ $innovation->year }}</p>
                            </div>
                            <x-status-badge :status="$innovation->ip_status" class="shrink-0" />
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Belum ada data inovasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="admin-card overflow-hidden min-w-0">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-border-subtle">
                    <h2 class="font-display text-base font-bold text-deep-navy">Berita Terbaru</h2>
                    <a href="{{ route('admin.news.index') }}" class="font-display text-xs font-semibold text-royal-blue hover:text-deep-navy">Lihat Semua</a>
                </div>
                <div class="p-4 space-y-3">
                    @forelse ($recentNews as $article)
                        <div class="rounded-lg border border-border-subtle p-3 bg-canvas min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-display text-sm font-semibold text-deep-navy line-clamp-2">{{ $article->title }}</p>
                                <span @class([
                                    'shrink-0 inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold',
                                    'bg-status-granted-bg text-status-granted-text' => $article->status === 'published',
                                    'bg-status-draft-bg text-status-draft-text' => $article->status !== 'published',
                                ])>
                                    {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-ink-muted truncate">{{ $article->user?->name ?? 'Admin' }} • {{ \App\Support\PortalDummyData::formatDateIndo($article->published_at?->format('Y-m-d')) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Belum ada data berita.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="admin-card p-5 sm:p-6">
            <h2 class="font-display text-base font-bold text-deep-navy">Pintasan Pengelolaan</h2>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <a href="{{ route('admin.news.create') }}" class="btn-secondary w-full">+ Tambah Berita</a>
                <a href="{{ route('admin.announcements.create') }}" class="btn-secondary w-full">+ Tambah Pengumuman</a>
                <a href="{{ route('admin.innovations.create') }}" class="btn-secondary w-full">+ Tambah Inovasi</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary w-full">Kelola Pengguna</a>
                @endif
            </div>
        </section>
    </div>
@endsection
