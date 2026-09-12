<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">

    <head>
        @include('partials.head')
    </head>

    <body class="bg-body m-0 vh-100 d-flex flex-column overflow-hidden">
        
        <header class="bg-dark text-light p-3 d-flex align-items-center justify-content-between border-bottom">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('assets/img/dark-logo.png') }}" alt="Logo" height="40">
                <div>
                    <h1 class="fs-5 fw-bold mb-0">{{ config('app.name', 'Laravel') }}</h1>
                    <p class="small text-primary mb-0">{{ $congregation->name ?? 'Unknown' }}</p>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-grow-1 p-4 overflow-y-auto">
            {{ $slot }}
        </main>

    </body>

</html>