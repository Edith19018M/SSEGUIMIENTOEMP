@props([
    'type' => 'info',
    'pulse' => false,
])

@php
    $typeClasses = match($type) {
        'success' => 'badge badge-success',
        'warning' => 'badge badge-warning',
        'error' => 'badge badge-error',
        'info' => 'badge badge-info',
        default => 'badge badge-info',
    };
    
    $pulseClass = $pulse ? 'pulse' : '';
@endphp

<span class="{{ $typeClasses }} {{ $pulseClass }}" {{ $attributes }}>
    {{ $slot }}
</span>
