@php
    $profile = \App\Support\PortalDummyData::profile();
@endphp

<footer class="bg-deep-navy text-slate-200 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3 mb-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-royal-blue text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                            <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                            <path d="M22 10v6" />
                        </svg>
                    </span>
                    <div>
                        <p class="font-display text-base font-bold text-white">{{ $profile['unit_name'] }} Poliban</p>
                        <p class="text-xs text-slate-300">{{ $profile['institution'] }}</p>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-300 max-w-md">
                    {{ $profile['address'] }}.
                </p>
            </div>

            <div class="lg:col-span-4">
                <h2 class="font-display text-sm font-semibold text-white uppercase tracking-wider mb-4">Kontak Resmi</h2>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li class="flex items-start gap-2.5">
                        <svg class="h-4 w-4 mt-0.5 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <span>Email: {{ $profile['email'] }}</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="h-4 w-4 mt-0.5 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>Telp: {{ $profile['phone'] }}</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="h-4 w-4 mt-0.5 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>{{ $profile['hours'] }}</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="font-display text-sm font-semibold text-white uppercase tracking-wider mb-4">Tautan Cepat</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('innovations.index') }}" class="text-slate-300 hover:text-white transition-colors">Katalog Inovasi &amp; HKI</a></li>
                    <li><a href="{{ route('profile') }}" class="text-slate-300 hover:text-white transition-colors">Profil &amp; Layanan HKI</a></li>
                    <li><a href="{{ route('news.index') }}" class="text-slate-300 hover:text-white transition-colors">Berita Terbaru</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="text-slate-300 hover:text-white transition-colors">Pengumuman</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="text-slate-300 hover:text-white transition-colors">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="text-slate-300 hover:text-white transition-colors">Fasilitas</a></li>
                    <li><a href="{{ route('login') }}" class="text-amber-300 hover:text-amber-200 transition-colors">Portal Admin</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-400">
            <p>&copy; 2026 Pusat Inovasi dan HKI &mdash; Politeknik Negeri Banjarmasin.</p>
            <p>Portal Akademik &amp; Katalog Kekayaan Intelektual Vokasi.</p>
        </div>
    </div>
</footer>
