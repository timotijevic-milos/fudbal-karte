<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\GameController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Prijava za API: vraca Bearer token (Laravel Sanctum)
Route::post('/login', [AuthTokenController::class, 'store'])->name('api.login');

// Javne GET rute: kolekcija utakmica i jedna utakmica
Route::get('/games', [GameController::class, 'index'])->name('api.games.index');
Route::get('/games/{game}', [GameController::class, 'show'])->name('api.games.show');

// Izmene podataka samo za administratora sa tokenom
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/games', [GameController::class, 'store'])->name('api.games.store');
    Route::put('/games/{game}', [GameController::class, 'update'])->name('api.games.update');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('api.games.destroy');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
