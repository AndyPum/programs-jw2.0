<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark" data-bs-theme="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-vh-100 bg-body text-body antialiased m-0">
        <div class="d-flex min-vh-100 flex-column align-items-center justify-content-center p-4 p-md-5 bg-dark">
            <div class="w-100" style="max-width: 440px;">
                <div class="d-flex flex-column align-items-center gap-4">
                    <a href="{{ route('home') }}" class="d-flex flex-column align-items-center gap-2 text-decoration-none">
                        <span class="d-flex align-items-center justify-content-center rounded bg-secondary p-1" style="width: 36px; height: 36px;">
                            <x-app-logo-icon style="width: 24px; height: 24px;" class="fill-current text-white" />
                        </span>
                        <span class="visually-hidden">{{ config('app.name', 'Laravel') }}</span>
                    </a>

                    <div class="w-100">
                        <div class="card bg-stone-950 border-secondary text-white shadow-sm rounded-4">
                            <div class="card-body p-4 p-md-5">
                                {{ $slot }}
                            </div>
                        </div>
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