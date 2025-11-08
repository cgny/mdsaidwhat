<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    // '2fa.verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('HomeView',[]);
    })->name('dashboard');
});

// ALL protected app routes should also require 2FA:
Route::middleware('2fa.verified')->group(function () {
    // ... your existing v1 routes, e.g. hospitals, doctors, /me, notes, etc.
});
