@props([
    'variant' => 'dark',
])

@php
    $src = $variant === 'light'
        ? asset('assets/img/dark-logo.png')
        : asset('assets/img/light-logo.png');
@endphp

<img
    src="{{ $src }}"
    alt="{{ config('app.name', 'Laravel') }} logo"
    {{ $attributes->merge(['class' => 'd-block', 'style' => 'width: 40px; height: 40px; object-fit: contain;']) }}
>