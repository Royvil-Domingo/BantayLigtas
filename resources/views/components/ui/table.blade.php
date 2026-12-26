@props([
    'caption',
])

<div {{ $attributes->class('overflow-x-auto rounded-md border border-line bg-surface') }}>
    <table class="w-full text-left text-sm">
        <caption class="sr-only">{{ $caption }}</caption>
        <thead class="border-b border-line bg-surface-muted text-xs uppercase tracking-wide text-ink-secondary">
            {{ $head ?? '' }}
        </thead>
        <tbody class="divide-y divide-line">
            {{ $slot }}
        </tbody>
    </table>
</div>