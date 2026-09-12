<?php

use App\Http\Middleware\EnsureCodeIsVerified as MiddlewareEnsureCodeIsVerified;
use Illuminate\Support\Facades\Route;
use App\Livewire\Index as IndexLivewire;

use App\Livewire\MidweekMeetings\Index as MidweekMeetings;
use App\Livewire\MidweekMeetings\MidweekExportPDF as MidweekPdfController;

use App\Livewire\Brothers\Index as BrothersIndex;

use App\Livewire\Auth\VerifyCode;
use App\Livewire\Board\Index as BoardIndex;
use App\Livewire\Board\MidweekMeetings as BoardMidweekMeetings;

Route::get('/access-code', VerifyCode::class)->name('code.verify');

Route::middleware([MiddlewareEnsureCodeIsVerified::class])->group(function () {
    Route::get('/board/midweek-meetings', BoardMidweekMeetings::class)->name('board.public.midweek-meetings');
    Route::get('/board', BoardIndex::class)->name('board.index');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', IndexLivewire::class)->name('home');

    Route::get('/midweek-meetings', MidweekMeetings::class)->name('midweek-meetings.index');
    Route::get('/midweek/pdf/{week}', [MidweekPdfController::class, 'generate'])->name('midweek.pdf');

    Route::get('/brothers', BrothersIndex::class)->name('brothers.index');
});

require __DIR__.'/settings.php';
