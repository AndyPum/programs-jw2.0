<?php

namespace App\Livewire\MidweekMeetings;

use Livewire\Component;
use App\Models\Brother;
use App\Models\MidweekProgram;
use App\Models\Song;
use Carbon\Carbon;

class Index extends Component
{
    public string $currentWeek;
    public bool $isSpecial = false;
    public string $specialReason = '';

    public string $chairman = '';
    public string $openingSong = '';
    public string $closingSong = '';
    public string $middleSong = '';
    public string $prayer = '';

    public array $programData = [
        'treasures' => [],
        'field_ministry' => [],
        'christian_living' => [],
    ];

    public array $privileges = [
        1 => 'Elders',
        2 => 'Ministerial Servants',
        3 => 'Pioneer',
        4 => 'Baptized',
        5 => 'Publishers',
        6 => 'Participant',
    ];

    public $brotherSearch = [
        'active_field' => null,
        'query' => '',
    ];



    public $songSearch = [
        'opening' => '',
        'middle' => '',
        'closing' => '',
    ];

    public $selectedSongs = [
        'opening' => null,
        'closing' => null,
    ];

    public function mount(?string $week = null)
    {
        $this->currentWeek = $week ? Carbon::parse($week)->startOfWeek()->toDateString() : Carbon::now()->startOfWeek()->toDateString();
        $this->loadWeekData();
    }

    public function updatedCurrentWeek()
    {
        $this->loadWeekData();
    }

    public function changeWeek(int $days)
    {
        $this->currentWeek = Carbon::parse($this->currentWeek)->addDays($days)->toDateString();
        $this->loadWeekData();
    }

    public function loadWeekData()
    {
        $record = MidweekProgram::where('week_start', $this->currentWeek)->first();

        if ($record) {
            $this->isSpecial = $record->is_special;
            $this->specialReason = $record->special_reason ?? '';
            $this->chairman = $record->chairman ?? '';
            $this->openingSong = $record->opening_song ?? '';
            $this->closingSong = $record->closing_song ?? '';
            $this->prayer = $record->prayer ?? '';
            $this->programData = $record->payload;

            if ($this->openingSong) {
                $song = Song::where('number', $this->openingSong)->first();
                $this->songSearch['opening'] = $song ? "{$song->number} - {$song->title}" : $this->openingSong;
            }
            if ($this->closingSong) {
                $song = Song::where('number', $this->closingSong)->first();
                $this->songSearch['closing'] = $song ? "{$song->number} - {$song->title}" : $this->closingSong;
            }
        } else {
            $this->isSpecial = false;
            $this->specialReason = '';
            $this->chairman = '';
            $this->openingSong = '';
            $this->closingSong = '';
            $this->prayer = '';
            $this->programData = [
                'treasures' => [
                    ['assignment' => '', 'name' => '', 'privilege' => 1, 'minutes' => ''],
                    ['assignment' => 'Spiritual Gems', 'name' => '', 'privilege' => 1, 'minutes' => '10'],
                    ['assignment' => 'Bible Reading', 'name' => '', 'privilege' => 1, 'minutes' => '4'],
                ],
                'field_ministry' => [
                    ['assignment' => '', 'student' => '', 'assistant' => '', 'type' => '', 'minutes' => ''],
                    ['assignment' => '', 'student' => '', 'assistant' => '', 'type' => '', 'minutes' => ''],
                    ['assignment' => '', 'student' => '', 'assistant' => '', 'type' => '', 'minutes' => ''],
                ],
                'christian_living' => [
                    ['assignment' => 'Song / Interlude', 'type' => 'song', 'song_number' => ''],
                    ['assignment' => '', 'name' => '', 'conductor' => '', 'reader' => '', 'minutes' => ''],
                    ['assignment' => '', 'name' => '', 'conductor' => '', 'reader' => '', 'minutes' => ''],
                    ['assignment' => 'Congregation Bible Study', 'name' => '', 'conductor' => '', 'reader' => '', 'minutes' => '30'],
                ],
            ];
        }
    }

    public function save()
    {
        $parseSongNumber = function ($value) {
            if (empty($value)) return '';
            if (str_contains($value, ' - ')) {
                return trim(explode(' - ', $value)[0]);
            }
            return trim($value);
        };

        $opening = $parseSongNumber($this->songSearch['opening'] ?? '');
        $closing = $parseSongNumber($this->songSearch['closing'] ?? '');
        $middle  = $parseSongNumber($this->songSearch['middle'] ?? '');

        $openingFinal = !empty($this->openingSong) ? $this->openingSong : $opening;
        $closingFinal = !empty($this->closingSong) ? $this->closingSong : $closing;
        $middleFinal  = !empty($this->middleSong) ? $this->middleSong : $middle;

        foreach ($this->programData['christian_living'] as $index => $row) {
            if (isset($row['type']) && $row['type'] === 'song') {
                $this->programData['christian_living'][$index]['song_number'] = $middleFinal;
            }
        }

        MidweekProgram::updateOrCreate(
            ['week_start' => $this->currentWeek],
            [
                'congregation_id' => auth()->user()->brother()->congregation_id,
                'is_special' => $this->isSpecial,
                'special_reason' => $this->isSpecial ? $this->specialReason : null,
                'chairman' => $this->chairman,
                'opening_song' => $openingFinal,
                'closing_song' => $closingFinal,
                'prayer' => $this->prayer,
                'payload' => $this->programData,
            ]
        );

        session()->flash('message', __('Program saved successfully.'));
    }

    public function addRow(string $section)
    {
        if ($section === 'field_ministry') {
            $this->programData[$section][] = ['assignment' => '', 'student' => '', 'assistant' => '', 'type' => '', 'minutes' => ''];
        } elseif ($section === 'christian_living') {
            $this->programData[$section][] = ['assignment' => '', 'name' => '', 'conductor' => '', 'reader' => '', 'minutes' => ''];
        } else {
            $this->programData[$section][] = ['assignment' => '', 'name' => '', 'privilege' => 1, 'minutes' => ''];
        }
    }

    public function removeRow(string $section, int $index)
    {
        unset($this->programData[$section][$index]);
        $this->programData[$section] = array_values($this->programData[$section]);
    }

    public function updatedBrotherSearchQuery($value)
    {
        // Automatically triggers when typing in any active search input
    }

    public function selectBrother(string $field, string $name)
    {
        if ($field === 'chairman') {
            $this->chairman = $name;
        } elseif ($field === 'prayer') {
            $this->prayer = $name;
        } elseif (str_starts_with($field, 'programData.')) {
            data_set($this, $field, $name);
        }
    }
    public function searchBrothers(string $query)
    {
        if (trim($query) === '') {
            return collect();
        }

        return Brother::where('name', 'like', "%{$query}%")->limit(5)->get();
    }

    public function getBrothersProperty()
    {
        if (empty($this->brotherSearch['query'])) {
            return collect();
        }

        return Brother::query()
            ->where('name', 'like', "%{$this->brotherSearch['query']}%")
            ->limit(8)
            ->get();
    }

    public function getSongsProperty()
    {
        $queryText = '';
        foreach ($this->songSearch as $field => $value) {
            if (!empty($value) && strlen(trim($value)) >= 1 && !str_contains($value, ' - ')) {
                $queryText = trim($value);
                break;
            }
        }

        if (empty($queryText)) {
            return collect();
        }

        return Song::query()
            ->where('number', 'like', "%{$queryText}%")
            ->orWhere('title', 'like', "%{$queryText}%")
            ->limit(10)
            ->get();
    }

    public function selectSong($type, $songId)
    {
        $song = Song::find($songId);

        if ($song) {
            $formattedSong = "{$song->number} - {$song->title}";

            if ($type === 'opening') {
                $this->openingSong = (string) $song->number;
                $this->songSearch['opening'] = $formattedSong;
            } elseif ($type === 'middle') {
                $this->middleSong = (string) $song->number;
                $this->songSearch['middle'] = $formattedSong;
            } elseif ($type === 'closing') {
                $this->closingSong = (string) $song->number;
                $this->songSearch['closing'] = $formattedSong;
            }
        }
    }

    public function autoFillProgram()
    {
        $assignedIds = [0];

        $selectPerson = function ($privilegeIds, $extraFilter = null, $excludeFemale = true) use (&$assignedIds) {
            $query = Brother::query()->whereNotIn('id', $assignedIds);

            if ($excludeFemale) {
                $query->where('genre', '!=', 1);
            }

            if (!empty($privilegeIds)) {
                $query->whereIn('privilege', (array) $privilegeIds);
            }

            if ($extraFilter) {
                $query->where($extraFilter);
            }

            $brother = $query->inRandomOrder()->first();

            if ($brother) {
                $assignedIds[] = $brother->id;
                return $brother->name;
            }

            return '';
        };

        if (empty($this->chairman)) {
            $this->chairman = $selectPerson([1, 2]);
        }

        if (empty($this->prayer)) {
            $this->prayer = $selectPerson([1, 2]);
        }

        if (!isset($this->programData['treasures']) || empty($this->programData['treasures'])) {
            $this->programData['treasures'] = [
                ['assignment' => '', 'name' => '', 'privilege' => 1, 'minutes' => ''],
                ['assignment' => 'Spiritual Gems', 'name' => '', 'privilege' => 1, 'minutes' => '10'],
                ['assignment' => 'Bible Reading', 'name' => '', 'privilege' => 1, 'minutes' => '4'],
            ];
        }

        foreach ($this->programData['treasures'] as $index => $row) {
            if (empty($row['name'])) {
                $privilegeId = $row['privilege'] ?? 1;
                $this->programData['treasures'][$index]['name'] = $selectPerson([$privilegeId]);
            }
        }

        if (!isset($this->programData['field_ministry']) || empty($this->programData['field_ministry'])) {
            $this->programData['field_ministry'] = [
                ['assignment' => '', 'student' => '', 'assistant' => '', 'type' => '', 'minutes' => ''],
                ['assignment' => '', 'student' => '', 'assistant' => '', 'type' => '', 'minutes' => ''],
                ['assignment' => '', 'student' => '', 'assistant' => '', 'type' => '', 'minutes' => ''],
            ];
        }

        foreach ($this->programData['field_ministry'] as $index => $row) {
            $studentModel = null;

            if (empty($row['student'])) {
                $studentModel = Brother::whereNotIn('id', $assignedIds)
                    ->inRandomOrder()
                    ->first();

                if ($studentModel) {
                    $assignedIds[] = $studentModel->id;
                    $this->programData['field_ministry'][$index]['student'] = $studentModel->name;
                }
            } else {
                $studentModel = Brother::where('name', $row['student'])->first();
            }

            if (empty($row['assistant']) && !empty($this->programData['field_ministry'][$index]['student'])) {
                $studentName = $this->programData['field_ministry'][$index]['student'];

                $assistantQuery = Brother::whereNotIn('id', $assignedIds)
                    ->where('name', '!=', $studentName);

                if ($studentModel && (int) $studentModel->baptized === 0) {
                    $assistantQuery->where('baptized', 1);
                } else {
                    $assistantQuery->where(fn($q) => $q->where('baptized', 1));
                }

                $assistant = $assistantQuery->inRandomOrder()->first();

                if ($assistant) {
                    $assignedIds[] = $assistant->id;
                    $this->programData['field_ministry'][$index]['assistant'] = $assistant->name;
                }
            }
        }

        if (!isset($this->programData['christian_living']) || empty($this->programData['christian_living'])) {
            $this->programData['christian_living'] = [
                ['assignment' => 'Song / Interlude', 'type' => 'song', 'song_number' => ''],
                ['assignment' => '', 'name' => '', 'minutes' => ''],
                ['assignment' => 'Congregation Bible Study', 'name' => '', 'minutes' => '30'],
            ];
        }

        $totalRows = count($this->programData['christian_living']);
        foreach ($this->programData['christian_living'] as $index => $row) {
            if (isset($row['type']) && $row['type'] === 'song') {
                continue;
            }

            if (empty($row['name'])) {
                if ($index === $totalRows - 1) {
                    $this->programData['christian_living'][$index]['name'] = $selectPerson([1, 2]);
                } else {
                    $privilegeId = $row['privilege'] ?? 1;
                    $this->programData['christian_living'][$index]['name'] = $selectPerson([$privilegeId, 1, 2]);
                }
            }
        }

        session()->flash('message', __('Program successfully auto-filled with available assignees.'));
    }

    public function render()
    {
        $monday = Carbon::parse($this->currentWeek);
        $sunday = (clone $monday)->addDays(6);

        return view('livewire.midweek-meetings.index', [
            'dateRangeText' => $monday->format('j F') . ' - ' . $sunday->format('j F Y')
        ]);
    }
}
