<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Index as IndexLivewire;
use App\Livewire\MidweekMeetings\Index as MidweekMeetings;
use App\Livewire\Brothers\Index as BrothersIndex;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', IndexLivewire::class)->name('home');
    Route::get('/midweek-meetings', MidweekMeetings::class)->name('midweek-meetings.index');
    Route::get('/brothers', BrothersIndex::class)->name('brothers.index');
});

require __DIR__.'/settings.php';
