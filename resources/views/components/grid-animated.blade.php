@props([
    'cols' => 'md:grid-cols-2 lg:grid-cols-3',
    'gap' => 'gap-6',
])

<div class="grid grid-cols-1 {{ $cols }} {{ $gap }} grid-animated" {{ $attributes }}>
    {{ $slot }}
</div>
