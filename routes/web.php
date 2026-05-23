<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartnerController;

/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/event/{id}', [EventController::class, 'show'])
    ->name('events.show');

Route::get('/checkout', [EventController::class, 'checkout'])
    ->name('checkout');

Route::get('/my-ticket', [TicketController::class, 'index'])
    ->name('ticket');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/',
        [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | EVENTS CRUD
    |--------------------------------------------------------------------------
    */

    Route::resource('events', AdminEventController::class);

    /*
    |--------------------------------------------------------------------------
    | TRANSACTION
    |--------------------------------------------------------------------------
    */

    Route::get('/transactions', function () {
        return view('admin.transaction');
    })->name('transaction');

    /*
    |--------------------------------------------------------------------------
    | CATEGORY
    |--------------------------------------------------------------------------
    */

    // READ
    Route::get('/categories',
        [CategoryController::class, 'index'])
        ->name('categories');

    // CREATE FORM
    Route::get('/categories/create',
        [CategoryController::class, 'create'])
        ->name('categories.create');

    // STORE DATA
    Route::post('/categories/store',
        [CategoryController::class, 'store'])
        ->name('categories.store');

    // EDIT FORM
    Route::get('/categories/{id}/edit',
        [CategoryController::class, 'edit'])
        ->name('categories.edit');

    // UPDATE DATA
    Route::put('/categories/{id}',
        [CategoryController::class, 'update'])
        ->name('categories.update');

    // DELETE DATA
    Route::delete('/categories/{id}',
        [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    /*
    |--------------------------------------------------------------------------
    | PARTNER CRUD
    |--------------------------------------------------------------------------
    */

    // READ
    Route::get('/partners',
        [PartnerController::class, 'index'])
        ->name('partners.index');

    // CREATE FORM
    Route::get('/partners/create',
        [PartnerController::class, 'create'])
        ->name('partners.create');

    // STORE DATA
    Route::post('/partners/store',
        [PartnerController::class, 'store'])
        ->name('partners.store');

    // EDIT FORM
    Route::get('/partners/{id}/edit',
        [PartnerController::class, 'edit'])
        ->name('partners.edit');

    // UPDATE DATA
    Route::put('/partners/{id}',
        [PartnerController::class, 'update'])
        ->name('partners.update');

    // DELETE DATA
    Route::delete('/partners/{id}',
        [PartnerController::class, 'destroy'])
        ->name('partners.destroy');

});