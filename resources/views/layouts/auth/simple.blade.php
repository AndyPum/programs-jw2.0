<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark" data-bs-theme="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-vh-100 bg-body text-body antialiased" style="background-image: url('{{ asset('assets/img/login-image.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;">
        <div class="d-flex min-vh-100 flex-column align-items-center justify-content-center gap-4 p-4 p-md-5" style="z-index: 3;">
            <div class="w-100 bg-dark border border-secondary p-4 p-md-5 rounded-3" style="max-width: 400px;">
                <div class="d-flex flex-column align-items-center gap-2 mb-4">
                    <div class="position-relative overflow-hidden d-flex flex-column align-items-center justify-content-center gap-2 text-decoration-none rounded-3 w-100" style="height: 120px;">
                        <div class="position-absolute top-0 start-0 w-100 h-100"></div>
                        <span class="position-relative d-flex align-items-center justify-content-center rounded bg-dark text-white p-1 mb-1" style="width: 42px; height: 42px; z-index: 2;">
                            <x-app-logo style="width: 42px; height: 42px;" class="fill-current text-white" />
                        </span>
                        <span class="text-bold fs-4" style="z-index: 2;">{{ config('app.name', 'Laravel') }}</span>
                    </div>
                </div>
                <div class="d-flex flex-column gap-4">
                    {{ $slot }}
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