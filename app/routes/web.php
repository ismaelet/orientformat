<?php

use App\Http\Controllers\HelpController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Middleware\Locale;
use Illuminate\Support\Facades\Route;

// Localization
Route::get('locale/{locale}', [LocaleController::class, 'switchLocale'])->name('locale.switch');

// Home
Route::get('', [HomeController::class, 'index'])->middleware(['auth', Locale::class])->name('home');

// Privacy
Route::view('privacy', 'privacy')->name('privacy');

// Help
Route::get('help', [HelpController::class, 'index'])->name('help');

Route::get('help/ticket/open', [HelpController::class, 'openTicket'])->name('help.ticket.open');
Route::post('help/ticket/store', [HelpController::class, 'storeTicket'])
    ->middleware('throttle:6,1')
    ->name('help.ticket.store');

include __DIR__.'/web-legacy.php';

include __DIR__.'/web-admin.php';
include __DIR__.'/web-auth.php';
include __DIR__.'/web-student.php';
include __DIR__.'/web-teacher.php';
include __DIR__.'/web-administrator.php';
