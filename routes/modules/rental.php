<?php

use App\Http\Controllers\Admin\Rental\RentalDashboardController;
use Illuminate\Support\Facades\Route;

// Rental orders, calendar and return pages.
Route::middleware('auth')
    ->prefix('dashboard/rental')
    ->name('rentals.')
    ->controller(RentalDashboardController::class)
    ->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/calendar', 'calendar')->name('calendar');
        Route::get('/orders/create', 'form')->name('create');
        Route::get('/orders/{rental}/edit', 'form')->whereNumber('rental')->name('edit');
        Route::get('/orders/export', 'export')->name('export');
        Route::post('/orders/import', 'import')->name('import');
        Route::post('/orders', 'save')->name('store');
        Route::put('/orders/{rental}', 'save')->whereNumber('rental')->name('update');
        Route::post('/orders/{rental}/return', 'markReturned')->whereNumber('rental')->name('return');
        Route::get('/{section}', 'listing')->whereIn('section', ['orders', 'overdue'])->name('section');
    });
