<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\AuthController;

/* =========================
   ADMIN PROPERTY
========================= */

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', fn () => view('admin.dashboard'))
        ->name('dashboard');

    Route::get('/property', [PropertyController::class, 'adminIndex'])
        ->name('property.index');

    Route::post('/property', [PropertyController::class, 'store'])
        ->name('property.store');

    Route::put('/property/{id}', [PropertyController::class, 'update'])
        ->name('property.update');

    Route::delete('/property/{id}', [PropertyController::class, 'destroy'])
        ->name('property.destroy');
});



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| STATIC PAGES
|--------------------------------------------------------------------------
*/

Route::view('/about', 'pages.about')->name('about');
Route::view('/service', 'pages.service')->name('service');
Route::view('/contact', 'pages.contact')->name('contact');

/*
|--------------------------------------------------------------------------
| PROPERTY
|--------------------------------------------------------------------------
*/

Route::get('/property', [PropertyController::class, 'index'])
    ->name('property.index');

Route::get('/property/{id}', [PropertyController::class, 'show'])
    ->name('property.show');
