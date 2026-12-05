@props([
    'variant' => 'dark',
])

@php
    $src = $variant === 'light'
        ? asset('assets/img/light-logo.png')
        : asset('assets/img/dark-logo.png');
@endphp

<img
    src="{{ $src }}"
    alt="{{ config('app.name', 'Laravel') }} logo"
    {{ $attributes->merge(['class' => 'd-block', 'style' => 'width: 40px; height: 40px; object-fit: contain;']) }}
>