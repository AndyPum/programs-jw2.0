<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">

    <head>
        @include('partials.head')
    </head>

    <body class="bg-body m-0">
        <div class="flex-grow-1 overflow-y-auto" style="height: 100vh;">
            {{ $slot }}
        </div>

        @persist('toast')
            <div aria-live="polite" aria-atomic="true" class="position-relative">
                <div class="toast-container position-fixed bottom-0 end-0 p-3"></div>
            </div>
        @endpersist
    </body>

</html>
