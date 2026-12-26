@props([
    'title',
    'description' => null,
])

<div {{ $attributes->class('rounded-md border border-dashed border-line-strong bg-surface px-6 py-10 text-center') }}>
    <p class="font-semibold text-ink">{{ $title }}</p>

    @if ($description !== null)
        <p class="mt-1 text-sm text-ink-secondary">{{ $description }}</p>
    @endif

    @if ($slot->hasActualContent())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>