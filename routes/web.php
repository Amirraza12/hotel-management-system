<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\BookingConroller;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingReportController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentReportController;

    // Route::get('/', function () {
    //     return view('welcome');
    // });

// Dashboard
// Route::get('/dashboard', function () {
//     return view('dashboard');

// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Room Types Routes
Route::middleware(['auth', 'verified'])->prefix('room-types')->name('room-types.')->group(function () {
    Route::get('/', [RoomTypeController::class, 'index'])->name('index');
    Route::get('/get-data', [RoomTypeController::class, 'getData'])->name('data');
    Route::post('/store', [RoomTypeController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [RoomTypeController::class, 'edit'])->name('edit');
    Route::put('/{id}', [RoomTypeController::class, 'update'])->name('update');
    Route::delete('/{id}', [RoomTypeController::class, 'destroy'])->name('destroy');
});

// Room Routes
Route::middleware(['auth', 'verified'])->prefix('rooms')->name('rooms.')->group(function () {
    Route::get('/', [RoomController::class, 'index'])->name('index');
    Route::get('/get-data', [RoomController::class, 'getData'])->name('data');
    Route::get('/room-types', [RoomController::class, 'roomTypesDropdown'])->name('room-types');
    Route::post('/store', [RoomController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [RoomController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [RoomController::class, 'update'])->name('update'); // POST because of file upload
    Route::delete('/{id}', [RoomController::class, 'destroy'])->name('destroy');
});

// Guest Route
Route::middleware(['auth', 'verified'])->prefix('customers')->name('customers.')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('index');
    Route::get('/get-data', [CustomerController::class, 'getData'])->name('data');
    Route::post('/store', [CustomerController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [CustomerController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CustomerController::class, 'update'])->name('update');
    Route::delete('/{id}', [CustomerController::class, 'destroy'])->name('destroy');
});

// Booking Route
Route::middleware(['auth', 'verified'])->prefix('bookings')->name('bookings.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/get-data', [BookingController::class, 'getData'])->name('data');
    Route::get('/customers-dropdown', [BookingController::class, 'customersDropdown'])->name('customers-dropdown');
    Route::get('/rooms-dropdown', [BookingController::class, 'roomsDropdown'])->name('rooms-dropdown');
    Route::post('/store', [BookingController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [BookingController::class, 'edit'])->name('edit');
    Route::put('/{id}', [BookingController::class, 'update'])->name('update');
    Route::delete('/{id}', [BookingController::class, 'destroy'])->name('destroy');
    Route::get('/check_in', [BookingController::class, 'check_in'])->name('check_in');
    Route::get('/check_out', [BookingController::class, 'check_out'])->name('check_out');
});


Route::middleware(['auth'])->group(function () {

    // ---------------- CHECK IN ----------------
    Route::prefix('checkin')->name('checkin.')->group(function () {
        Route::get('/', [BookingController::class, 'check_in'])->name('index');
        Route::get('/list', [BookingController::class, 'checkInList'])->name('list');
        Route::post('/{id}/process', [BookingController::class, 'processCheckIn'])->name('process');
        Route::get('/{id}/edit', [BookingController::class, 'editGuest'])->name('edit');
        Route::post('/update', [BookingController::class, 'updateGuest'])->name('update');
        Route::delete('/{id}', [BookingController::class, 'destroy'])->name('destroy');
    });

    // ---------------- CHECK OUT ----------------
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [BookingController::class, 'check_out'])->name('index');
        Route::get('/list', [BookingController::class, 'checkOutList'])->name('list');
        Route::post('/{id}/process', [BookingController::class, 'processCheckOut'])->name('process');
        Route::get('/{id}/edit', [BookingController::class, 'editGuest'])->name('edit');
        Route::post('/update', [BookingController::class, 'updateGuest'])->name('update');
        Route::delete('/{id}', [BookingController::class, 'destroy'])->name('destroy');
    });
});

// Billing Route
Route::middleware(['auth', 'verified'])->prefix('billings')->name('billings.')->group(function () {
    Route::get('/', [BillingController::class, 'index'])->name('payment');
    Route::get('/invoice', [BillingController::class, 'invoice'])->name('invoice');
});


Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::get('/payments/list', [PaymentController::class, 'getData'])->name('payments.list');
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
Route::get('/payments/{id}/edit', [PaymentController::class, 'edit']);
Route::put('/payments/{id}', [PaymentController::class, 'update']);
Route::delete('/payments/{id}', [PaymentController::class, 'destroy']);

Route::get('/invoices/{bookingId}', [PaymentController::class, 'viewInvoice']);
Route::get('/invoices/{bookingId}/print', [PaymentController::class, 'printInvoice']);

// --- Stripe card payments ---
Route::post('/payments/checkout/start', [PaymentController::class, 'startCardCheckout'])->name('payments.checkout.start');
Route::get('/payments/checkout/success', [PaymentController::class, 'checkoutSuccess'])->name('payments.checkout.success');

Route::post('/payments/webhook/stripe', [PaymentController::class, 'stripeWebhook'])->name('payments.webhook.stripe');



// Report Route
Route::get('/reports/booking', [BookingReportController::class, 'index'])->name('reports.booking');
Route::get('/reports/booking/data', [BookingReportController::class, 'getData'])->name('reports.booking.data');

// Payment Report
Route::get('/reports/payment', [PaymentReportController::class, 'index'])->name('reports.payment');
Route::get('/reports/payment/data', [PaymentReportController::class, 'getData'])->name('reports.payment.data');
// Profile Routes
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
