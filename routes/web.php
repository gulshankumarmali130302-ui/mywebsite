<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;


/*
|--------------------------------------------------------------------------
| FRONTEND CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Front\FrontendController;
use App\Http\Controllers\Front\ContactController as FrontContactController;


/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

Route::controller(FrontendController::class)->group(function () {

    Route::get('/', 'home')->name('home');

    Route::get('/about', 'about')->name('about');

    Route::get('/products', 'product')->name('product');
    Route::get('/product/{slug}', 'productDetails')
        ->name('product.details');


    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/manufacturing-process', 'manufacturingProcess')
    ->name('manufacturing.process');
     Route::get('/oem-manufacturing', 'oemManufacturing')
    ->name('oem.manufacturing');
     Route::get('/export-markets', 'exportMarkets')
    ->name('export.markets');

});


/*
|--------------------------------------------------------------------------
| FRONTEND CONTACT
|--------------------------------------------------------------------------
*/

Route::controller(FrontContactController::class)->group(function () {

    Route::get('/contact', 'index')->name('contact');

    Route::post('/contact', 'store')->name('contact.store');

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {

    Route::get('/login', 'showLogin')->name('login');

    Route::post('/login', 'login');

    Route::post('/logout', 'logout')->name('logout');

});


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware('auth')
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */

    Route::controller(SettingController::class)->group(function () {

        Route::get('/settings', 'index')
            ->name('admin.settings.index');

        Route::post('/settings', 'update')
            ->name('admin.settings.update');

    });


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::controller(ProfileController::class)->group(function () {

        Route::get('/profile', 'index')
            ->name('admin.profile.index');

        Route::get('/profile/create', 'create')
            ->name('admin.profile.create');

        Route::post('/profile/store', 'store')
            ->name('admin.profile.store');

        Route::get('/profile/edit/{id}', 'edit')
            ->name('admin.profile.edit');

        Route::put('/profile/update/{id}', 'update')
            ->name('admin.profile.update');

        Route::delete('/profile/delete/{id}', 'destroy')
            ->name('admin.profile.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | CHANGE PASSWORD
    |--------------------------------------------------------------------------
    */

    Route::controller(ProfileController::class)->group(function () {

        Route::get('/change-password', 'changePassword')
            ->name('admin.password.edit');

        Route::post('/change-password/update', 'updatePassword')
            ->name('admin.password.update');

    });


    /*
    |--------------------------------------------------------------------------
    | GALLERY
    |--------------------------------------------------------------------------
    */

    Route::controller(GalleryController::class)->group(function () {

        Route::get('/gallery', 'index')
            ->name('admin.gallery.index');

        Route::get('/gallery/create', 'create')
            ->name('admin.gallery.create');

        Route::post('/gallery/store', 'store')
            ->name('admin.gallery.store');

        Route::get('/gallery/{id}/edit', 'edit')
            ->name('admin.gallery.edit');

        Route::put('/gallery/{id}/update', 'update')
            ->name('admin.gallery.update');

        Route::delete('/gallery/{id}/delete', 'destroy')
            ->name('admin.gallery.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | CONTACT
    |--------------------------------------------------------------------------
    */

    Route::controller(ContactController::class)->group(function () {

        Route::get('/contact', 'index')
            ->name('admin.contact.index');

        Route::delete('/contact/{id}', 'destroy')
            ->name('admin.contact.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | PRODUCT
    |--------------------------------------------------------------------------
    */

    Route::controller(ProductController::class)->group(function () {

        Route::get('/product', 'index')
            ->name('admin.product.index');

        Route::get('/product/create', 'create')
            ->name('admin.product.create');

        Route::post('/product/store', 'store')
            ->name('admin.product.store');

        Route::get('/product/{id}/edit', 'edit')
            ->name('admin.product.edit');

        Route::put('/product/{id}/update', 'update')
            ->name('admin.product.update');

        Route::delete('/product/{id}/delete', 'destroy')
            ->name('admin.product.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | BANNER
    |--------------------------------------------------------------------------
    */

    Route::controller(BannerController::class)->group(function () {

        Route::get('/banner', 'index')
            ->name('admin.banner.index');

        Route::get('/banner/create', 'create')
            ->name('admin.banner.create');

        Route::post('/banner/store', 'store')
            ->name('admin.banner.store');

        Route::get('/banner/{id}/edit', 'edit')
            ->name('admin.banner.edit');

        Route::put('/banner/{id}/update', 'update')
            ->name('admin.banner.update');

        Route::delete('/banner/{id}/delete', 'destroy')
            ->name('admin.banner.destroy');

    });

});