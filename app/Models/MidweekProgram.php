<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MidweekProgram extends Model
{
    protected $fillable = [
        'week_start',
        'is_special',
        'special_reason',
        'chairman',
        'opening_song',
        'closing_song',
        'prayer',
        'payload',
    ];

    protected $casts = [
        'payload' => 'array',
        'is_special' => 'boolean',
        'week_start' => 'date',
    ];
}
