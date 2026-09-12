<div>
    <div class="d-flex flex-column gap-4">
        <div class="text-center mb-2">
            <h2 class="h4 fw-bold text-white mb-1">{{ __('Enter Congregation Access Code') }}</h2>
            <p class="text-muted small mb-0">{{ __('Enter your 6-digit access code below') }}</p>
        </div>

        <form wire:submit.prevent="verify" class="d-flex flex-column gap-3">
            <div>
                <input 
                    type="text" 
                    maxlength="6"
                    wire:model="code" 
                    class="form-control form-control-lg bg-dark border-secondary text-white text-center shadow-none fs-2 tracking-widest"
                    placeholder="123456"
                    autofocus
                >
                @error('code') 
                    <span class="text-danger small mt-2 d-block text-center">{{ $message }}</span> 
                @enderror
            </div>

            <div class="d-grid mt-2">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    {{ __('Access Board') }}
                </button>
            </div>
        </form>
    </div>
</div>