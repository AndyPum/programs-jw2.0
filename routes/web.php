<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Index as IndexLivewire;
use App\Livewire\MidweekMeetings\Index as MidweekMeetings;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', IndexLivewire::class)->name('home');
    Route::get('/midweek-meetings', MidweekMeetings::class)->name('midweek-meetings.index');
});

require __DIR__.'/settings.php';
