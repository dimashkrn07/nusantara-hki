@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Inovasi & HKI', 'route' => 'innovations.index', 'active' => request()->routeIs('innovations.*')],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
    ];
@endphp

<header
    x-data="{ menuOpen: false }"
    @keydown.escape.window="menuOpen = false"
    @click.outside="menuOpen = false"
    class="sticky top-0 z-40 bg-surface/95 backdrop-blur-sm border-b border-border-subtle"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue rounded-lg">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-deep-navy text-white shadow-sm group-hover:bg-royal-blue transition-colors duration-150">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                        <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                        <path d="M22 10v6" />
                    </svg>
                </span>
                <span class="flex flex-col leading-tight min-w-0">
                    <span class="font-display text-sm font-bold text-deep-navy truncate">Pusat Inovasi &amp; HKI</span>
                    <span class="text-[11px] font-medium text-ink-muted truncate">Politeknik Negeri Banjarmasin</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden xl:flex items-center gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'px-3 py-2 rounded-lg font-display text-sm font-semibold whitespace-nowrap transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue',
                            'bg-surface-muted text-deep-navy' => $item['active'],
                            'text-ink-muted hover:text-deep-navy hover:bg-surface-muted/70' => ! $item['active'],
                        ])
                        @if ($item['active']) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden xl:flex items-center shrink-0">
                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-deep-navy text-white font-display text-sm font-semibold hover:bg-royal-blue transition-colors duration-150 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" x2="3" y1="12" y2="12" />
                    </svg>
                    <span>Login Admin</span>
                </a>
            </div>

            <button
                type="button"
                @click="menuOpen = !menuOpen"
                :aria-expanded="menuOpen.toString()"
                aria-controls="menu-mobile"
                aria-label="Buka menu navigasi"
                class="xl:hidden inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-surface-muted transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue"
            >
                <svg x-show="!menuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="7" y2="7" />
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="17" y2="17" />
                </svg>
                <svg x-show="menuOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="18" x2="6" y1="6" y2="18" />
                    <line x1="6" x2="18" y1="6" y2="18" />
                </svg>
            </button>
        </div>
    </div>

    <div
        id="menu-mobile"
        x-show="menuOpen"
        x-cloak
        x-transition.opacity.duration.150ms
        class="xl:hidden border-t border-border-subtle bg-surface shadow-md"
    >
        <nav aria-label="Navigasi mobile" class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="menuOpen = false"
                    @class([
                        'px-3.5 py-2.5 rounded-lg font-display text-sm font-semibold transition-colors duration-150',
                        'bg-surface-muted text-deep-navy' => $item['active'],
                        'text-ink-muted hover:bg-surface-muted/70 hover:text-deep-navy' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2 mt-2 border-t border-border-subtle">
                <a
                    href="{{ route('login') }}"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-deep-navy text-white font-display text-sm font-semibold hover:bg-royal-blue transition-colors duration-150"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" x2="3" y1="12" y2="12" />
                    </svg>
                    <span>Login Admin</span>
                </a>
            </div>
        </nav>
    </div>
</header>
