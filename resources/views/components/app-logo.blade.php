@props([
    'sidebar' => false,
])

<a href="{{ $attributes->get('href', '#') }}" class="d-flex align-items-center gap-2 text-decoration-none link-body-emphasis">
    <div class="d-flex align-items-center justify-content-center bg-dark text-white rounded" style="content: fit; width: 40px; height: 40px; min-width: 40px;">
        <x-app-logo-icon/>
    </div>
    <span class="fs-5 fw-bold text-truncate text-white">{{ config('app.name', 'Laravel') }}</span>
</a>