@props([
    'variant' => 'primary',
    'size' => 'md',
    'animated' => false,
    'disabled' => false,
    'type' => 'button',
])

@php
    $variantClasses = match($variant) {
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'cta-red' => 'btn-cta btn-cta-red',
        'cta-orange' => 'btn-cta btn-cta-orange',
        'cta-green' => 'btn-cta btn-cta-green',
        default => 'btn-primary',
    };
    
    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1 text-sm',
        'md' => 'px-4 py-2',
        'lg' => 'px-6 py-3 text-lg',
        'xl' => 'px-8 py-4 text-xl',
        default => 'px-4 py-2',
    };
    
    $animationClass = $animated ? 'animate-slide-up' : '';
    $disabledAttr = $disabled ? 'disabled' : '';
@endphp

<button 
    type="{{ $type }}"
    class="{{ $variantClasses }} {{ $sizeClasses }} {{ $animationClass }}"
    {{ $disabledAttr }}
    {{ $attributes }}
>
    {{ $slot }}
</button>
