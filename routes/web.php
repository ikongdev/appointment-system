<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Middleware\EnsureDemoLoginEnabled;

use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SalonSettingController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\AppointmentController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\AvailabilityController as CustomerAvailabilityController;

use App\Http\Controllers\Stylist\AppointmentController as StylistAppointmentController;
use App\Http\Controllers\Stylist\DashboardController as StylistDashboardController;
use App\Http\Controllers\Stylist\AvailabilityController as StylistAvailabilityController;
use App\Http\Controllers\Stylist\BlockController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/demo-login', DemoLoginController::class)
    ->middleware([EnsureDemoLoginEnabled::class, 'guest', 'throttle:5,1'])
    ->name('demo.login');

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('/services', ServiceController::class)->except(['show']);
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])
    ->name('admin.services.destroy');

    Route::get('/settings', [SalonSettingController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [SalonSettingController::class, 'update'])->name('settings.update');

    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments/{appointment}/approve', [AdminAppointmentController::class, 'approve'])->name('appointments.approve');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/book', [BookingController::class, 'create'])->name('book.create');
    Route::post('/book', [BookingController::class, 'store'])->name('book.store');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    
    Route::get('/available-slots', [CustomerAvailabilityController::class, 'slots'])
    ->name('available-slots');
});

Route::middleware(['auth', 'role:stylist'])->prefix('stylist')->name('stylist.')->group(function () {
    Route::get('/dashboard', [StylistDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [StylistAppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments/{appointment}/complete', [StylistAppointmentController::class, 'complete'])->name('appointments.complete');
    Route::post('/appointments/{appointment}/cancel', [StylistAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('/availability', [StylistAvailabilityController::class, 'edit'])->name('availability.edit');
    Route::post('/availability', [StylistAvailabilityController::class, 'update'])->name('availability.update');
    Route::get('/blocks', [BlockController::class, 'index'])->name('blocks.index');
    Route::post('/blocks', [BlockController::class, 'store'])->name('blocks.store');
    Route::delete('/blocks/{block}', [BlockController::class, 'destroy'])->name('blocks.destroy');
});

require __DIR__.'/auth.php';
