<?php

use App\Http\Controllers\Admin\Lead\SalesLeadController;
use Illuminate\Support\Facades\Route;

// Lead Management pages and actions.
Route::middleware('auth')
    ->prefix('dashboard/lead-management')
    ->controller(SalesLeadController::class)
    ->name('sales.')
    ->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/export', 'export')->name('export');
        Route::get('/leads', 'index')->name('index');
        Route::get('/leads/create', 'create')->name('create');
        Route::post('/leads', 'store')->name('store');
        Route::get('/leads/{lead}/edit', 'edit')->name('edit');
        Route::put('/leads/{lead}', 'update')->name('update');
        Route::post('/import/preview', 'preview')->name('preview');
        Route::post('/import/upload', 'uploadImport')->name('upload-import');
        Route::post('/import', 'import')->name('import');
    });
