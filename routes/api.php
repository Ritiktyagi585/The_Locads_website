<?php

use App\Http\Controllers\Admin\LicenseController;
use Illuminate\Support\Facades\Route;

Route::post('/activate', [LicenseController::class, 'verify'])->name('licence.verify');
