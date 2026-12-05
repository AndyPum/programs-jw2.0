<div class="container py-5">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
        <div class="col">
            <a href="{{ route('midweek-meetings.index') }}" class="card bg-dark border-secondary text-decoration-none h-100 shadow-sm transition-hover">
                <div class="card-body text-center p-4 d-flex flex-column align-items-center justify-content-center">
                    <div class="d-flex align-items-center justify-content-center mb-3 w-75">
                        <img src="{{ asset('assets/img/midweek-meeting.png') }}" alt="Logo" class="img-fluid" style="max-width: 100%; max-height: 100%;">
                    </div>
                    <h2 class="h2 fw-bold text-white mb-2">{{ __('Midweek Meetings') }}</h2>
                    <p class="text-muted mb-0">{{ __('Schedule and manage midweek meetings') }}</p>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('brothers.index') }}" class="card bg-dark border-secondary text-decoration-none h-100 shadow-sm transition-hover">
                <div class="card-body text-center p-4 d-flex flex-column align-items-center justify-content-center">
                    <div class="d-flex align-items-center justify-content-center mb-3 w-75">
                        <img src="{{ asset('assets/img/brothers.png') }}" alt="Logo" class="img-fluid" style="max-width: 100%; max-height: 100%;">
                    </div>
                    <h2 class="h2 fw-bold text-white mb-2">{{ __('Brothers') }}</h2>
                    <p class="text-muted mb-0">{{ __('Manage the congregation brothers') }}</p>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('board.index', Auth::user()->brother->congregation->slug) }}" class="card bg-dark border-secondary text-decoration-none h-100 shadow-sm transition-hover">
                <div class="card-body text-center p-4 d-flex flex-column align-items-center justify-content-center">
                    <div class="d-flex align-items-center justify-content-center mb-3 w-75">
                        <img src="{{ asset('assets/img/board-icon.png') }}" alt="Logo" class="img-fluid" style="max-width: 100%; max-height: 100%;">
                    </div>
                    <h2 class="h2 fw-bold text-white mb-2">{{ __('Board') }}</h2>
                    <p class="text-muted mb-0">{{ __('Manage the congregation board') }}</p>
                </div>
            </a>
        </div>
    </div>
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