<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">

    <head>
        @include('partials.head')
    </head>

    <body class="bg-body m-0">
        <div class="d-flex vh-100 overflow-hidden">

            <div class="d-flex flex-column flex-shrink-0 p-3 bg-body border-end overflow-y-auto" style="width: 280px; height: 100vh;">
                <a href="{{ route('home') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none">
                    <x-app-logo :href="route('home')" style="height: 32px;" />
                </a>
                <hr>

                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : 'link-body-emphasis' }}" aria-current="page">
                            <i class="bi bi-house-door me-2"></i>
                            {{ __('Home') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('midweek-meetings.index') }}" class="nav-link {{ request()->routeIs('midweek-meetings.index') ? 'active' : 'link-body-emphasis' }}" aria-current="page">
                            <i class="bi bi-card-heading me-2"></i>
                            {{ __('Midweek Meetings') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('brothers.index') }}" class="nav-link {{ request()->routeIs('brothers.index') ? 'active' : 'link-body-emphasis' }}" aria-current="page">
                            <i class="bi bi-person me-2"></i>
                            {{ __('Brothers') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('midweek-meetings.index') }}" class="nav-link {{ request()->routeIs('midweek-meetings.index') ? 'active' : 'link-body-emphasis' }}" aria-current="page">
                            <i class="bi bi-clipboard me-2"></i>
                            {{ __('Board') }}
                        </a>
                    </li>
                </ul>

                <hr>
                <div class="d-flex flex-column gap-1 mb-3">
                    <a href="https://github.com/laravel/livewire-starter-kit" target="_blank" class="link-body-emphasis text-decoration-none small">
                        {{ __('Repository') }}
                    </a>
                    <a href="https://laravel.com/docs/starter-kits#livewire" target="_blank" class="link-body-emphasis text-decoration-none small">
                        {{ __('Documentation') }}
                    </a>
                </div>

                <hr>

                <!-- Desktop User Menu Dropdown -->
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 12px;">
                            {{ auth()->user()->initials() }}
                        </div>
                        <strong>{{ auth()->user()->name }}</strong>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('Settings') }}</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger" data-test="logout-button">{{ __('Log out') }}</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Content Area (Scrollable independently) -->
            <div class="flex-grow-1 p-4 overflow-y-auto" style="height: 100vh;">
                {{ $slot }}
            </div>

        </div>

        @persist('toast')
            <div aria-live="polite" aria-atomic="true" class="position-relative">
                <div class="toast-container position-fixed bottom-0 end-0 p-3"></div>
            </div>
        @endpersist
    </body>

</html>
