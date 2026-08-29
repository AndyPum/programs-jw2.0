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
        MidweekProgram::updateOrCreate(
            ['week_start' => $this->currentWeek],
            [
                'is_special' => $this->isSpecial,
                'special_reason' => $this->isSpecial ? $this->specialReason : null,
                'chairman' => $this->chairman,
                'opening_song' => $this->openingSong,
                'closing_song' => $this->closingSong,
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

    public function render()
    {
        $monday = Carbon::parse($this->currentWeek);
        $sunday = (clone $monday)->addDays(6);

        return view('livewire.midweek-meetings.index', [
            'dateRangeText' => $monday->format('j F') . ' - ' . $sunday->format('j F Y')
        ]);
    }
}
