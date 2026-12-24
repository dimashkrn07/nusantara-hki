@props([
    'status' => 'draft',
    'showDot' => true,
])

@php
    $meta = \App\Support\PortalDummyData::ipStatusMeta($status);
@endphp

<span {{ $attributes->merge([
    'role' => 'status',
    'class' => 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-display text-xs font-semibold leading-none whitespace-nowrap ' . $meta['classes'],
]) }}>
    @if ($showDot)
        <span class="h-1.5 w-1.5 rounded-full shrink-0 {{ $meta['dot'] }}" aria-hidden="true"></span>
    @endif
    <span>{{ $meta['label'] }}</span>
</span>
