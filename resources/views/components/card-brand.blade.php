@props([
    'gradientHover' => false,
    'interactive' => false,
    'animated' => true,
])

@php
    $classes = 'card-brand';
    if ($gradientHover) $classes .= ' gradient-hover';
    if ($interactive) $classes .= ' interactive';
    if ($animated) $classes .= ' animate-slide-up';
@endphp

<div class="{{ $classes }}" {{ $attributes }}>
    {{ $slot }}
</div>
