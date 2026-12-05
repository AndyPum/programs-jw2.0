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

    {{-- Security & Encryption Section (40% Text / 60% Vertical Carousel) --}}
    <section id="security" class="bg-body-tertiary border-top border-bottom py-5">
        <div class="container py-3">
            <div class="row align-items-center g-4 g-lg-5">
                {{-- Left Column (~40%): Security Overview --}}
                <div class="col-lg-5 text-center text-lg-start">
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3 fw-semibold">
                        <i class="bi bi-shield-lock-fill me-1"></i> {{ __('Enterprise-Grade Security') }}
                    </span>

                    <h2 class="h2 fw-bold mb-3">
                        {{ __('Your Congregation Data Stays Private & Encrypted') }}
                    </h2>

                    <p class="text-body-secondary mb-4">
                        {{ __('Built with modern cryptographic standards and strict access isolation so schedules, brother records, and announcements remain protected at every layer.') }}
                    </p>

                    <div class="d-flex flex-column gap-2 small text-body-secondary text-start">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>{{ __('End-to-end TLS 1.3 transport protection') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>{{ __('AES-256 encryption for sensitive stored records') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>{{ __('Zero third-party data sharing or tracking') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Right Column (~60%): Vertical Carousel --}}
                <div class="col-lg-7">
                    <div id="securityVerticalCarousel" class="carousel slide carousel-vertical d-flex align-items-center gap-3" data-bs-ride="carousel" data-bs-interval="4000">
                        <div class="carousel-inner flex-grow-1 rounded-3 border bg-body shadow-sm">
                            <div class="carousel-item active">
                                <div class="p-4 p-md-5 d-flex flex-column justify-content-center h-100">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                            <i class="bi bi-lock-fill fs-4"></i>
                                        </div>
                                        <div>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ __('AES-256 & TLS 1.3') }}</span>
                                            <h3 class="h5 fw-bold mb-0">{{ __('Strong Encryption Everywhere') }}</h3>
                                        </div>
                                    </div>
                                    <p class="text-body-secondary mb-0">
                                        {{ __('All traffic between your browser and our servers is secured with modern TLS 1.3 encryption, while sensitive congregation data is encrypted at rest using industry-standard AES-256 ciphers.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="carousel-item">
                                <div class="p-4 p-md-5 d-flex flex-column justify-content-center h-100">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                            <i class="bi bi-key-fill fs-4"></i>
                                        </div>
                                        <div>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ __('Argon2id / Bcrypt') }}</span>
                                            <h3 class="h5 fw-bold mb-0">{{ __('Hardened Account Protection') }}</h3>
                                        </div>
                                    </div>
                                    <p class="text-body-secondary mb-0">
                                        {{ __('Passwords are never stored in plain text—every credential is salted and hashed with modern memory-hard algorithms, backed by CSRF tokens, strict session protection, and rate-limited logins.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="carousel-item">
                                <div class="p-4 p-md-5 d-flex flex-column justify-content-center h-100">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="rounded-3 bg-info-subtle text-info-emphasis d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                            <i class="bi bi-diagram-3-fill fs-4"></i>
                                        </div>
                                        <div>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ __('Tenant Isolation & RBAC') }}</span>
                                            <h3 class="h5 fw-bold mb-0">{{ __('Strict Congregation Access Control') }}</h3>
                                        </div>
                                    </div>
                                    <p class="text-body-secondary mb-0">
                                        {{ __('Each congregation operates in an isolated data scope with role-based permissions, ensuring only authorized elders or coordinators can view or modify sensitive assignments.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="carousel-item">
                                <div class="p-4 p-md-5 d-flex flex-column justify-content-center h-100">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="rounded-3 bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                            <i class="bi bi-cloud-check-fill fs-4"></i>
                                        </div>
                                        <div>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ __('Automated Snapshots') }}</span>
                                            <h3 class="h5 fw-bold mb-0">{{ __('Encrypted Backups & High Reliability') }}</h3>
                                        </div>
                                    </div>
                                    <p class="text-body-secondary mb-0">
                                        {{ __('Continuous encrypted backups and active firewall protection safeguard your midweek schedules and directory records against accidental loss or unauthorized access.') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column align-items-center gap-2 flex-shrink-0">
                            <button class="btn btn-outline-secondary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" type="button" data-bs-target="#securityVerticalCarousel" data-bs-slide="prev" aria-label="{{ __('Previous security feature') }}">
                                <i class="bi bi-chevron-up"></i>
                            </button>

                            <div class="carousel-indicators position-static d-flex flex-column align-items-center m-0 gap-2">
                                <button type="button" data-bs-target="#securityVerticalCarousel" data-bs-slide-to="0" class="active rounded-pill" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#securityVerticalCarousel" data-bs-slide-to="1" class="rounded-pill" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#securityVerticalCarousel" data-bs-slide-to="2" class="rounded-pill" aria-label="Slide 3"></button>
                                <button type="button" data-bs-target="#securityVerticalCarousel" data-bs-slide-to="3" class="rounded-pill" aria-label="Slide 4"></button>
                            </div>

                            <button class="btn btn-outline-secondary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" type="button" data-bs-target="#securityVerticalCarousel" data-bs-slide="next" aria-label="{{ __('Next security feature') }}">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Multilingual / Expanding Languages Section --}}
    <section id="languages" class="container py-5">
        <div class="row align-items-center g-4 g-lg-5">
            {{-- Left Column: Message --}}
            <div class="col-lg-6 text-center text-lg-start">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-translate me-1"></i> {{ __('Expanding Global Access') }}
                </span>

                <h2 class="h2 fw-bold mb-3">
                    {{ __('Built for Congregations in Every Language') }}
                </h2>

                <p class="text-body-secondary mb-4">
                    {{ __('We are actively translating the platform and adding new languages continuously so every congregation—regardless of region or native tongue—can organize meetings and share announcements comfortably in their own language.') }}
                </p>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 small text-body-secondary">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-globe2 text-primary"></i>
                        <span>{{ __('Full interface & board localization') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill text-success"></i>
                        <span>{{ __('New languages added regularly') }}</span>
                    </div>
                </div>
            </div>

            {{-- Right Column: Language Showcase Card --}}
            <div class="col-lg-6">
                <div class="card bg-body-tertiary border shadow-sm">
                    <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                        <span class="fw-semibold small text-body-secondary">
                            <i class="bi bi-chat-square-text-fill text-primary me-2"></i>{{ __('Supported & Upcoming Languages') }}
                        </span>
                        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">
                            {{ __('Growing Library') }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="badge bg-body text-body border px-3 py-2 fs-6 fw-medium">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> English
                            </span>
                            <span class="badge bg-body text-body border px-3 py-2 fs-6 fw-medium">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Español
                            </span>
                            <span class="badge bg-body text-body border px-3 py-2 fs-6 fw-medium">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Português
                            </span>
                            <span class="badge bg-body text-body border px-3 py-2 fs-6 fw-medium">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Français
                            </span>
                            <span class="badge bg-body text-body border px-3 py-2 fs-6 fw-medium">
                                <i class="bi bi-hourglass-split text-warning me-1"></i> Deutsch
                            </span>
                            <span class="badge bg-body text-body border px-3 py-2 fs-6 fw-medium">
                                <i class="bi bi-hourglass-split text-warning me-1"></i> Italiano
                            </span>
                            <span class="badge bg-body text-body border px-3 py-2 fs-6 fw-medium">
                                <i class="bi bi-hourglass-split text-warning me-1"></i> Tagalog
                            </span>
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-3 py-2 fs-6 fw-semibold">
                                <i class="bi bi-plus-lg me-1"></i> {{ __('More Coming Soon') }}
                            </span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between pt-3 border-top small text-body-secondary">
                            <span>
                                <i class="bi bi-check-circle-fill text-success me-1"></i> {{ __('Available now') }}
                                <span class="mx-2">•</span>
                                <i class="bi bi-hourglass-split text-warning me-1"></i> {{ __('In translation') }}
                            </span>
                            <span class="fw-semibold text-body">
                                {{ __('100% Free') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Custom Feature Request Section --}}
    <section id="feature-requests" class="bg-body-tertiary border-top border-bottom py-5">
        <div class="container py-3">
            <div class="row align-items-center g-4 g-lg-5">
                {{-- Left Column: 3-Step Visual Workflow --}}
                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="card bg-body border shadow-sm">
                        <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                            <span class="fw-semibold small text-body-secondary">
                                <i class="bi bi-lightbulb-fill text-warning me-2"></i>{{ __('Community-Driven Roadmap') }}
                            </span>
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">
                                {{ __('Fast Turnaround') }}
                            </span>
                        </div>

                        <div class="card-body p-4">
                            <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
                                <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="bi bi-chat-left-text-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ __('1. Share What Your Congregation Needs') }}</div>
                                    <div class="small text-body-secondary">
                                        {{ __('Tell us about a workflow, report, or assignment tool that would make your weekly routine easier.') }}
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
                                <div class="rounded-3 bg-info-subtle text-info-emphasis d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="bi bi-code-slash"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ __('2. We Design & Build It Quickly') }}</div>
                                    <div class="small text-body-secondary">
                                        {{ __('We review every suggestion directly and prioritize practical features that help real congregations.') }}
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="bi bi-rocket-takeoff-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ __('3. Released Free for Everyone') }}</div>
                                    <div class="small text-body-secondary">
                                        {{ __('Once ready, the new tool goes live across the platform at zero cost for all congregations.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Headline & CTA --}}
                <div class="col-lg-6 order-1 order-lg-2 text-center text-lg-start">
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3 fw-semibold">
                        <i class="bi bi-wrench-adjustable-circle me-1"></i> {{ __('Built Around Your Needs') }}
                    </span>

                    <h2 class="h2 fw-bold mb-3">
                        {{ __('Missing a Feature? Ask and We Will Build It') }}
                    </h2>

                    <p class="text-body-secondary mb-4">
                        {{ __('Every congregation has its own way of organizing tasks. If you need a function that is not available yet, send us your request—we actively listen to feedback and work to build and release requested tools as soon as possible.') }}
                    </p>

                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                        @if (Route::has('feature-requests.create'))
                            <a href="{{ route('feature-requests.create') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                                <i class="bi bi-send-fill me-2"></i>{{ __('Request a Feature') }}
                            </a>
                        @else
                            <a href="mailto:{{ config('mail.from.address', 'support@example.com') }}?subject={{ urlencode(__('Feature Request')) }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                                <i class="bi bi-send-fill me-2"></i>{{ __('Request a Feature') }}
                            </a>
                        @endif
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
                        <h2 class="h3 fw-bold mb-3">{{ __('Completely Free, Made With Love') }}</h2>
                        <p class="text-body-secondary mb-4">
                            {{ __('This tool was created by brothers to help congregations stay organized without financial barriers. Enjoy unlimited access to all features—no trials, no credit cards, and no paywalls.') }}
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
