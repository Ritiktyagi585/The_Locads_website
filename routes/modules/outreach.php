<?php

use App\Http\Controllers\Admin\Outreach\OutreachDashboardController;
use Illuminate\Support\Facades\Route;

// Outreach screens, advertisements and campaigns.
Route::middleware('auth')
    ->prefix('dashboard/outreach')
    ->name('outreach-dashboard.')
    ->controller(OutreachDashboardController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::post('/import', 'import')->name('import');
        Route::get('/{section}', 'index')->whereIn('section', ['screens', 'advertisements', 'campaigns'])->name('section');
        Route::get('/{kind}/create', 'form')->whereIn('kind', ['screens', 'advertisements', 'campaigns'])->name('create');
        Route::get('/{kind}/{id}/edit', 'form')->whereIn('kind', ['screens', 'advertisements', 'campaigns'])->whereNumber('id')->name('edit');
        Route::get('/screens/{id}/photo', 'photo')->whereNumber('id')->name('photo');
        Route::post('/{kind}', 'save')->whereIn('kind', ['screens', 'advertisements', 'campaigns'])->name('store');
        Route::put('/{kind}/{id}', 'save')->whereIn('kind', ['screens', 'advertisements', 'campaigns'])->whereNumber('id')->name('update');
    });
