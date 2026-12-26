@props([
    'name',
    'label',
    'type' => 'text',
    'hint' => null,
    'required' => false,
    'error' => null,
])

@php
    $id = $attributes->get('id', $name);
    $errorText = $error ?? (isset($errors) ? $errors->first($name) : null);
    $describedBy = array_filter([
        $hint !== null ? $id . '-hint' : null,
        $errorText !== null && $errorText !== '' ? $id . '-error' : null,
    ]);
    $hasValue = ! in_array($type, ['password', 'file'], true);
    $value = $hasValue ? old($name, $attributes->get('value')) : null;
@endphp

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-ink">
        {{ $label }}@if ($required) <span aria-hidden="true" class="text-danger-text">*</span>@endif
    </label>

    @if ($hint !== null)
        <p id="{{ $id }}-hint" class="mt-1 text-sm text-ink-muted">{{ $hint }}</p>
    @endif

    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
           @if ($required) required @endif
           @if ($errorText !== null && $errorText !== '') aria-invalid="true" @endif
           @if ($describedBy !== []) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
           @if ($hasValue) value="{{ $value }}" @endif
           {{ $attributes->except(['id', 'value'])->class('mt-1 block w-full') }}>

    @if ($errorText !== null && $errorText !== '')
        <p id="{{ $id }}-error" class="mt-1 text-sm font-medium text-danger-text">{{ $errorText }}</p>
    @endif
</div>