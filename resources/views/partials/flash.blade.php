@php
    $flashStyles = [
        'success' => [
            'label' => 'Success',
            'variant' => 'success',
        ],
        'error' => [
            'label' => 'Error',
            'variant' => 'danger',
        ],
        'warning' => [
            'label' => 'Warning',
            'variant' => 'warning',
        ],
        'info' => [
            'label' => 'Information',
            'variant' => 'info',
        ],
    ];
@endphp

@foreach ($flashStyles as $key => $style)
    @php($message = session($key))
    @if (is_string($message) && $message !== '')
        <x-ui.alert :variant="$style['variant']" :title="$style['label']" class="mb-4">{{ $message }}</x-ui.alert>
    @endif
@endforeach