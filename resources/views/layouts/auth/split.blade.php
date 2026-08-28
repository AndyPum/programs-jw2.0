<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-vh-100 bg-body text-body antialiased m-0">
        <div class="container-fluid min-vh-100 p-0 d-grid d-lg-grid" style="grid-template-columns: 1fr; background-image: url('{{ asset('assets/img/login-image.jpg') }}');">
            <div class="row g-0 min-vh-100">
                <!-- Left Column (Brand, Quote & Background Image - Desktop Only) -->
                <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative overflow-hidden" style="background-image: url('{{ asset('assets/img/login-image.jpg') }}'); background-size: cover; background-position: center;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark" style="opacity: 0.65; z-index: 1;"></div>
                    
                    <a href="{{ route('home') }}" class="position-relative d-flex align-items-center gap-2 text-decoration-none text-white fs-5 fw-medium" style="z-index: 2;">
                        <span class="d-flex align-items-center justify-content-center bg-secondary rounded p-1" style="width: 40px; height: 40px;">
                            <x-app-logo-icon style="width: 24px; height: 24px;" class="fill-current text-white" />
                        </span>
                        {{ config('app.name', 'Laravel') }}
                    </a>

                    @php
                        [$message, $author] = str(Illuminate\Foundation\Inspiring::quotes()->random())->explode('-');
                    @endphp

                    <div class="position-relative mt-auto" style="z-index: 2;">
                        <blockquote class="mb-0">
                            <p class="fs-4 fw-semibold mb-2">&ldquo;{{ trim($message) }}&rdquo;</p>
                            <footer class="text-muted fs-6">{{ trim($author) }}</footer>
                        </blockquote>
                    </div>
                </div>

                <!-- Right Column (Slot / Form Content) -->
                <div class="col-12 col-lg-6 d-flex align-items-center justify-content-center p-4 p-lg-5">
                    <div class="w-100 mx-auto" style="max-width: 350px;">
                        <!-- Mobile Brand Logo -->
                        <div class="d-flex flex-column align-items-center mb-4 d-lg-none">
                            <a href="{{ route('home') }}" class="d-flex flex-column align-items-center gap-2 text-decoration-none">
                                <span class="d-flex align-items-center justify-content-center bg-secondary rounded p-1" style="width: 36px; height: 36px;">
                                    <x-app-logo-icon style="width: 24px; height: 24px;" class="fill-current text-white" />
                                </span>
                                <span class="visually-hidden">{{ config('app.name', 'Laravel') }}</span>
                            </a>
                        </div>
                        
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

        @persist('toast')
            <div aria-live="polite" aria-atomic="true" class="position-relative">
                <div class="toast-container position-fixed bottom-0 end-0 p-3"></div>
            </div>
        @endpersist
    </body>
</html>