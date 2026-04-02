@props([
    'content' => '',
])

<div class="tooltip" {{ $attributes }}>
    {{ $slot }}
    <div class="tooltip-content">
        {{ $content }}
    </div>
</div>
