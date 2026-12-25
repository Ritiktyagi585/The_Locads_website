<?php

use App\Http\Controllers\Admin\Inventory\InventoryController;
use Illuminate\Support\Facades\Route;

// Inventory pages and stock actions.
Route::middleware('auth')
    ->prefix('dashboard/inventory')
    ->controller(InventoryController::class)
    ->name('inventory.')
    ->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/export', 'export')->name('export');
        Route::post('/import', 'import')->name('import');
        Route::get('/screens', 'screens')->name('screens');
        Route::get('/add-stock', 'create')->name('create');
        Route::post('/screens', 'store')->name('store');
        Route::get('/screens/{screen}/edit', 'edit')->whereNumber('screen')->name('edit');
        Route::get('/screens/{screen}', 'show')->name('show');
        Route::patch('/screens/{screen}', 'update')->name('update');
        Route::delete('/screens/{screen}', 'destroy')->whereNumber('screen')->name('destroy');
        Route::get('/movements', 'movements')->name('movements');
    });
