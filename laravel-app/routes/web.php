<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TicketController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\TransactionController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Detail Event
Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');

// Checkout
Route::get('/checkout/{event}', [CheckoutController::class, 'create'])
    ->name('checkout.create');

Route::post('/checkout/{event}', [CheckoutController::class, 'store'])
    ->name('checkout.store');

// Payment Midtrans
Route::get('/payment/{order_id}', [CheckoutController::class, 'payment'])
    ->name('checkout.payment');

// Success Payment
Route::get('/payment/success/{order_id}', [CheckoutController::class, 'success'])
    ->name('checkout.success');

// Tiket Saya
Route::get('/my-ticket', [TicketController::class, 'index'])
    ->name('ticket');

/*
|--------------------------------------------------------------------------
| TEST STORAGE
|--------------------------------------------------------------------------
*/

Route::get('/tes-gambar', function () {

    $event = \App\Models\Event::latest()->first();

    if (!$event) {
        return 'BELUM ADA EVENT';
    }

    return Storage::disk('public')->exists($event->poster_path)
        ? 'ADA'
        : 'TIDAK ADA';
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::middleware(['admin'])->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Event
        Route::resource('events', AdminEventController::class);

        // Transaction
        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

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