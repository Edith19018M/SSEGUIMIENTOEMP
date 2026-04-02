@props([
    'elevated' => false,
    'interactive' => false,
    'animated' => true,
])

@php
    $classes = 'card-dashboard';
    if ($elevated) $classes .= ' elevated';
    if ($interactive) $classes .= ' interactive';
    if ($animated) $classes .= ' animate-slide-up';
@endphp

<div class="{{ $classes }}" {{ $attributes }}>
    {{ $slot }}
</div>
