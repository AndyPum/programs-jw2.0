<?php

use App\Http\Middleware\EnsureCodeIsVerified as MiddlewareEnsureCodeIsVerified;
use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard\Index as IndexDashboard;
use App\Livewire\Homepage\Index as PublicHomepage;

use App\Livewire\MidweekMeetings\Index as MidweekMeetings;
use App\Livewire\MidweekMeetings\MidweekExportPDF as MidweekPdfController;

use App\Livewire\Brothers\Index as BrothersIndex;

use App\Livewire\Auth\VerifyCode;
use App\Livewire\Board\Index as BoardIndex;
use App\Livewire\Board\MidweekMeetings as BoardMidweekMeetings;

use App\Livewire\Auth\CongregationRegister as CongregationRegister;

Route::get('/access-code', VerifyCode::class)->name('code.verify');

Route::middleware([MiddlewareEnsureCodeIsVerified::class])->group(function () {
    Route::get('/board/midweek-meetings', BoardMidweekMeetings::class)->name('board.public.midweek-meetings');
    Route::get('/board', BoardIndex::class)->name('board.index');
});

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
});

Route::get('/', PublicHomepage::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', IndexDashboard::class)->name('dashboard');

    Route::get('/midweek-meetings', MidweekMeetings::class)->name('midweek-meetings.index');
    Route::get('/midweek/pdf/{week}', [MidweekPdfController::class, 'generate'])->name('midweek.pdf');

    Route::get('/brothers', BrothersIndex::class)->name('brothers.index');
});

require __DIR__.'/settings.php';
