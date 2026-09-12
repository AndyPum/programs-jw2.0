<div class="container-md my-4">
    <header class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h1 class="fs-4 fw-bold mb-0 text-primary">{{ $congregation->name ?? 'NOT_AVAILABLE' }}</h1>
            <h2 class="fs-6 text-muted mb-0">TABLERO VIRTUAL DE ASIGNACIONES</h2>
        </div>
        <img src="{{ asset('assets/img/board-icon.png') }}" alt="Logo" height="50">
    </header>

    {{-- BÚSQUEDA DE ASIGNACIONES --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body bg-body-tertiary rounded-3">
            <h3 class="fs-6 fw-bold mb-3"><i class="bi bi-person-badge me-2"></i>{{ __('My Assignments') }}</h3>

            <div class="input-group position-relative" x-data="{ open: @entangle('showAutocomplete') }" @click.outside="open = false">
                <input
                    type="text"
                    class="form-control"
                    placeholder="Escribe tu nombre..."
                    autocomplete="off"
                    wire:model.live.debounce.250ms="searchQuery"
                    wire:keydown.enter="searchAssignments"
                    @focus="if($wire.autocompleteSuggestions.length) open = true"
                >
                <button class="btn btn-primary px-4" wire:click="searchAssignments" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="searchAssignments">Buscar</span>
                    <span wire:loading wire:target="searchAssignments" class="spinner-border spinner-border-sm"></span>
                </button>

                @if(!empty($autocompleteSuggestions) && $showAutocomplete)
                    <div class="list-group position-absolute w-100 shadow-sm z-3" style="top: 100%; left: 0; max-height: 220px; overflow-y: auto;">
                        @foreach($autocompleteSuggestions as $suggestion)
                            <button
                                type="button"
                                class="list-group-item list-group-item-action py-2"
                                wire:click="selectAutocomplete('{{ $suggestion }}')"
                            >
                                {{ $suggestion }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-2">
                @if(mb_strlen(trim($searchQuery)) >= 3 && empty($searchResults))
                    <div class="alert alert-secondary mt-2 mb-0">{{ __('You have no upcoming assignments.') }}</div>
                @elseif(!empty($searchResults))
                    <div class="list-group mt-2">
                        @foreach($searchResults as $asig)
                            <div
                                class="list-group-item list-group-item-action role-button"
                                wire:click="goToWeek('{{ $asig['weekKey'] }}')"
                            >
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold text-primary">{{ $asig['weekDate'] }}</h6>
                                    <small class="text-secondary ms-2">Ver semana ›</small>
                                </div>
                                @foreach($asig['parts'] as $part)
                                    <p class="mb-1 ps-2 border-start border-3 border-secondary-subtle">{{ $part }}</p>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- NAVEGACIÓN ENTRE SEMANAS --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <button
            class="btn btn-outline-primary rounded-pill px-4"
            wire:click="prevWeek"
            @disabled($currentWeekIndex <= 0)
        >
            <i class="bi bi-chevron-left"></i> Anterior
        </button>

        <div class="text-center">
            <span class="d-block fs-5 fw-bold text-body">{{ $formattedWeekTitle }}</span>
        </div>

        <button
            class="btn btn-outline-primary rounded-pill px-4"
            wire:click="nextWeek"
            @disabled($currentWeekIndex >= count($sortedWeekKeys) - 1)
        >
            Siguiente <i class="bi bi-chevron-right"></i>
        </button>
    </div>

    <div id="singleWeekContainer" class="card shadow-lg border-0 rounded-4 overflow-hidden" wire:loading.class="opacity-50">
        @if(!$currentProgram)
            <div class="card-body text-center py-5 text-secondary">
                {{ __("Error") }}
            </div>
        @elseif($currentProgram['is_special'])
            <div class="card-body p-4">
                <div class="d-flex flex-column align-items-center justify-content-center py-5 text-center">
                    <div class="fw-bold text-uppercase fs-5 text-primary mb-3">{{ __('Special Week') }}</div>
                    <div class="fs-6 text-wrap">{{ $currentProgram['special_reason'] ?? 'Sin motivo especificado.' }}</div>
                </div>
            </div>
        @else
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-body-tertiary rounded">
                    <div>
                        <span class="text-secondary small">{{ __('Opening Song') }}:</span>
                        <strong class="text-body">{{ $currentProgram['opening_song'] ?? '--' }}</strong>
                    </div>
                    <div class="text-end">
                        <span class="text-secondary small">{{ __('Chairman') }}:</span>
                        <strong class="text-primary">{{ $currentProgram['chairman'] ?? 'Sin asignar' }}</strong>
                    </div>
                </div>

                @php 
                    $payload  = $currentProgram['payload'] ?? [];
                    $tesoros  = $payload['treasures'] ?? $payload['tesoros'] ?? [];
                    $maestros = $payload['field_ministry'] ?? $payload['apply_yourself'] ?? $payload['maestros'] ?? [];
                    $vida     = $payload['christian_living'] ?? $payload['living_as_christians'] ?? $payload['vida'] ?? [];
                @endphp

                @if(!empty($tesoros))
                    <div class="p-2 mt-3 rounded-top bg-primary bg-opacity-10 border-start border-4 border-primary fw-bold text-uppercase small">
                        {{ __('Treasures from God\'s Word') }}
                    </div>
                    @foreach($tesoros as $item)
                        @php
                            $asig   = $item['assignment'] ?? $item['title'] ?? '';
                            $nombre = $item['name'] ?? '';
                            $min    = $item['minutes'] ?? '';
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mx-2 py-2 border-bottom border-secondary-subtle">
                            <span>
                                <span class="d-inline-block fw-bold text-secondary small" style="width: 55px;">{{ $min ? $min . ' min' : '' }}</span> 
                                <span class="text-body">{{ $asig }}</span>
                            </span>
                            <span class="fw-bold text-body">{{ $nombre }}</span>
                        </div>
                    @endforeach
                @endif

                @if(!empty($maestros))
                    <div class="p-2 mt-3 rounded-top bg-warning bg-opacity-10 text-warning-emphasis border-start border-4 border-warning fw-bold text-uppercase small">
                        {{ __('Apply Yourself to the Field Ministry') }}
                    </div>
                    @foreach($maestros as $item)
                        @php
                            $asig = $item['assignment'] ?? $item['title'] ?? '';
                            $est  = $item['student'] ?? '';
                            $ayu  = $item['assistant'] ?? '';
                            $min  = $item['minutes'] ?? '';
                        @endphp
                        <div class="d-flex justify-content-between align-items-start mx-2 py-2 border-bottom border-secondary-subtle">
                            <span>
                                <span class="d-inline-block fw-bold text-secondary small" style="width: 55px;">{{ $min ? $min . ' min' : '' }}</span> 
                                <span class="text-body">{{ $asig }}</span>
                            </span>
                            <div class="text-end">
                                @if($est)
                                    <div class="fw-bold text-body">{{ $est }} <span class="fst-italic text-secondary fw-normal small">{{ __('Student') }}</span></div>
                                @endif
                                @if($ayu)
                                    <div class="fw-bold text-body">{{ $ayu }} <span class="fst-italic text-secondary fw-normal small">{{ __('Assistant') }}</span></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif

                @if(!empty($vida))
                    <div class="p-2 mt-3 rounded-top bg-danger bg-opacity-10 text-danger border-start border-4 border-danger fw-bold text-uppercase small">
                        {{ __('Living as Christians') }}
                    </div>
                    @foreach($vida as $item)
                        @php
                            $isSong = ($item['type'] ?? '') === 'song';
                            $asig   = $item['assignment'] ?? $item['title'] ?? '';
                            $min    = $item['minutes'] ?? '';
                            $name   = $item['name'] ?? null;
                            $cond   = $item['conductor'] ?? null;
                            $lect   = $item['reader'] ?? $item['lector'] ?? null;
                            $song   = $item['song_number'] ?? null;
                        @endphp

                        <div class="d-flex justify-content-between align-items-center mx-2 py-2 border-bottom border-secondary-subtle">
                            @if($isSong)
                                <div>
                                    <i class="bi bi-music-note-beamed me-1 text-danger"></i>
                                    <span class="fw-bold text-body">{{ $asig }}</span>
                                </div>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                                    Canción {{ $song }}
                                </span>
                            @else
                                <span>
                                    <span class="d-inline-block fw-bold text-secondary small" style="width: 55px;">{{ $min ? $min . ' min' : '' }}</span> 
                                    <span class="text-body">{{ $asig }}</span>
                                </span>
                                <div class="text-end">
                                    @if($cond)
                                        <div class="fw-bold text-body">{{ $cond }} <span class="fst-italic text-secondary fw-normal small">{{ __('Conductor') }}</span></div>
                                    @endif
                                    @if($lect)
                                        <div class="fw-bold text-body">{{ $lect }} <span class="fst-italic text-secondary fw-normal small">{{ __('Reader') }}</span></div>
                                    @endif
                                    @if(!$cond && !$lect && $name)
                                        <span class="fw-bold text-body">{{ $name }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif

                {{-- PIE DE PROGRAMA --}}
                <div class="mt-4 p-3 bg-body-tertiary rounded d-flex justify-content-between">
                    <div>
                        <span class="text-secondary d-block small">{{ __('Closing Song') }}</span>
                        <strong class="text-body">{{ $currentProgram['closing_song'] ?? '--' }}</strong>
                    </div>
                    <div class="text-end">
                        <span class="text-secondary d-block small">{{ __('Final Prayer') }}</span>
                        <strong class="text-body">{{ $currentProgram['prayer'] ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@script
<script>
    $wire.on('scroll-to-board', () => {
        const el = document.getElementById('singleWeekContainer');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>
@endscript