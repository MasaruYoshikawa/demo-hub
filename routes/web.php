<?php

use App\Http\Controllers\DemoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\SongController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('livewire.welcome');
})->name('home');

Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('google-auth');
Route::get('auth/google/callback', [GoogleAuthController::class, 'callbackGoogle']);

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

// Route::resource('songs', SongController::class);

Route::get('/demos', \App\Livewire\Demos\Index::class)->name('demos.index');
Route::get('/demos/create/{songid}', \App\Livewire\Demos\Create::class)->name('demos.create');
Route::get('/demos/show/{demo}', \App\Livewire\Demos\Show::class)->name('demos.show');
Route::get('/demos/update/{demo}', \App\Livewire\Demos\Edit::class)->name('demos.edit');

Route::get('/songs', \App\Livewire\Songs\Index::class)->name('songs.index');
Route::get('/songs/create', \App\Livewire\Songs\Create::class)->name('songs.create');
Route::get('/songs/show/{song}', \App\Livewire\Songs\Show::class)->name('songs.show');
Route::get('/songs/update/{song}', \App\Livewire\Songs\Edit::class)->name('songs.edit');

Route::get('/groups', \App\Livewire\Groups\Index::class)->name('groups.index');
Route::get('/groups/create', \App\Livewire\Groups\Create::class)->name('groups.create');
Route::get('/groups/show/{group}', \App\Livewire\Groups\Show::class)->name('groups.show');
Route::get('/groups/update/{group}', \App\Livewire\Groups\Edit::class)->name('groups.edit');

Route::get('/inquiry', \App\Livewire\Inquiry\Index::class)->name('inquiry.index');

Route::get('/instruction', function () {
    return view('livewire.instruction');
})->name('instruction');


require __DIR__.'/auth.php';
