<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketApiController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('tickets.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::resource('tickets', TicketController::class);
    Route::view('/mvp', 'mvp.index')->name('mvp.index');
    Route::get('/mvvm', function () {
        $categories = \App\Models\Category::select('id', 'name')->orderBy('name')->get();

        return view('mvvm.index', compact('categories'));
    })->name('mvvm.index');

    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/tickets', [TicketApiController::class, 'index'])->name('tickets.index');
        Route::post('/tickets', [TicketApiController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [TicketApiController::class, 'show'])->name('tickets.show');
    });
});
Route::get('/profil-pelapor', [TicketController::class, 'profil'])->name('tickets.profil');