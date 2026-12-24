@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="bg-gradient-to-br from-deep-navy via-royal-blue to-deep-navy text-white border-b border-deep-navy/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        @if (count($breadcrumbs) > 0)
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="flex flex-wrap items-center gap-1.5 text-xs text-slate-300">
                    @foreach ($breadcrumbs as $crumb)
                        <li class="flex items-center gap-1.5 min-w-0">
                            @if (! empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="hover:text-white transition-colors whitespace-nowrap">{{ $crumb['label'] }}</a>
                            @else
                                <span class="text-amber-300 font-medium truncate max-w-[220px] sm:max-w-md" aria-current="page">{{ $crumb['label'] }}</span>
                            @endif
                            @if (! $loop->last)
                                <svg class="h-3.5 w-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-white">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="mt-2.5 text-sm sm:text-base text-slate-200 max-w-3xl leading-relaxed">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
