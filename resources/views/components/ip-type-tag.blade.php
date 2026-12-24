@props([
    'type' => 'hak_cipta',
])

@php
    $label = \App\Support\PortalDummyData::ipTypeLabel($type);
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-md bg-surface-muted border border-border-subtle px-2.5 py-0.5 font-display text-xs font-semibold text-royal-blue whitespace-nowrap',
]) }}>
    {{ $label }}
</span>
