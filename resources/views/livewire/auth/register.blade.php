<x-layouts::auth :title="__('Register')">
    <div class="d-flex flex-column gap-4">
        <div class="text-center mb-2">
            <h2 class="h4 fw-bold text-white mb-1">{{ __('Create an account') }}</h2>
            <p class="text-muted small mb-0">{{ __('Enter your details below to create your account') }}</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success text-center small py-2 mb-3" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="d-flex flex-column gap-3">
            @csrf

            <div class="mb-2">
                <label for="name" class="form-label text-white small">{{ __('Name') }}</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus 
                    autocomplete="name" 
                    placeholder="{{ __('Full name') }}" 
                    class="form-control bg-dark border-secondary text-white shadow-none"
                >
            </div>

            <div class="mb-2">
                <label for="email" class="form-label text-white small">{{ __('Email address') }}</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autocomplete="email" 
                    placeholder="email@example.com" 
                    class="form-control bg-dark border-secondary text-white shadow-none"
                >
            </div>

            <div class="mb-2">
                <label for="password" class="form-label text-white small">{{ __('Password') }}</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    autocomplete="new-password" 
                    placeholder="{{ __('Password') }}" 
                    class="form-control bg-dark border-secondary text-white shadow-none"
                >
            </div>

            <div class="mb-2">
                <label for="password_confirmation" class="form-label text-white small">{{ __('Confirm password') }}</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required 
                    autocomplete="new-password" 
                    placeholder="{{ __('Confirm password') }}" 
                    class="form-control bg-dark border-secondary text-white shadow-none"
                >
            </div>

            <div class="d-grid mt-2">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" data-test="register-user-button">
                    {{ __('Create account') }}
                </button>
            </div>
        </form>

        <!-- Login Link -->
        <div class="text-center text-muted small mt-2">
            <span>{{ __('Already have an account?') }}</span>
            <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-semibold ms-1">{{ __('Log in') }}</a>
        </div>
    </div>
</x-layouts::auth>