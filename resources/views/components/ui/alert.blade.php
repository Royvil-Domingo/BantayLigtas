@props([
    'variant' => 'info',
    'title' => null,
    'announce' => true,
])

@php
    $variantClasses = [
        'success' => 'border-success-border border-l-success bg-success-subtle text-success-text',
        'info' => 'border-info-border border-l-info bg-info-subtle text-info-text',
        'warning' => 'border-warning-border border-l-warning bg-warning-subtle text-warning-text',
        'danger' => 'border-danger-border border-l-danger bg-danger-subtle text-danger-text',
    ];

    $variant = array_key_exists($variant, $variantClasses) ? $variant : 'info';
@endphp

<div @if ($announce) role="{{ $variant === 'danger' ? 'alert' : 'status' }}" @endif
     {{ $attributes->class(['rounded-md border border-l-4 px-4 py-3 text-sm', $variantClasses[$variant]]) }}>
    @if ($title !== null)
        <span class="font-semibold">{{ $title }}</span> {{ $slot }}
    @else
        {{ $slot }}
    @endif
</div>