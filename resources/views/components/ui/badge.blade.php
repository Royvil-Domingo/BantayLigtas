@props([
    'variant' => 'neutral',
    'size' => 'md',
])

@php
    $variantClasses = [
        'neutral' => 'border-line-strong bg-surface-muted text-ink-secondary',
        'success' => 'border-success-border bg-success-subtle text-success-text',
        'warning' => 'border-warning-border bg-warning-subtle text-warning-text',
        'danger' => 'border-danger-border bg-danger-subtle text-danger-text',
        'info' => 'border-info-border bg-info-subtle text-info-text',
        'ops' => 'border-ops-border bg-ops-subtle text-ops',
    ];
    $sizeClasses = [
        'md' => 'inline-flex rounded-sm border px-2 py-0.5 text-xs font-medium',
        'sm' => 'inline-flex rounded-sm border px-1.5 py-0.5 text-[0.6875rem] font-medium uppercase tracking-wide',
    ];

    $variant = array_key_exists($variant, $variantClasses) ? $variant : 'neutral';
    $size = array_key_exists($size, $sizeClasses) ? $size : 'md';
@endphp

<span {{ $attributes->class([$sizeClasses[$size], $variantClasses[$variant]]) }}>{{ $slot }}</span>