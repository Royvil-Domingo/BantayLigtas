@props([
    'padded' => true,
])

<div {{ $attributes->class('rounded-md border border-line bg-surface') }}>
    @isset($header)
        <div class="border-b border-line p-4">{{ $header }}</div>
    @endisset

    <div @class(['p-4' => $padded])>{{ $slot }}</div>

    @isset($footer)
        <div class="border-t border-line p-4">{{ $footer }}</div>
    @endisset
</div>