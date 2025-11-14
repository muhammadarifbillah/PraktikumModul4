<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::view('/settings/profile', 'settings.profile')
    ->middleware('auth')
    ->name('settings.profile');
    Route::view('/settings/password', 'settings.password')
    ->middleware('auth')
    ->name('settings.password');
    Route::view('/settings/appearance', 'settings.appearance')
    ->middleware('auth')
    ->name('settings.appearance');
});

Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

require __DIR__.'/auth.php';
