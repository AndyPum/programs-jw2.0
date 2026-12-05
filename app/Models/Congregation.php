<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Congregation extends Model
{
    protected $fillable = [
        'id',
        'name',
        'slug',
        'city',
        'created_at',
        'updated_at',
        'access_code',
    ];
}
