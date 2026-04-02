<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register/{slug}', [PublicRegistrationController::class, 'show'])
    ->name('public.registration.show');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
