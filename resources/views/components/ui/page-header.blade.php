@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<header {{ $attributes->class('mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-line pb-5') }}>
    <div class="min-w-0">
        @if ($eyebrow !== null)
            <p class="text-xs font-semibold uppercase tracking-wider text-ops">{{ $eyebrow }}</p>
        @endif

        <h1 class="mt-1">{{ $title }}</h1>

        @if ($description !== null)
            <p class="mt-1 max-w-3xl text-sm text-ink-secondary">{{ $description }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</header>