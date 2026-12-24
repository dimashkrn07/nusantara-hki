@props([
    'variant' => 'innovation',
    'label' => null,
    'imagePath' => null,
    'alt' => '',
    'aspect' => 'aspect-[16/10]',
])

@php
    $theme = match ($variant) {
        'news' => 'from-royal-blue via-[#194f8a] to-deep-navy text-sky-100',
        'facility' => 'from-slate-700 via-royal-blue to-deep-navy text-slate-100',
        'portrait' => 'from-deep-navy via-royal-blue to-[#1e4f8a] text-amber-200',
        default => 'from-deep-navy via-royal-blue to-[#1d4e89] text-slate-100',
    };

    $hasImage = $imagePath && \App\Support\UploadStorage::exists($imagePath);
    $imageUrl = $hasImage ? \App\Support\UploadStorage::url($imagePath) : null;
@endphp

<div {{ $attributes->merge([
    'class' => "relative w-full {$aspect} overflow-hidden bg-gradient-to-br {$theme} flex items-center justify-center",
]) }}>
    @if ($hasImage && $imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $alt }}" loading="lazy" class="h-full w-full object-cover">
    @else
        <div class="absolute inset-0 opacity-15" aria-hidden="true">
            <svg class="h-full w-full" viewBox="0 0 240 150" preserveAspectRatio="xMidYMid slice" fill="none">
                <circle cx="205" cy="24" r="56" stroke="currentColor" stroke-width="1.5" />
                <circle cx="32" cy="132" r="44" stroke="currentColor" stroke-width="1.2" />
                <path d="M0 110 L65 75 L130 98 L195 55 L240 72" stroke="currentColor" stroke-width="1.2" />
            </svg>
        </div>
        <div class="relative z-10 flex flex-col items-center gap-2 px-4 text-center">
            @switch($variant)
                @case('news')
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 backdrop-blur-[1px]">
                        <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                            <path d="M18 14h-8" />
                            <path d="M15 18h-5" />
                            <path d="M10 6h8v4h-8V6Z" />
                        </svg>
                    </span>
                    @break
                @case('facility')
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                        <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21h18" />
                            <path d="M5 21V7l8-4v18" />
                            <path d="M19 21V11l-6-4" />
                            <path d="M9 9v.01" />
                            <path d="M9 12v.01" />
                            <path d="M9 15v.01" />
                            <path d="M9 18v.01" />
                        </svg>
                    </span>
                    @break
                @case('portrait')
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/15 border border-white/25">
                        <svg class="h-9 w-9 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </span>
                    @break
                @default
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                        <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5" />
                            <path d="M9 18h6" />
                            <path d="M10 22h4" />
                        </svg>
                    </span>
            @endswitch
            @if ($label)
                <span class="font-display text-xs font-medium tracking-wide text-white/90 line-clamp-1">{{ $label }}</span>
            @endif
        </div>
    @endif
</div>
