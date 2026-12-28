<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\MyOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TicketCheckController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // UC1 (referentni): kupovina karte uz proveru slobodnih mesta
    Route::get('/utakmice', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/utakmice/{game}', [ShopController::class, 'show'])->name('shop.show');
    Route::post('/utakmice/{game}/kupi', [ShopController::class, 'buy'])->name('shop.buy');

    // Porudzbine kupca, simulirano placanje i UC2: otkazivanje
    Route::get('/moje-porudzbine', [MyOrderController::class, 'index'])->name('my-orders.index');
    Route::get('/moje-porudzbine/{order}', [MyOrderController::class, 'show'])->name('my-orders.show');
    Route::post('/moje-porudzbine/{order}/plati', [MyOrderController::class, 'pay'])->name('my-orders.pay');
    Route::post('/moje-porudzbine/{order}/otkazi', [MyOrderController::class, 'cancel'])->name('my-orders.cancel');

    // UC3: provera karte na ulazu (kontrolor ili admin)
    Route::middleware('role:kontrolor,admin')->group(function () {
        Route::get('/provera-karte', [TicketCheckController::class, 'create'])->name('ticket-check.create');
        Route::post('/provera-karte', [TicketCheckController::class, 'store'])->name('ticket-check.store');
    });

    // Administracija: resource kontroleri generisani Blueprint-om (CRUD)
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::resource('games', GameController::class);
        Route::resource('sectors', SectorController::class);
        Route::resource('orders', OrderController::class);
        Route::resource('tickets', TicketController::class);
    });
});

require __DIR__.'/auth.php';
