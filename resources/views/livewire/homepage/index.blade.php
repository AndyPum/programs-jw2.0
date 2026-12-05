{{-- Landing / Homepage (Theme-Agnostic for Bootstrap 5 data-bs-theme) --}}
<div class="bg-body text-body min-vh-100 d-flex flex-column justify-content-between">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="bi bi-calendar2-check text-primary fs-4"></i>
                <span>{{ config('app.name', 'Congregation Manager') }}</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3 fw-semibold">
                        {{ __('Go to Dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm px-3">
                        {{ __('Log in') }}
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3 fw-semibold">
                            {{ __('Get Started Free') }}
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    {{-- Full-Width Hero Banner --}}
    <header class="bg-body-tertiary border-bottom py-5 py-lg-6 position-relative overflow-hidden">

        <div class="position-absolute top-0 start-0 w-100 h-100 pe-none" style="
            background-image: url('{{ asset('assets/img/hero-background.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.12;
            z-index: 0;
        " aria-hidden="true"></div>

        <div class="container py-4 py-lg-5 position-relative" style="z-index: 1;">
            <div class="row align-items-center g-5">
                {{-- Left Column: Headline & Call to Action --}}
                <div class="col-lg-7 text-center text-lg-start">
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3 fw-semibold">
                        <i class="bi bi-stars me-1"></i> {{ __('Totally Free Forever • No Hidden Fees') }}
                    </span>

                    <h1 class="display-4 fw-bold tracking-tight mb-3">
                        {{ __('Organize Your Congregation Effortlessly') }}
                    </h1>

                    <p class="lead text-body-secondary mb-4">
                        {{ __('A complete, streamlined platform to schedule midweek meetings, coordinate congregation brothers, and keep the information board up to date—completely free of charge.') }}
                    </p>

                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-4 fw-semibold shadow-sm">
                                <i class="bi bi-speedometer2 me-2"></i>{{ __('Open Dashboard') }}
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 fw-semibold shadow-sm">
                                    {{ __('Create Free Account') }}
                                </a>
                            @endif
                            <a href="#features" class="btn btn-outline-secondary btn-lg px-4">
                                {{ __('Explore Features') }}
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Right Column: Visual Feature Preview Card --}}
                <div class="col-lg-5">
                    <div class="card bg-body border shadow-sm">
                        <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                            <span class="fw-semibold small text-body-secondary">
                                <i class="bi bi-grid-1x2-fill text-primary me-2"></i>{{ __('Included Tools') }}
                            </span>
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill">
                                {{ __('$0 / month') }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                                <img src="{{ asset('assets/img/midweek-meeting.png') }}" alt="{{ __('Midweek Meetings') }}" width="44" height="44" class="img-fluid">
                                <div>
                                    <div class="fw-bold">{{ __('Midweek Meetings') }}</div>
                                    <div class="small text-body-secondary">{{ __('Weekly schedules & assignments') }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                                <img src="{{ asset('assets/img/brothers.png') }}" alt="{{ __('Brothers') }}" width="44" height="44" class="img-fluid">
                                <div>
                                    <div class="fw-bold">{{ __('Brothers Directory') }}</div>
                                    <div class="small text-body-secondary">{{ __('Privileges, roles & availability') }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset('assets/img/board-icon.png') }}" alt="{{ __('Board') }}" width="44" height="44" class="img-fluid">
                                <div>
                                    <div class="fw-bold">{{ __('Information Board') }}</div>
                                    <div class="small text-body-secondary">{{ __('Public congregation announcements') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Features Section --}}
    <section id="features" class="container py-5">
        <div class="text-center mb-5">
            <h2 class="h2 fw-bold mb-2">{{ __('Everything You Need in One Place') }}</h2>
            <p class="text-body-secondary mb-0">{{ __('Built to simplify weekly congregation administration') }}</p>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 justify-content-center">
            {{-- Feature 1: Midweek Meetings --}}
            <div class="col">
                <div class="card bg-body-tertiary h-100 shadow-sm transition-hover">
                    <div class="card-body text-center p-4 d-flex flex-column align-items-center justify-content-center">
                        <div class="d-flex align-items-center justify-content-center mb-3" style="height: 110px;">
                            <img src="{{ asset('assets/img/midweek-meeting.png') }}" alt="{{ __('Midweek Meetings') }}" class="img-fluid" style="max-height: 100%; max-width: 100%;">
                        </div>
                        <h3 class="h4 fw-bold mb-2">{{ __('Midweek Meetings') }}</h3>
                        <p class="text-body-secondary mb-0">
                            {{ __('Plan, assign, and organize weekly meeting parts, schedules, and student assignments with ease.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Feature 2: Brothers Management --}}
            <div class="col">
                <div class="card bg-body-tertiary h-100 shadow-sm transition-hover">
                    <div class="card-body text-center p-4 d-flex flex-column align-items-center justify-content-center">
                        <div class="d-flex align-items-center justify-content-center mb-3" style="height: 110px;">
                            <img src="{{ asset('assets/img/brothers.png') }}" alt="{{ __('Brothers') }}" class="img-fluid" style="max-height: 100%; max-width: 100%;">
                        </div>
                        <h3 class="h4 fw-bold mb-2">{{ __('Brothers Management') }}</h3>
                        <p class="text-body-secondary mb-0">
                            {{ __('Keep an organized record of congregation brothers, privileges, availability, and active roles.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Feature 3: Digital Information Board --}}
            <div class="col">
                <div class="card bg-body-tertiary h-100 shadow-sm transition-hover">
                    <div class="card-body text-center p-4 d-flex flex-column align-items-center justify-content-center">
                        <div class="d-flex align-items-center justify-content-center mb-3" style="height: 110px;">
                            <img src="{{ asset('assets/img/board-icon.png') }}" alt="{{ __('Board') }}" class="img-fluid" style="max-height: 100%; max-width: 100%;">
                        </div>
                        <h3 class="h4 fw-bold mb-2">{{ __('Digital Information Board') }}</h3>
                        <p class="text-body-secondary mb-0">
                            {{ __('Publish schedules, announcements, and congregation updates accessible anytime via a dedicated link.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- "Totally Free" Callout Banner --}}
    <section class="container py-5">
        <div class="card bg-body-tertiary shadow-sm">
            <div class="card-body p-4 p-md-5 text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <i class="bi bi-heart-fill text-primary fs-2"></i>
                        </div>
                        <h2 class="h3 fw-bold mb-3">{{ __('Completely Free, No Subscriptions') }}</h2>
                        <p class="text-body-secondary mb-4">
                            {{ __('This tool was created to help congregations stay organized without financial barriers. Enjoy unlimited access to all features—no trials, no credit cards, and no paywalls.') }}
                        </p>
                        @guest
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                                    {{ __('Start Using It Today') }}
                                </a>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-top py-4 mt-auto">
        <div class="container text-center text-body-secondary small">
            <p class="mb-0">
                &copy; {{ date('Y') }} {{ config('app.name', 'Congregation Manager') }}. {{ __('Free tools for JW congregations.') }}
            </p>
        </div>
    </footer>

</div>

<style>
    .transition-hover {
        transition: transform 0.2s ease-in-out, border-color 0.2s ease-in-out;
    }

    .transition-hover:hover {
        transform: translateY(-4px);
        border-color: var(--bs-primary) !important;
    }
</style>
