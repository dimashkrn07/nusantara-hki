<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — Pusat Inovasi & HKI Nusantara</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-canvas text-ink font-sans antialiased">
    <a href="#konten-admin" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-lg focus:bg-deep-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-md">
        Lewati ke konten utama
    </a>

    {{-- Sidebar desktop --}}
    <aside class="hidden lg:flex lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:w-64 lg:flex-col bg-surface border-r border-border-subtle">
        @include('components.admin.nav')
    </aside>

    {{-- Drawer mobile --}}
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi admin">
        <div class="fixed inset-0 bg-deep-navy/60" @click="sidebarOpen = false" aria-hidden="true"></div>
        <aside class="relative h-full w-72 max-w-[85vw] bg-surface shadow-xl">
            @include('components.admin.nav')
        </aside>
    </div>

    <div class="lg:pl-64 min-w-0">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 bg-surface/95 backdrop-blur-sm border-b border-border-subtle">
            <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted transition-colors"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <line x1="4" x2="20" y1="7" y2="7" />
                            <line x1="4" x2="20" y1="12" y2="12" />
                            <line x1="4" x2="20" y1="17" y2="17" />
                        </svg>
                    </button>
                    <div class="min-w-0">
                        <p class="font-display text-xs font-semibold uppercase tracking-wider text-accent-amber">Panel Admin</p>
                        <h1 class="font-display text-base sm:text-lg font-bold text-deep-navy truncate">@yield('heading', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <div class="hidden sm:flex flex-col items-end leading-tight min-w-0">
                        <span class="font-display text-sm font-semibold text-deep-navy max-w-[180px] truncate">{{ auth()->user()->name }}</span>
                        <span class="text-[11px] text-ink-muted">{{ auth()->user()->email }}</span>
                    </div>
                    <span @class([
                        'inline-flex items-center rounded-full px-2.5 py-1 font-display text-xs font-semibold whitespace-nowrap',
                        'bg-status-granted-bg text-status-granted-text' => auth()->user()->isAdmin(),
                        'bg-status-terdaftar-bg text-status-terdaftar-text' => ! auth()->user()->isAdmin(),
                    ])>
                        {{ auth()->user()->roleLabel() }}
                    </span>
                </div>
            </div>
        </header>

        <main id="konten-admin" class="px-4 sm:px-6 lg:px-8 py-6 sm:py-8 min-w-0">
            @if (session('success'))
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    class="mb-5 flex items-start justify-between gap-3 rounded-xl border border-status-granted-bg bg-status-granted-bg px-4 py-3 text-sm text-status-granted-text"
                    role="status"
                >
                    <p class="font-medium">{{ session('success') }}</p>
                    <button type="button" @click="show = false" class="shrink-0 font-semibold hover:opacity-70" aria-label="Tutup pesan">Tutup</button>
                </div>
            @endif

            @if (session('error'))
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    class="mb-5 flex items-start justify-between gap-3 rounded-xl border border-status-ditolak-bg bg-status-ditolak-bg px-4 py-3 text-sm text-status-ditolak-text"
                    role="alert"
                >
                    <p class="font-medium">{{ session('error') }}</p>
                    <button type="button" @click="show = false" class="shrink-0 font-semibold hover:opacity-70" aria-label="Tutup pesan">Tutup</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-status-ditolak-bg bg-status-ditolak-bg px-4 py-3 text-sm text-status-ditolak-text" role="alert">
                    <p class="font-semibold">Periksa kembali isian formulir Anda.</p>
                    <ul class="mt-1.5 list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
