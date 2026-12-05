@props([
    'sidebar' => false,
])

<a href="{{ $attributes->get('href', '#') }}" {{ $attributes->merge(['class' => 'd-flex align-items-center gap-2 text-decoration-none link-body-emphasis']) }}>
    <div class="d-flex align-items-center justify-content-center rounded overflow-hidden flex-shrink-0" style="width: 40px; height: 40px;">
        <x-app-logo-icon variant="dark" class="logo-img-light" />
        <x-app-logo-icon variant="light" class="logo-img-dark" />
    </div>

    <span class="fs-5 fw-bold text-truncate">
        {{ config('app.name', 'Laravel') }}
    </span>
</a>

<style>
    .logo-img-dark {
        display: none !important;
    }

    [data-bs-theme="dark"] .logo-img-light {
        display: none !important;
    }

    [data-bs-theme="dark"] .logo-img-dark {
        display: block !important;
    }
</style>