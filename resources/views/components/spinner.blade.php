@props([
    'brand' => false,
    'size' => 'md',
])

@php
    $spinnerClass = $brand ? 'spinner brand' : 'spinner';
    $sizeClass = match($size) {
        'sm' => 'w-6 h-6',
        'md' => 'w-10 h-10',
        'lg' => 'w-16 h-16',
        'xl' => 'w-20 h-20',
        default => 'w-10 h-10',
    };
@endphp

<div class="{{ $spinnerClass }} {{ $sizeClass }}" {{ $attributes }}></div>
