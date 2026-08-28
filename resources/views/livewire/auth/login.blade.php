<x-layouts::auth :title="__('Log in')">
    <div class="d-flex flex-column gap-4">
        <div class="text-center mb-2">
            <h2 class="h4 fw-bold text-white mb-1">{{ __('Log in to your account') }}</h2>
            <p class="text-muted small mb-0">{{ __('Enter your email and password below to log in') }}</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success text-center small py-2 mb-3" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="d-flex flex-column gap-3">
            @csrf

            <!-- Email Address -->
            <div class="mb-2">
                <label for="email" class="form-label text-white small">{{ __('Email address') }}</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus 
                    autocomplete="email" 
                    placeholder="email@example.com" 
                    class="form-control bg-dark border-secondary text-white shadow-none"
                >
            </div>

            <!-- Password -->
            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label text-white small mb-0">{{ __('Password') }}</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-decoration-none small text-primary">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    autocomplete="current-password" 
                    placeholder="{{ __('Password') }}" 
                    class="form-control bg-dark border-secondary text-white shadow-none"
                >
            </div>

            <div class="form-check mb-2">
                <input 
                    type="checkbox" 
                    name="remember" 
                    id="remember" 
                    class="form-check-input bg-dark border-secondary" 
                    value="1" 
                    {{ old('remember') ? 'checked' : '' }}
                >
                <label class="form-check-label text-muted small" for="remember">
                    {{ __('Remember me') }}
                </label>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" data-test="login-button">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>

        <!-- Sign up Link -->
        <div class="text-center text-muted small mt-2">
            <span>{{ __("Don't have an account?") }}</span>
            <a href="{{ route('register') }}" class="text-decoration-none text-primary fw-semibold ms-1">{{ __('Sign up') }}</a>
        </div>
    </div>
</x-layouts::auth>