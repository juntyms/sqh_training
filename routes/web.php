<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AssessmentFormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register/{slug}', [PublicRegistrationController::class, 'show'])
    ->name('public.registration.show');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::prefix('activities')->group(function () {
        Route::controller(ActivityController::class)->group(function () {
            Route::get('/', 'index')->name('activities.index');
            Route::get('/create', 'create')->name('activities.create');
            Route::post('/', 'store')->name('activities.store');
            Route::get('/{activity}/edit', 'edit')->name('activities.edit');
            Route::get('/{activity}', 'show')->name('activities.show');
            Route::put('/{activity}', 'update')->name('activities.update');
            Route::get('/{activity}/speakers/create', 'createSpeaker')->name('activities.speakers.create');
            Route::post('/{activity}/speakers', 'storeSpeaker')->name('activities.speakers.store');
            Route::delete('/{activity}/speakers/{speaker}', 'deleteSpeaker')->name('activities.speakers.delete');
        });
    });


    Route::get('/speakers', [ActivityController::class, 'speakersIndex'])->name('speakers.index');
    Route::get('/speakers/create', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/speakers', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/speakers/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/speakers/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update');

    Route::prefix('users')->group(function () {
        Route::controller(UserController::class)->group(function () {
            Route::get('/', 'index')->name('users.index');
            Route::get('/create', 'create')->name('users.create');
            Route::post('/', 'store')->name('users.store');
            Route::get('/{user}/edit', 'edit')->name('users.edit');
            Route::put('/{user}', 'update')->name('users.update');
            Route::delete('/{user}', 'delete')->name('users.delete');
        });
    });

    Route::prefix('assessment-forms')->group(function () {
        Route::controller(AssessmentFormController::class)->group(function () {
            Route::get('/', 'index')->name('assessment-forms.index');
            Route::get('/create', 'create')->name('assessment-forms.create');
            Route::post('/', 'store')->name('assessment-forms.store');
            Route::get('/{assessmentForm}', 'show')->name('assessment-forms.show');
            Route::get('/{assessmentForm}/edit', 'edit')->name('assessment-forms.edit');
            Route::put('/{assessmentForm}', 'update')->name('assessment-forms.update');
            Route::delete('/{assessmentForm}', 'destroy')->name('assessment-forms.destroy');
            Route::post('/{assessmentForm}/duplicate', 'duplicate')->name('assessment-forms.duplicate');
        });
    });
});
