<?php

namespace App\Livewire\Board;

use App\Models\Congregation;
use App\Models\MidweekProgram;
use Carbon\Carbon;
use Livewire\Component;

class MidweekMeetings extends Component
{
    public string $searchQuery = '';
    public array $searchResults = [];
    public array $autocompleteSuggestions = [];
    public bool $showAutocomplete = false;

    public array $programs = [];
    public array $sortedWeekKeys = [];
    public int $currentWeekIndex = 0;

    public string $congregationName = '';
    public ?Congregation $congregation = null;

    public function mount(?string $congregation = null): void
    {
        $congregationId = request()->cookie('verified_congregation_id');

        $this->congregation = Congregation::find($congregationId);

        $this->loadProgramsFromDb();
        $this->setInitialWeek();
    }

    protected function loadProgramsFromDb(): void
    {
        $records = MidweekProgram::orderBy('week_start', 'asc')->get();
        $programsMapped = [];

        foreach ($records as $item) {
            $lunesSemana = Carbon::parse($item->week_start)->format('Y-m-d');

            $payload = is_string($item->payload) ? json_decode($item->payload, true) : ($item->payload ?? []);

            $programsMapped[$lunesSemana] = [
                'id'             => $item->id,
                'is_special'     => $item->is_special,
                'special_reason' => $item->special_reason,
                'chairman'       => $item->chairman,
                'opening_song'   => $item->opening_song,
                'closing_song'   => $item->closing_song,
                'prayer'         => $item->prayer,
                'payload'        => $payload,
            ];
        }

        $this->programs = $programsMapped;
        $this->sortedWeekKeys = array_keys($programsMapped);
    }

    protected function setInitialWeek(): void
    {
        if (empty($this->sortedWeekKeys)) {
            return;
        }

        $now = Carbon::now();
        $initialKey = $this->sortedWeekKeys[0];
        $closestDiff = PHP_INT_MAX;

        foreach ($this->sortedWeekKeys as $key) {
            $weekDate = Carbon::parse($key);
            $diff = $now->diffInSeconds($weekDate, false);

            if ($diff >= -604800 && abs($diff) < $closestDiff) {
                $closestDiff = abs($diff);
                $initialKey = $key;
            }
        }

        $idx = array_search($initialKey, $this->sortedWeekKeys);
        $this->currentWeekIndex = $idx !== false ? $idx : 0;
    }

    public function updatedSearchQuery(): void
    {
        $term = mb_strtolower(trim($this->searchQuery), 'UTF-8');

        if (mb_strlen($term, 'UTF-8') < 2) {
            $this->autocompleteSuggestions = [];
            $this->showAutocomplete = false;
            return;
        }

        $names = collect();

        foreach ($this->programs as $data) {
            if (!empty($data['chairman'])) $names->push($data['chairman']);
            if (!empty($data['prayer']))   $names->push($data['prayer']);

            $payload = $data['payload'] ?? [];

            array_walk_recursive($payload, function ($value, $key) use ($names) {
                if (in_array($key, ['name', 'student', 'assistant', 'conductor', 'reader', 'lector']) && !empty($value)) {
                    $names->push($value);
                }
            });
        }

        $this->autocompleteSuggestions = $names->unique()
            ->filter(fn($name) => str_contains(mb_strtolower($name, 'UTF-8'), $term))
            ->take(6)
            ->values()
            ->toArray();

        $this->showAutocomplete = !empty($this->autocompleteSuggestions);
    }

    public function selectAutocomplete(string $name): void
    {
        $this->searchQuery = $name;
        $this->showAutocomplete = false;
        $this->searchAssignments();
    }

    public function searchAssignments(): void
    {
        $this->showAutocomplete = false;
        $nameToSearch = mb_strtolower(trim($this->searchQuery), 'UTF-8');

        if (mb_strlen($nameToSearch, 'UTF-8') < 3) {
            $this->searchResults = [];
            return;
        }

        $results = [];
        $isMatch = fn($haystack) => $haystack && str_contains(mb_strtolower((string)$haystack, 'UTF-8'), $nameToSearch);

        foreach ($this->programs as $lunesSemana => $data) {
            $formattedDate = Carbon::parse($lunesSemana)->locale('es')->isoFormat('D [de] MMMM, YYYY');
            $payload = $data['payload'] ?? [];

            if ($isMatch($data['chairman'])) {
                $results[] = ['weekDate' => $formattedDate, 'weekKey' => $lunesSemana, 'part' => 'Presidente de la Reunión'];
            }
            if ($isMatch($data['prayer'])) {
                $results[] = ['weekDate' => $formattedDate, 'weekKey' => $lunesSemana, 'part' => 'Oración Final'];
            }

            $sections = [
                'treasures'        => 'Tesoros',
                'field_ministry'   => 'Maestros',
                'christian_living' => 'Vida Cristiana',
            ];

            foreach ($sections as $key => $label) {
                if (isset($payload[$key]) && is_array($payload[$key])) {
                    foreach ($payload[$key] as $item) {
                        $asig = $item['assignment'] ?? $item['title'] ?? 'Asignación';

                        if ($isMatch($item['name'] ?? null)) {
                            $results[] = ['weekDate' => $formattedDate, 'weekKey' => $lunesSemana, 'part' => "{$label}: {$asig}"];
                        }
                        if ($isMatch($item['student'] ?? null)) {
                            $results[] = ['weekDate' => $formattedDate, 'weekKey' => $lunesSemana, 'part' => "{$label}: {$asig} (Estudiante)"];
                        }
                        if ($isMatch($item['assistant'] ?? null)) {
                            $results[] = ['weekDate' => $formattedDate, 'weekKey' => $lunesSemana, 'part' => "{$label}: {$asig} (Ayudante)"];
                        }
                        if ($isMatch($item['conductor'] ?? null)) {
                            $results[] = ['weekDate' => $formattedDate, 'weekKey' => $lunesSemana, 'part' => "{$label}: Conductor"];
                        }
                        if ($isMatch($item['reader'] ?? $item['lector'] ?? null)) {
                            $results[] = ['weekDate' => $formattedDate, 'weekKey' => $lunesSemana, 'part' => "{$label}: Lector"];
                        }
                    }
                }
            }
        }

        $grouped = [];
        foreach ($results as $r) {
            $key = $r['weekKey'];
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'weekDate' => $r['weekDate'],
                    'weekKey'  => $r['weekKey'],
                    'parts'    => []
                ];
            }
            if (!in_array($r['part'], $grouped[$key]['parts'])) {
                $grouped[$key]['parts'][] = $r['part'];
            }
        }

        ksort($grouped);
        $this->searchResults = array_values($grouped);
    }

    public function prevWeek(): void
    {
        if ($this->currentWeekIndex > 0) {
            $this->currentWeekIndex--;
        }
    }

    public function nextWeek(): void
    {
        if ($this->currentWeekIndex < count($this->sortedWeekKeys) - 1) {
            $this->currentWeekIndex++;
        }
    }

    public function goToWeek(string $weekKey): void
    {
        $idx = array_search($weekKey, $this->sortedWeekKeys);
        if ($idx !== false) {
            $this->currentWeekIndex = $idx;
        }

        $this->dispatch('scroll-to-board');
    }

    public function render()
    {
        $currentWeekKey = $this->sortedWeekKeys[$this->currentWeekIndex] ?? null;
        $currentProgram = $currentWeekKey ? ($this->programs[$currentWeekKey] ?? null) : null;

        $formattedWeekTitle = $currentWeekKey
            ? mb_strtoupper(Carbon::parse($currentWeekKey)->locale('es')->isoFormat('D [DE] MMMM [DE] YYYY'))
            : 'SIN DATOS';

        $viewData = [
            'currentWeekKey'     => $currentWeekKey,
            'currentProgram'     => $currentProgram,
            'formattedWeekTitle' => $formattedWeekTitle,
        ];

        return view('livewire.board.midweek-meetings', $viewData)
            ->layout('layouts.guest', [
                'congregation' => $this->congregation,
            ]);
    }
}
