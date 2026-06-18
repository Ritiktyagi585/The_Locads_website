<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Website Routes
|--------------------------------------------------------------------------
*/

Route::controller(PageController::class)->group(function () {
    Route::redirect('/', '/home-digital-signage-company');
    Route::get('home-digital-signage-company', 'home')->name('home');
    Route::redirect('/home', '/home-digital-signage-company');

    Route::get('/about-digital-signage-company', 'about')->name('about');
    Route::redirect('/about', '/about-digital-signage-company');

    Route::get('/digital-signage-services', 'services')->name('services');
    Route::redirect('/services', '/digital-signage-services');

    Route::get('/digital-signage-solutions-for-industries', 'industries')->name('industries');
    Route::redirect('/industries', '/digital-signage-solutions-for-industries');

    Route::get('/digital-signage-franchise', 'signage')->name('signage');
    Route::redirect('/signage', '/digital-signage-franchise');

    Route::get('/digital-signage-contact', 'contact')->name('contact');
    Route::redirect('/contact', '/digital-signage-contact');
    Route::redirect('/contact-digital-signage-experts', '/digital-signage-contact');

    Route::get('/book-digital-signage-demo', 'bookDemo')->name('contact.alt');
    Route::redirect('/book-demo', '/book-digital-signage-demo');
    Route::redirect('/contact-alt', '/book-digital-signage-demo');

    Route::get('/digital-signage-faqs', 'faq')->name('faq');
    Route::redirect('/faq', '/digital-signage-faqs');

    Route::get('/privacy-policy', 'privacyPolicy')->name('privacy.policy');
    Route::get('/terms-of-service', 'termsOfService')->name('terms.service');
});
Route::get('/dashboard/enquiries', [EnquiryController::class, 'index'])
    ->middleware('auth')
    ->name('enquiries.index');
Route::get('/dashboard/licence', [EnquiryController::class, 'licence'])
    ->middleware('auth')
    ->name('licence.index');
Route::put('/dashboard/licence/{enquiry}', [EnquiryController::class, 'updateLicence'])
    ->middleware('auth')
    ->name('licence.update');
Route::put('/dashboard/enquiries/{enquiry}', [EnquiryController::class, 'update'])
    ->middleware('auth')
    ->name('enquiries.update');
Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');
Route::post('/lead-capture', [EnquiryController::class, 'storeLeadCapture'])->name('lead.capture.store');
Route::post('/licence', [LicenseController::class, 'store'])->name('licence.store');

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
*/
Route::prefix('products')->name('products.')->controller(ProductController::class)->group(function () {
    Route::get('/', 'indexA')->name('index');
    Route::get('/software-platform', 'indexB')->name('index-b');
    Route::get('/all-products', 'indexC')->name('index-c');
    Route::get('/indoor-displays', 'indexD')->name('index-d');
    Route::get('/outdoor-window-displays', 'indexE')->name('index-e');
    Route::get('/media-players', 'indexF')->name('index-f');
    Route::get('/software-licenses', 'indexG')->name('index-g');
    Route::get('/rental-products', 'publicRentals')->name('rental-products');
    Route::redirect('/style-b', '/products/software-platform');
    Route::redirect('/style-c', '/products/all-products');
    Route::redirect('/style-d', '/products/indoor-displays');
    Route::redirect('/style-e', '/products/outdoor-window-displays');
    Route::redirect('/style-f', '/products/media-players');
    Route::redirect('/style-g', '/products/software-licenses');
    Route::get('/detail', 'showA')->name('show');
    Route::get('/detail-b', 'showB')->name('show-b');
    Route::get('/item/{productSlug}', 'showProduct')->name('detail');
    Route::get('/create', 'create')->middleware('auth')->name('create');
    Route::get('/rentals', 'rentals')->middleware('auth')->name('rentals');
    Route::post('/', 'store')->middleware('auth')->name('store');
    Route::put('/{productId}', 'update')->middleware('auth')->name('update');
    Route::delete('/{productId}', 'destroy')->middleware('auth')->name('destroy');
});

/*
|--------------------------------------------------------------------------
| Blog
|--------------------------------------------------------------------------
*/
Route::prefix('blog')->name('blog.')->controller(BlogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/post', 'show')->name('post');
    Route::get('/{blogSlug}', 'show')->name('show');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD ROUTES
|--------------------------------------------------------------------------
*/

// Admin login page
Route::get('/admin', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::redirect('/login', '/admin');

// Admin login submit
Route::post('/admin', [AuthController::class, 'login'])->middleware('guest');

// Dashboard (protected)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/update-password', [AuthController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('update.password');
