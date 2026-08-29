<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Brother extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'congregation_id',
        'name',
        'privilege',
        'genre',
        'age',
        'marital_status',
        'baptized',
        'last_asignation',
    ];

    protected $casts = [
        'marital_status' => 'boolean',
        'baptized' => 'boolean',
        'last_asignation' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function congregation(): BelongsTo
    {
        return $this->belongsTo(Congregation::class);
    }
}