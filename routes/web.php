<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register/{slug}', [PublicRegistrationController::class, 'show'])
    ->name('public.registration.show');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create');
    Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::get('/activities/{activity}/speakers/create', [ActivityController::class, 'createSpeaker'])->name('activities.speakers.create');
    Route::post('/activities/{activity}/speakers', [ActivityController::class, 'storeSpeaker'])->name('activities.speakers.store');
    Route::delete('/activities/{activity}/speakers/{speaker}', [ActivityController::class, 'deleteSpeaker'])->name('activities.speakers.delete');

    Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');

    Route::get('/speakers', [ActivityController::class, 'speakersIndex'])->name('speakers.index');
    Route::get('/speakers/create', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/speakers', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/speakers/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/speakers/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update');
});
