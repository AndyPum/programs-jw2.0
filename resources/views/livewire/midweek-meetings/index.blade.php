<div class="container-fluid px-4 py-5" style="max-width: 1400px;">
    <!-- Header & Date Navigation -->
    <div class="text-center mb-5">
        <h1 class="fw-bold mb-4 display-5">{{ __('Midweek Meetings') }}</h1>

        <div class="d-inline-flex align-items-center shadow-sm rounded-pill px-4 py-3 border">
            <button type="button" class="btn btn-lg rounded-circle p-3 lh-1 text-secondary" wire:click="changeWeek(-7)">
                <i class="bi bi-chevron-left fs-4"></i>
            </button>
            <input type="text" value="{{ $dateRangeText }}" class="form-control form-control-lg text-center border-0 bg-transparent fw-bold mx-3 shadow-none fs-4" style="width: 380px;" readonly>
            <button type="button" class="btn btn-lg rounded-circle p-3 lh-1 text-secondary" wire:click="changeWeek(7)">
                <i class="bi bi-chevron-right fs-4"></i>
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4 fs-5 py-3 px-4 rounded-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-4"></i> {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Chairman Card -->
    <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-body p-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8 position-relative">
                    <label class="form-label fs-5 fw-bold mb-2">{{ __('Chairman') }}</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text border-end-0 px-4"><i class="bi bi-person-badge fs-4"></i></span>
                        <input type="text" wire:model.live.debounce.300ms="chairman" class="form-control border-start-0 ps-2 fs-4 p-3" placeholder="{{ __('Type chairman name here...') }}" autocomplete="off">
                    </div>
                    @if (!empty($chairman) && strlen($chairman) >= 1)
                        @php $chairmanResults = $this->searchBrothers($chairman); @endphp
                        @if ($chairmanResults->isNotEmpty() && !($chairmanResults->count() === 1 && $chairmanResults->first()->name === $chairman))
                            <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                <ul class="list-group list-group-flush">
                                    @foreach ($chairmanResults as $brother)
                                        <button type="button" wire:click="selectBrother('chairman', '{{ $brother->name }}')" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                            <i class="bi bi-person text-secondary me-2"></i>{{ $brother->name }}
                                        </button>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endif
                </div>
                <div class="col-lg-4 text-lg-end">
                    <button type="button" wire:click="$toggle('isSpecial')" class="btn {{ $isSpecial ? 'btn-outline-danger' : 'btn-outline-warning' }} btn-lg rounded-pill px-5 fw-semibold shadow-sm py-3 fs-5 w-100 w-lg-auto">
                        <i class="bi {{ $isSpecial ? 'bi-x-circle' : 'bi-star' }} me-2"></i>
                        {{ $isSpecial ? __('Cancel Special Program') : __('Mark as Special Program') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if ($isSpecial)
        <!-- Special Program Card -->
        <div class="card shadow-sm border-0 border-top border-warning border-5 rounded-4 mb-4">
            <div class="card-body p-5">
                <h3 class="fw-bold mb-4 text-warning"><i class="bi bi-calendar-event me-2"></i>{{ __('Special Program Details') }}</h3>
                <label class="form-label fs-5 fw-bold mb-3">{{ __('Select or Type Reason') }} <span class="text-danger">*</span></label>

                <div class="d-flex gap-3 mb-4 flex-wrap">
                    @foreach (['Circuit Assembly', 'Special Assembly Day', 'Memorial'] as $option)
                        <button type="button" wire:click="$set('specialReason', '{{ $option }}')" class="btn btn-lg rounded-pill px-4 py-3 fs-5 {{ $specialReason === $option ? 'btn-warning fw-bold shadow-sm' : 'btn-outline-secondary' }}">
                            {{ __($option) }}
                        </button>
                    @endforeach
                </div>

                <textarea wire:model="specialReason" class="form-control fs-4 p-4" rows="4" placeholder="{{ __('Type reason here...') }}"></textarea>
            </div>
        </div>
    @else
        <div class="card shadow-sm border-0 mb-4 rounded-4">
            <div class="card-body p-5 d-flex align-items-center position-relative">
                <div class="p-4 rounded-4 text-primary me-4 fs-3"><i class="bi bi-music-note-beamed"></i></div>
                <div class="w-100 position-relative">
                    <label class="form-label fs-5 fw-bold mb-2">{{ __('Opening Song') }}</label>
                    <input type="text" wire:model.live.debounce.300ms="songSearch.opening" class="form-control form-control-lg border fs-4 px-3" placeholder="{{ __('Search by song number or title...') }}" style="max-width: 450px;" autocomplete="off">

                    @if (!empty($songSearch['opening']) && strlen($songSearch['opening']) >= 1 && !str_contains($songSearch['opening'], ' - ') && $this->songs->isNotEmpty())
                        <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="max-width: 450px; z-index: 1000;">
                            <ul class="list-group list-group-flush">
                                @foreach ($this->songs as $song)
                                    <button type="button" wire:click="selectSong('opening', {{ $song->id }})" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                        <span class="fw-bold text-primary">#{{ $song->number }}</span> - {{ $song->title }}
                                    </button>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Treasures From God's Word -->
        <div class="card shadow-sm border border-primary mb-4 rounded-4">
            <div class="card-body p-5">
                <div class="d-flex align-items-center mb-4 text-primary">
                    <i class="bi bi-gem fs-2 me-3"></i>
                    <h3 class="mb-0 fw-bold">{{ __('Treasures From God\'s Word') }}</h3>
                </div>

                <div class="vstack gap-3">
                    @foreach ($programData['treasures'] as $index => $row)
                        <div class="row align-items-center g-3 p-3 rounded-4 border">
                            <div class="col-md-1 col-2">
                                <input type="number" wire:model="programData.treasures.{{ $index }}.minutes" class="form-control form-control-lg text-center fs-4 py-3" placeholder="Min">
                            </div>
                            <div class="col-md-4 col-10">
                                <input type="text" wire:model="programData.treasures.{{ $index }}.assignment" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Assignment') }}">
                            </div>
                            <div class="col-md-3 col-6 position-relative">
                                <input type="text" wire:model.live.debounce.300ms="programData.treasures.{{ $index }}.name" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Assignee') }}" autocomplete="off">
                                @if (!empty($row['name']) && strlen($row['name']) >= 1)
                                    @php $treasureResults = $this->searchBrothers($row['name']); @endphp
                                    @if ($treasureResults->isNotEmpty() && !($treasureResults->count() === 1 && $treasureResults->first()->name === $row['name']))
                                        <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                            <ul class="list-group list-group-flush">
                                                @foreach ($treasureResults as $brother)
                                                    <button type="button" wire:click="selectBrother('programData.treasures.{{ $index }}.name', '{{ $brother->name }}')" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                                        {{ $brother->name }}
                                                    </button>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                            </div>
                            <div class="col-md-3 col-5">
                                <select wire:model.live="programData.treasures.{{ $index }}.privilege" class="form-select form-select-lg fs-4 py-3">
                                    @foreach ($privileges as $id => $label)
                                        <option value="{{ $id }}">{{ __($label) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1 col-1 text-end">
                                <button type="button" wire:click="removeRow('treasures', {{ $index }})" class="btn btn-lg btn-link text-danger p-0"><i class="bi bi-trash fs-3"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" wire:click="addRow('treasures')" class="btn btn-outline-primary btn-lg mt-4 rounded-pill px-4 fs-5 py-3">
                    <i class="bi bi-plus-lg me-2"></i> {{ __('Add Assignment') }}
                </button>
            </div>
        </div>

        <!-- Apply Yourself to the Field Ministry -->
        <div class="card shadow-sm border border-warning mb-4 rounded-4">
            <div class="card-body p-5">
                <div class="d-flex align-items-center mb-4 text-warning">
                    <i class="bi bi-book fs-2 me-3"></i>
                    <h3 class="mb-0 fw-bold">{{ __('Apply Yourself to the Field Ministry') }}</h3>
                </div>

                <div class="vstack gap-3">
                    @foreach ($programData['field_ministry'] as $index => $row)
                        <div class="row align-items-center g-3 p-3 rounded-4 border">
                            <div class="col-md-1 col-2">
                                <input type="number" wire:model="programData.field_ministry.{{ $index }}.minutes" class="form-control form-control-lg text-center fs-4 py-3" placeholder="Min">
                            </div>
                            <div class="col-md-3 col-10">
                                <input type="text" wire:model="programData.field_ministry.{{ $index }}.assignment" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Assignment') }}">
                            </div>
                            <div class="col-md-3 col-6 position-relative">
                                <input type="text" wire:model.live.debounce.300ms="programData.field_ministry.{{ $index }}.student" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Student') }}" autocomplete="off">
                                @if (!empty($row['student']) && strlen($row['student']) >= 1)
                                    @php $studentResults = $this->searchBrothers($row['student']); @endphp
                                    @if ($studentResults->isNotEmpty() && !($studentResults->count() === 1 && $studentResults->first()->name === $row['student']))
                                        <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                            <ul class="list-group list-group-flush">
                                                @foreach ($studentResults as $brother)
                                                    <button type="button" wire:click="selectBrother('programData.field_ministry.{{ $index }}.student', '{{ $brother->name }}')" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                                        {{ $brother->name }}
                                                    </button>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                            </div>
                            <div class="col-md-3 col-6 position-relative">
                                <input type="text" wire:model.live.debounce.300ms="programData.field_ministry.{{ $index }}.assistant" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Assistant') }}" autocomplete="off">
                                @if (!empty($row['assistant']) && strlen($row['assistant']) >= 1)
                                    @php $assistantResults = $this->searchBrothers($row['assistant']); @endphp
                                    @if ($assistantResults->isNotEmpty() && !($assistantResults->count() === 1 && $assistantResults->first()->name === $row['assistant']))
                                        <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                            <ul class="list-group list-group-flush">
                                                @foreach ($assistantResults as $brother)
                                                    <button type="button" wire:click="selectBrother('programData.field_ministry.{{ $index }}.assistant', '{{ $brother->name }}')" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                                        {{ $brother->name }}
                                                    </button>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                            </div>
                            <div class="col-md-1 col-11">
                                <select wire:model="programData.field_ministry.{{ $index }}.type" class="form-select form-select-lg fs-4 py-3">
                                    <option value="">{{ __('Type') }}</option>
                                    <option value="Bible Reading">{{ __('Bible Reading') }}</option>
                                    <option value="House to House">{{ __('House to House') }}</option>
                                    <option value="Informal Witnessing">{{ __('Informal Witnessing') }}</option>
                                    <option value="Public Witnessing">{{ __('Public Witnessing') }}</option>
                                    <option value="Making Disciples">{{ __('Making Disciples') }}</option>
                                    <option value="Explaining Beliefs">{{ __('Explaining Beliefs') }}</option>
                                </select>
                            </div>
                            <div class="col-md-1 col-1 text-end">
                                <button type="button" wire:click="removeRow('field_ministry', {{ $index }})" class="btn btn-lg btn-link text-danger p-0"><i class="bi bi-trash fs-3"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" wire:click="addRow('field_ministry')" class="btn btn-outline-warning btn-lg mt-4 rounded-pill px-4 fs-5 py-3">
                    <i class="bi bi-plus-lg me-2"></i> {{ __('Add Assignment') }}
                </button>
            </div>
        </div>

        <!-- Living as Christians -->
        <div class="card shadow-sm border border-danger mb-4 rounded-4">
            <div class="card-body p-5">
                <div class="d-flex align-items-center mb-4 text-danger">
                    <i class="bi bi-people fs-2 me-3"></i>
                    <h3 class="mb-0 fw-bold">{{ __('Living as Christians') }}</h3>
                </div>

                <div class="vstack gap-3">
                    @foreach ($programData['christian_living'] as $index => $row)
                        @if (isset($row['type']) && $row['type'] === 'song')
                            <!-- Middle Song Row -->
                            <div class="row align-items-center g-3 p-3 rounded-4 border">
                                <div class="col-md-2 col-3 text-center">
                                    <i class="bi bi-music-note-beamed fs-3 text-danger"></i>
                                </div>
                                <div class="col-md-9 col-8 position-relative">
                                    <input type="text" wire:model.live.debounce.300ms="songSearch.middle" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Search middle song...') }}" autocomplete="off">

                                    @if (!empty($songSearch['middle']) && strlen($songSearch['middle']) >= 1 && !str_contains($songSearch['middle'], ' - ') && $this->songs->isNotEmpty())
                                        <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                            <ul class="list-group list-group-flush">
                                                @foreach ($this->songs as $song)
                                                    <button type="button" wire:click="selectSong('middle', {{ $song->id }})" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                                        <span class="fw-bold text-danger">#{{ $song->number }}</span> - {{ $song->title }}
                                                    </button>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-1 col-1 text-end">
                                    <button type="button" wire:click="removeRow('christian_living', {{ $index }})" class="btn btn-lg btn-link text-danger p-0"><i class="bi bi-trash fs-3"></i></button>
                                </div>
                            </div>
                        @else
                            <div class="row align-items-center g-3 p-3 rounded-4 border">
                                <div class="col-md-1 col-2">
                                    <input type="number" wire:model="programData.christian_living.{{ $index }}.minutes" class="form-control form-control-lg text-center fs-4 py-3" placeholder="Min">
                                </div>
                                <div class="col-md-3 col-10">
                                    <input type="text" wire:model="programData.christian_living.{{ $index }}.assignment" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Assignment') }}">
                                </div>
                                <div class="col-md-{{ $index === count($programData['christian_living']) - 1 ? 3 : 7 }} col-11 position-relative">
                                    <input type="text" wire:model.live.debounce.300ms="programData.christian_living.{{ $index }}.name" class="form-control form-control-lg fs-4 py-3" placeholder="{{ $index === count($programData['christian_living']) - 1 ? __('Conductor') : __('Assignee') }}" autocomplete="off">
                                    @if (!empty($row['name']) && strlen($row['name']) >= 1)
                                        @php $livingResults = $this->searchBrothers($row['name']); @endphp
                                        @if ($livingResults->isNotEmpty() && !($livingResults->count() === 1 && $livingResults->first()->name === $row['name']))
                                            <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                                <ul class="list-group list-group-flush">
                                                    @foreach ($livingResults as $brother)
                                                        <button type="button" wire:click="selectBrother('programData.christian_living.{{ $index }}.name', '{{ $brother->name }}')" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                                            {{ $brother->name }}
                                                        </button>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                @if ($index === count($programData['christian_living']) - 1)
                                    <div class="col-md-3 col-11 position-relative">
                                        <input type="text" wire:model.live.debounce.300ms="programData.christian_living.{{ $index }}.reader" class="form-control form-control-lg fs-4 py-3" placeholder="{{ __('Reader') }}" autocomplete="off">
                                        @if (!empty($row['reader']) && strlen($row['reader']) >= 1)
                                            @php $readerResults = $this->searchBrothers($row['reader']); @endphp
                                            @if ($readerResults->isNotEmpty() && !($readerResults->count() === 1 && $readerResults->first()->name === $row['reader']))
                                                <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                                    <ul class="list-group list-group-flush">
                                                        @foreach ($readerResults as $brother)
                                                            <button type="button" wire:click="selectBrother('programData.christian_living.{{ $index }}.reader', '{{ $brother->name }}')" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                                                {{ $brother->name }}
                                                            </button>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                @endif

                                <div class="col-md-1 col-1 text-end">
                                    <button type="button" wire:click="removeRow('christian_living', {{ $index }})" class="btn btn-lg btn-link text-danger p-0"><i class="bi bi-trash fs-3"></i></button>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <button type="button" wire:click="addRow('christian_living')" class="btn btn-outline-danger btn-lg mt-4 rounded-pill px-4 fs-5 py-3">
                    <i class="bi bi-plus-lg me-2"></i> {{ __('Add Assignment') }}
                </button>
            </div>
        </div>

        <!-- Closing Song & Prayer -->
        <div class="card shadow-sm border-0 mb-4 rounded-4">
            <div class="card-body p-5">
                <div class="row g-4">
                    <div class="col-lg-6 position-relative">
                        <label class="form-label fs-5 fw-bold mb-2">{{ __('Closing Song') }}</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text border-end-0 px-4"><i class="bi bi-music-note fs-4"></i></span>
                            <input type="text" wire:model.live.debounce.300ms="songSearch.closing" class="form-control border-start-0 ps-2 fs-4 py-3" placeholder="{{ __('Search song...') }}" autocomplete="off">
                        </div>

                        @if (!empty($songSearch['closing']) && strlen($songSearch['closing']) >= 1 && !str_contains($songSearch['closing'], ' - ') && $this->songs->isNotEmpty())
                            <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000;">
                                <ul class="list-group list-group-flush">
                                    @foreach ($this->songs as $song)
                                        <button type="button" wire:click="selectSong('closing', {{ $song->id }})" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                            <span class="fw-bold text-primary">#{{ $song->number }}</span> - {{ $song->title }}
                                        </button>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-6 position-relative">
                        <label class="form-label fs-5 fw-bold mb-2">{{ __('Concluding Prayer') }}</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text border-end-0 px-4"><i class="bi bi-mic fs-4"></i></span>
                            <input type="text" wire:model.live.debounce.300ms="prayer" class="form-control border-start-0 ps-2 fs-4 py-3" placeholder="{{ __('Brother\'s Name') }}" autocomplete="off">
                        </div>
                        @if (!empty($prayer) && strlen($prayer) >= 1)
                            @php $prayerResults = $this->searchBrothers($prayer); @endphp
                            @if ($prayerResults->isNotEmpty() && !($prayerResults->count() === 1 && $prayerResults->first()->name === $prayer))
                                <div class="position-absolute bg-white shadow rounded-4 border mt-1 w-100" style="z-index: 1000; left: 0;">
                                    <ul class="list-group list-group-flush">
                                        @foreach ($prayerResults as $brother)
                                            <button type="button" wire:click="selectBrother('prayer', '{{ $brother->name }}')" class="list-group-item list-group-item-action py-3 fs-5 text-start">
                                                <i class="bi bi-person text-secondary me-2"></i>{{ $brother->name }}
                                            </button>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="d-flex gap-2 mt-5">
        <button type="button" wire:click="autoFillProgram" class="btn btn-primary btn-sm col-6 rounded-pill fw-bold shadow py-4 fs-3 text-white">
            <i class="bi bi-magic me-3"></i> {{ __('Autofill') }}
        </button>
        <button type="button" wire:click="save" class="btn btn-success btn-sm rounded-pill col-6 fw-bold shadow py-4 fs-3">
            <i class="bi bi-save me-3"></i> {{ __('Save Program') }}
        </button>
    </div>
    <a href="{{ route('midweek.pdf', ['week' => $currentWeek]) }}" target="_blank" class="btn btn-danger btn-sm rounded-pill col-4 fw-bold shadow py-4 fs-3 text-center text-white text-decoration-none">
        <i class="bi bi-file-earmark-pdf me-3"></i> {{ __('Export PDF') }}
    </a>
</div>
