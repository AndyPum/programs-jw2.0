<div class="d-flex flex-column gap-4">
    <!-- STEP 0: Selection Screen -->
    @if (is_null($registrationType))
        <div class="text-center mb-1">
            <h2 class="h4 fw-bold text-white mb-1">{{ __('Welcome') }}</h2>
            <p class="text-muted small mb-0">{{ __('How would you like to get started?') }}</p>
        </div>

        <div class="d-flex flex-column gap-3">
            <!-- Option 1: Create My Account (Individual User) -->
            <button type="button" wire:click="$set('registrationType', 'account')" class="btn btn-outline-secondary text-start p-3 rounded-3 d-flex align-items-center justify-content-between text-white border-secondary">
                <div>
                    <div class="fw-semibold text-white mb-1">
                        <i class="bi bi-person-plus text-primary me-2"></i>{{ __('Create My Account') }}
                    </div>
                    <div class="text-muted small">
                        {{ __('Join an existing congregation that is already registered.') }}
                    </div>
                </div>
                <i class="bi bi-chevron-right text-muted ms-2"></i>
            </button>

            <!-- Option 2: Add My Congregation (Admin) -->
            <button type="button" wire:click="$set('registrationType', 'congregation')" class="btn btn-outline-secondary text-start p-3 rounded-3 d-flex align-items-center justify-content-between text-white border-secondary">
                <div>
                    <div class="fw-semibold text-white mb-1">
                        <i class="bi bi-building-add text-primary me-2"></i>{{ __('Add My Congregation') }}
                    </div>
                    <div class="text-muted small">
                        {{ __('Register a new congregation and set up the administrator account.') }}
                    </div>
                </div>
                <i class="bi bi-chevron-right text-muted ms-2"></i>
            </button>
        </div>

    <!-- OPTION A: Individual Account Notice -->
    @elseif ($registrationType === 'account')
        <div class="text-center mb-1">
            <h2 class="h4 fw-bold text-white mb-1">{{ __('Account Registration') }}</h2>
            <p class="text-muted small mb-0">{{ __('Information for congregation members') }}</p>
        </div>

        <div class="p-4 rounded-3 bg-dark border border-secondary text-center d-flex flex-column gap-3">
            <div class="text-primary fs-1">
                <i class="bi bi-info-circle"></i>
            </div>
            <p class="text-white small mb-0 lh-base">
                {{ __('To get an account, please contact your congregation administrator (such as an elder or a ministerial servant). Individual accounts must be created directly by your congregation administrator.') }}
            </p>
        </div>

        <button type="button" wire:click="$set('registrationType', null)" class="btn btn-outline-secondary text-white w-100 py-2">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back to options') }}
        </button>

    <!-- OPTION B: Add Congregation Form -->
    @elseif ($registrationType === 'congregation')
        <div class="text-center mb-1">
            <h2 class="h4 fw-bold text-white mb-1">{{ __('Register Your Congregation') }}</h2>
            <p class="text-muted small mb-0">{{ __('Set up your congregation profile and administrator account') }}</p>
        </div>

        <!-- Stepper Header -->
        <div class="d-flex align-items-center justify-content-between gap-2 px-1">
            <button type="button" wire:click="goToStep(1)" class="btn btn-sm flex-fill py-2 fw-semibold rounded-3 {{ $step === 1 ? 'btn-primary' : 'btn-outline-secondary text-white' }}">
                <span class="me-1">1.</span> {{ __('Congregation') }}
            </button>

            <i class="bi bi-chevron-right text-muted small"></i>

            <button type="button" wire:click="goToStep(2)" class="btn btn-sm flex-fill py-2 fw-semibold rounded-3 {{ $step === 2 ? 'btn-primary' : 'btn-outline-secondary text-white' }}">
                <span class="me-1">2.</span> {{ __('Administrator') }}
            </button>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger small py-2 mb-0" role="alert">
                {{ __('Please check the highlighted fields and try again.') }}
            </div>
        @endif

        <form wire:submit="register" class="d-flex flex-column gap-3">
            <!-- STEP 1: Congregation Details -->
            @if ($step === 1)
                <div class="d-flex flex-column gap-3">
                    <div class="mb-1">
                        <label for="congregation_name" class="form-label text-white small">{{ __('Congregation name') }}</label>
                        <input type="text" id="congregation_name" wire:model.blur="congregation_name" required autofocus placeholder="{{ __('e.g. Central Congregation') }}" class="form-control bg-dark border-secondary text-white shadow-none @error('congregation_name') is-invalid @enderror">
                        @error('congregation_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-1">
                        <label for="city" class="form-label text-white small">{{ __('City') }}</label>
                        <input type="text" id="city" wire:model.blur="city" required placeholder="{{ __('e.g. Jalapa') }}" class="form-control bg-dark border-secondary text-white shadow-none @error('city') is-invalid @enderror">
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="access_code" class="form-label text-white small">
                            {{ __('Board access code (6 characters)') }}
                        </label>
                        <div class="input-group">
                            <input type="text" id="access_code" wire:model.live="access_code" required maxlength="6" minlength="6" placeholder="A7K9M2" style="letter-spacing: 0.2em; text-transform: uppercase;" class="form-control bg-dark border-secondary text-white shadow-none fw-semibold @error('access_code') is-invalid @enderror" disabled="disabled">
                            <button type="button" wire:click="generateAccessCode" class="btn btn-outline-secondary text-white" title="{{ __('Generate random code') }}">
                                <i class="bi bi-shuffle" wire:loading.remove wire:target="generateAccessCode"></i>
                                <span class="spinner-border spinner-border-sm" wire:loading wire:target="generateAccessCode" aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="form-text text-muted small">
                            {{ __('Share this 6-character code with brothers so they can verify access to the Information Board.') }}
                        </div>
                        @error('access_code')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" wire:click="$set('registrationType', null)" class="btn btn-outline-secondary text-white py-2 px-3" title="{{ __('Change selection') }}">
                            <i class="bi bi-arrow-left"></i>
                        </button>
                        <button type="button" wire:click="nextStep" wire:loading.attr="disabled" class="btn btn-primary flex-fill py-2 fw-semibold">
                            <span wire:loading.remove wire:target="nextStep">
                                {{ __('Next: Administrator Account') }} <i class="bi bi-arrow-right ms-1"></i>
                            </span>
                            <span wire:loading wire:target="nextStep">
                                <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                                {{ __('Checking...') }}
                            </span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- STEP 2: Administrator User Creation -->
            @if ($step === 2)
                <div class="d-flex flex-column gap-3">
                    <div class="mb-1">
                        <label for="name" class="form-label text-white small">{{ __('Administrator full name') }}</label>
                        <input type="text" id="name" wire:model.blur="name" required autofocus autocomplete="name" placeholder="{{ __('Full name') }}" class="form-control bg-dark border-secondary text-white shadow-none @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-1">
                        <label for="email" class="form-label text-white small">{{ __('Email address') }}</label>
                        <input type="email" id="email" wire:model.blur="email" required autocomplete="email" placeholder="admin@example.com" class="form-control bg-dark border-secondary text-white shadow-none @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-2 mb-1">
                        <div class="col-6">
                            <label for="age" class="form-label text-white small">{{ __('Age') }}</label>
                            <input type="number" id="age" wire:model.blur="age" required min="1" max="120" placeholder="35" class="form-control bg-dark border-secondary text-white shadow-none @error('age') is-invalid @enderror">
                            @error('age')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label for="marital_status" class="form-label text-white small">{{ __('Marital Status') }}</label>
                            <select id="marital_status" wire:model="marital_status" required class="form-select bg-dark border-secondary text-white shadow-none @error('marital_status') is-invalid @enderror">
                                <option value="0">{{ __('Single') }}</option>
                                <option value="1">{{ __('Married') }}</option>
                            </select>
                            @error('marital_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="password" class="form-label text-white small">{{ __('Password') }}</label>
                        <input type="password" id="password" wire:model="password" required autocomplete="new-password" placeholder="{{ __('Create a strong password') }}" class="form-control bg-dark border-secondary text-white shadow-none @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="password_confirmation" class="form-label text-white small">{{ __('Confirm password') }}</label>
                        <input type="password" id="password_confirmation" wire:model="password_confirmation" required autocomplete="new-password" placeholder="{{ __('Repeat password') }}" class="form-control bg-dark border-secondary text-white shadow-none">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" wire:click="previousStep" class="btn btn-outline-secondary text-white py-2 px-3">
                            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="btn btn-primary flex-fill py-2 fw-semibold" data-test="register-button">
                            <span wire:loading.remove wire:target="register">
                                {{ __('Create Congregation & Account') }}
                            </span>
                            <span wire:loading wire:target="register">
                                <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                                {{ __('Creating...') }}
                            </span>
                        </button>
                    </div>
                </div>
            @endif
        </form>
    @endif

    <!-- Login Link (Always Visible) -->
    <div class="text-center text-muted small mt-1">
        <span>{{ __('Already have an account?') }}</span>
        <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-semibold ms-1" wire:navigate>{{ __('Log in') }}</a>
    </div>
</div>