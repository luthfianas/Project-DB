<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartnerController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Route Detail Event (Sesuai Modul P9)
Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');

// Route Checkout
Route::get('/checkout/{id}', [EventController::class, 'checkout'])
    ->name('checkout');

Route::get('/my-ticket', [TicketController::class, 'index'])
    ->name('ticket');

Route::prefix('admin')->name('admin.')->group(function () {

    // Login Admin
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['admin'])->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('events', AdminEventController::class);

        Route::get('/transactions', function () {
            return view('admin.transaction');
        })->name('transaction');

        // Category
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories');

        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories/store', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{id}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

        // Partner
        Route::get('/partners', [PartnerController::class, 'index'])
            ->name('partners.index');

        Route::get('/partners/create', [PartnerController::class, 'create'])
            ->name('partners.create');

        Route::post('/partners/store', [PartnerController::class, 'store'])
            ->name('partners.store');

        Route::get('/partners/{id}/edit', [PartnerController::class, 'edit'])
            ->name('partners.edit');

        Route::put('/partners/{id}', [PartnerController::class, 'update'])
            ->name('partners.update');

        Route::delete('/partners/{id}', [PartnerController::class, 'destroy'])
            ->name('partners.destroy');

    });

});