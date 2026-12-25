<?php

use App\Http\Controllers\Admin\Sales\ScreenPaymentController;
use App\Http\Controllers\Admin\Sales\ScreenSaleController;
use Illuminate\Support\Facades\Route;

// Sales orders, invoices and payments.
Route::middleware('auth')
    ->prefix('dashboard/sales')
    ->controller(ScreenSaleController::class)
    ->name('screen-sales.')
    ->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/all', 'index')->name('index');
        Route::get('/orders', 'orders')->name('orders');
        Route::get('/invoices', 'invoices')->name('invoices');
        Route::post('/import', 'import')->name('import');
        Route::get('/payments', [ScreenPaymentController::class, 'index'])->name('payments');
        Route::get('/new', 'create')->name('create');
        Route::post('/orders', 'store')->name('store');
        Route::get('/orders/{sale}', 'show')->name('show');
        Route::get('/orders/{sale}/edit', 'edit')->name('edit');
        Route::put('/orders/{sale}', 'update')->name('update');
        Route::delete('/orders/{sale}', 'destroy')->name('destroy');
        Route::get('/orders/{sale}/invoice', 'downloadInvoice')->name('download-invoice');
        Route::patch('/orders/{sale}', 'updateOrder')->name('update-order');
        Route::post('/orders/{sale}/payments', 'recordPayment')->name('record-payment');
    });
