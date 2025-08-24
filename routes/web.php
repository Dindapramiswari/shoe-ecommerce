<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

// Homepage (hanya bisa diakses setelah login)
Route::get('/', [FrontController::class, 'index'])
    ->name('front.index')
    ->middleware('auth');

// Browse by category
Route::get('/browse/{category:slug}', [FrontController::class, 'category'])
    ->name('front.category');

// Detail produk
Route::get('/details/{shoe:slug}', [FrontController::class, 'details'])
    ->name('front.details');

// Order process
Route::post('/order/begin/{shoe:slug}', [OrderController::class, 'saveOrder'])
    ->name('front.save_order');

Route::get('/order/booking', [OrderController::class, 'booking'])
    ->name('front.booking');

Route::get('/order/booking/customer-data', [OrderController::class, 'customerData'])
    ->name('front.customer_data');

Route::post('/order/booking/customer-data/save', [OrderController::class, 'saveCustomerData'])
    ->name('front.save_customer_data');

Route::get('/order/payment', [OrderController::class, 'payment'])
    ->name('front.payment');

Route::post('/order/payment/confirm', [OrderController::class, 'paymentConfirm'])
    ->name('front.payment_confirm');

Route::get('/order/finished/{productTransaction:id}', [OrderController::class, 'orderFinished'])
    ->name('front.order_finished');

require __DIR__.'/auth.php';

