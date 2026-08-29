<div class="container-fluid py-4">

    {{-- Notification Messages --}}
    @if (session()->has('msg'))
        @if (session('msg') === 'ok')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ __('Saved successfully!') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @elseif (session('msg') === 'deleted')
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-trash-fill me-2"></i>{{ __('Record deleted.') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex gap-2 align-items-center">
            <img src="{{ asset('assets/img/brothers.png') }}" alt="Brother Icon" width="80" height="80">
            <h2 class="h4 mb-0 fw-bold">{{ __('Manage Brothers') }}</h2>
        </div>
        <button class="btn btn-primary shadow-sm" wire:click="create">
            <i class="bi bi-plus-lg"></i> {{ __('Add Brother') }}
        </button>
    </div>

    <div class="d-none d-lg-block">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0 rounded-3 overflow-hidden">
                    <thead>
                        <tr>
                            <th class="text-center bg-primary col-md-3">{{ __('Name') }}</th>
                            <th class="text-center bg-primary col-md-2">{{ __('Privilege') }}</th>
                            <th class="text-center bg-primary col-md-2">{{ __('Gender') }}</th>
                            <th class="text-center bg-primary col-md-1">{{ __('Age') }}</th>
                            <th class="text-center bg-primary col-md-1">{{ __('Married') }}</th>
                            <th class="text-center bg-primary col-md-2">{{ __('Baptized') }}</th>
                            <th class="text-center bg-primary col-md-2">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($brothers as $b)
                            <tr>
                                <td class="fw-bold text-center">{{ $b->name }}</td>
                                <td class="text-center">
                                    @php
                                        $privilegeText = match ($b->privilege) {
                                            1 => __('Elders'),
                                            2 => __('Ministerial Servants'),
                                            3 => __('Pioneer'),
                                            4 => __('Baptized'),
                                            5 => __('Publishers'),
                                            6 => __('Participant'),
                                            default => __('Unknown'),
                                        };
                                    @endphp
                                    <span class="badge bg-info text-dark">{{ $privilegeText }}</span>
                                </td>
                                <td class="text-center">{{ $b->genre == 0 ? __('Male') : __('Female') }}</td>
                                <td class="text-center">{{ $b->age ?? __('N/A') }}</td>
                                <td class="text-center">{!! $b->marital_status ? '<i class="bi bi-check-lg text-success"></i>' : '<i class="bi bi-x-lg text-danger"></i>' !!}</td>
                                <td class="text-center">{!! $b->baptized ? '<i class="bi bi-check-lg text-success"></i>' : '<i class="bi bi-x-lg text-danger"></i>' !!}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary border mb-1 w-100" wire:click="edit({{ $b->id }})">
                                        <i class="bi bi-pencil-fill"></i> {{ __('Edit') }}
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger mb-1 w-100" wire:click="confirmdelete({{ $b->id }})">
                                        <i class="bi bi-trash"></i> {{ __('Delete') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">{{ __('No brother records found.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-lg-none">
        <div class="row g-3">
            @forelse ($brothers as $b)
                <div class="col-12 col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title mb-1">{{ $b->name }}</h5>
                                <span class="badge bg-info text-dark">{{ $privilegeText }}</span>
                            </div>
                            <p class="text-muted small mb-3">
                                {{ $b->age ?? __('N/A') }} {{ __('years') }} · {{ $b->marital_status ? '<i class="bi bi-check-lg text-success"></i> ' . __('Married') : '<i class="bi bi-x-lg text-danger"></i> ' . __('Single') }}
                                · {{ $b->genre == 0 ? __('Male') : __('Female') }}
                                · {{ $b->baptized ? '✅ ' . __('Baptized') : '❌ ' . __('Not baptized') }}
                            </p>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-primary flex-grow-1" wire:click="edit({{ $b->id }})">
                                    <i class="bi bi-pencil-fill"></i> {{ __('Edit') }}
                                </button>
                                <button class="btn btn-sm btn-danger" wire:click="confirmdelete({{ $b->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">{{ __('No brother records found.') }}</div>
            @endforelse
        </div>
    </div>

    @if ($showformmodal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <form wire:submit.prevent="save" class="modal-content shadow">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="bi {{ $brother_id ? 'bi-pencil-square' : 'bi-person-plus-fill' }} me-2"></i>
                            {{ $brother_id ? __('Edit Brother') : __('New Brother') }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closemodals"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('Name') }}</label>
                            <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('Full name') }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">{{ __('Privilege') }}</label>
                                <select wire:model.live="privilege" class="form-select @error('privilege') is-invalid @enderror">
                                    <option value="1">{{ __('Elders') }}</option>
                                    <option value="2">{{ __('Minnisterial Servants') }}</option>
                                    <option value="3">{{ __('Pioneer') }}</option>
                                    <option value="4">{{ __('Baptized') }}</option>
                                    <option value="5">{{ __('Publishers') }}</option>
                                    <option value="6">{{ __('Participant') }}</option>
                                </select>
                                @error('privilege')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6">
                                <label class="form-label fw-semibold">{{ __('Gender') }}</label>
                                <select wire:model="genre" class="form-select @error('genre') is-invalid @enderror">
                                    <option value="0">{{ __('Male') }}</option>
                                    <option value="1">{{ __('Female') }}</option>
                                </select>
                                @error('genre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6">
                                <label class="form-label fw-semibold">{{ __('Age') }}</label>
                                <input type="number" wire:model="age" class="form-control @error('age') is-invalid @enderror" placeholder="0" min="0" max="120">
                                @error('age')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6">
                                <label class="form-label fw-semibold">{{ __('Marital Status') }}</label>
                                <select wire:model="marital_status" class="form-select @error('marital_status') is-invalid @enderror">
                                    <option value="0">{{ __('Single') }}</option>
                                    <option value="1">{{ __('Married') }}</option>
                                </select>
                                @error('marital_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('Congregation') }}</label>
                                <select wire:model="congregation_id" class="form-select @error('congregation_id') is-invalid @enderror">
                                    <option value="">{{ __('Unassigned') }}</option>
                                    @foreach ($congregations as $g)
                                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                                    @endforeach
                                </select>
                                @error('congregation_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closemodals">
                            <i class="bi bi-x-lg me-1"></i>{{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn {{ $brother_id ? 'btn-success' : 'btn-primary' }} px-4">
                            <i class="bi {{ $brother_id ? 'bi-check-lg' : 'bi-floppy-fill' }} me-1"></i>
                            {{ $brother_id ? __('Update') : __('Save Brother') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showdeletemodal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <form wire:submit.prevent="delete" class="modal-content shadow">
                    <div class="modal-header bg-danger text-white border-0">
                        <h5 class="modal-title">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ __('Confirm') }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closemodals"></button>
                    </div>

                    <div class="modal-body text-center py-4">
                        <p class="mb-1">{{ __('Are you sure you want to delete') }}</p>
                        <p class="fw-bold fs-5">{{ $name }}?</p>
                        <p class="text-muted small">{{ __('This action cannot be undone.') }}</p>
                    </div>

                    <div class="modal-footer justify-content-center border-0 pt-0">
                        <button type="button" class="btn btn-secondary px-4" wire:click="closemodals">
                            <i class="bi bi-x-lg me-1"></i>{{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="bi bi-trash-fill me-1"></i>{{ __('Yes, delete') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
