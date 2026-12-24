@php
    $user = auth()->user();

    $items = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard', 'adminOnly' => false],
        ['label' => 'Inovasi & HKI', 'route' => 'admin.innovations.index', 'pattern' => 'admin.innovations.*', 'icon' => 'innovation', 'adminOnly' => false],
        ['label' => 'Berita', 'route' => 'admin.news.index', 'pattern' => 'admin.news.*', 'icon' => 'news', 'adminOnly' => false],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'icon' => 'announcement', 'adminOnly' => false],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'icon' => 'program', 'adminOnly' => true],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'icon' => 'facility', 'adminOnly' => true],
        ['label' => 'Profil Institusi', 'route' => 'admin.profile.edit', 'pattern' => 'admin.profile.*', 'icon' => 'profile', 'adminOnly' => true],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'users', 'adminOnly' => true],
    ];
@endphp

<div class="flex h-full flex-col min-h-0">
    <div class="flex h-16 shrink-0 items-center gap-2.5 border-b border-border-subtle px-4">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-deep-navy text-white">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                <path d="M22 10v6" />
            </svg>
        </span>
        <div class="min-w-0">
            <p class="font-display text-sm font-bold text-deep-navy truncate">Pusat Inovasi &amp; HKI</p>
            <p class="text-[11px] font-medium text-ink-muted truncate">Panel Admin Nusantara</p>
        </div>
    </div>

    <nav aria-label="Navigasi panel admin" class="flex-1 overflow-y-auto px-3 py-4">
        <p class="px-3 mb-2 font-display text-[11px] font-semibold uppercase tracking-wider text-ink-subtle">Menu Utama</p>
        <ul class="space-y-1">
            @foreach ($items as $item)
                @if ($item['adminOnly'] && ! ($user?->isAdmin() ?? false))
                    @continue
                @endif
                @php $active = request()->routeIs($item['pattern']); @endphp
                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        @click="sidebarOpen = false"
                        @class([
                            'flex items-center gap-2.5 rounded-lg px-3 py-2.5 font-display text-sm font-semibold transition-colors duration-150',
                            'bg-deep-navy text-white shadow-sm' => $active,
                            'text-ink-muted hover:bg-surface-muted hover:text-deep-navy' => ! $active,
                        ])
                        @if ($active) aria-current="page" @endif
                    >
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                            @switch($item['icon'])
                                @case('dashboard')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect width="7" height="9" x="3" y="3" rx="1" />
                                        <rect width="7" height="5" x="14" y="3" rx="1" />
                                        <rect width="7" height="9" x="14" y="12" rx="1" />
                                        <rect width="7" height="5" x="3" y="16" rx="1" />
                                    </svg>
                                    @break
                                @case('innovation')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5" />
                                        <path d="M9 18h6" />
                                        <path d="M10 22h4" />
                                    </svg>
                                    @break
                                @case('news')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                                        <path d="M18 14h-8" />
                                        <path d="M15 18h-5" />
                                        <path d="M10 6h8v4h-8V6Z" />
                                    </svg>
                                    @break
                                @case('announcement')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 11h3l6-4v10l-6-4H3v-2Z" />
                                        <path d="M16 9a4 4 0 0 1 0 6" />
                                        <path d="M19 6a8 8 0 0 1 0 12" />
                                    </svg>
                                    @break
                                @case('program')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                                        <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                                    </svg>
                                    @break
                                @case('facility')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 21h18" />
                                        <path d="M5 21V7l8-4v18" />
                                        <path d="M19 21V11l-6-4" />
                                    </svg>
                                    @break
                                @case('profile')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    @break
                                @default
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                            @endswitch
                        </span>
                        <span class="truncate">{{ $item['label'] }}</span>
                        @if ($item['adminOnly'])
                            <span class="ml-auto shrink-0 rounded-full bg-accent-amber-soft px-1.5 py-0.5 text-[10px] font-semibold text-on-accent-amber-soft">Admin</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="mt-6 pt-4 border-t border-border-subtle px-3">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-semibold text-royal-blue hover:text-deep-navy transition-colors">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" x2="21" y1="14" y2="3" />
                </svg>
                <span>Lihat Portal Publik</span>
            </a>
        </div>
    </nav>

    <div class="shrink-0 border-t border-border-subtle p-3">
        <div class="rounded-lg bg-surface-muted px-3 py-2.5">
            <p class="font-display text-sm font-semibold text-deep-navy truncate">{{ $user?->name }}</p>
            <p class="text-xs text-ink-muted truncate">{{ $user?->email }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 min-h-10 px-3 py-2 rounded-lg border border-border-subtle bg-surface text-deep-navy hover:bg-status-ditolak-bg hover:text-status-ditolak-text hover:border-status-ditolak-bg font-display text-sm font-semibold transition-colors">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>
