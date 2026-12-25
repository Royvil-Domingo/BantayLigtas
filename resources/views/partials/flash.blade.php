@php
    $flashStyles = [
        'success' => [
            'label' => 'Success',
            'role' => 'status',
            'class' => 'border-success-border border-l-success bg-success-subtle text-success-text',
        ],
        'error' => [
            'label' => 'Error',
            'role' => 'alert',
            'class' => 'border-danger-border border-l-danger bg-danger-subtle text-danger-text',
        ],
        'warning' => [
            'label' => 'Warning',
            'role' => 'status',
            'class' => 'border-warning-border border-l-warning bg-warning-subtle text-warning-text',
        ],
        'info' => [
            'label' => 'Information',
            'role' => 'status',
            'class' => 'border-info-border border-l-info bg-info-subtle text-info-text',
        ],
    ];
@endphp

@foreach ($flashStyles as $key => $style)
    @php($message = session($key))
    @if (is_string($message) && $message !== '')
        <div role="{{ $style['role'] }}"
             class="mb-4 rounded-md border border-l-4 px-4 py-3 text-sm {{ $style['class'] }}">
            <p><span class="font-semibold">{{ $style['label'] }}:</span> {{ $message }}</p>
        </div>
    @endif
@endforeach