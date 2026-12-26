@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'disabled' => false,
])

@php
    $variantClasses = [
        'primary' => 'bg-ops text-white hover:bg-ops-hover',
        'secondary' => 'border border-line-strong bg-surface text-ink hover:bg-surface-muted',
        'danger' => 'bg-danger text-white hover:bg-danger-text',
        'ghost' => 'text-ink-secondary hover:bg-surface-muted hover:text-ink',
    ];
    $sizeClasses = [
        'md' => 'min-h-10 px-4',
        'sm' => 'min-h-8 px-3',
    ];
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-md font-medium text-sm disabled:cursor-not-allowed disabled:opacity-60';

    $variant = array_key_exists($variant, $variantClasses) ? $variant : 'primary';
    $size = array_key_exists($size, $sizeClasses) ? $size : 'md';
    $buttonClasses = [$baseClasses, $variantClasses[$variant], $sizeClasses[$size]];
@endphp

@if ($href !== null && ! $disabled)
    <a href="{{ $href }}" {{ $attributes->class($buttonClasses) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($buttonClasses) }}>{{ $slot }}</button>
@endif