<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\ServiceImageController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::get('/create', [BookingController::class, 'create'])->name('create');
        Route::post('/', [BookingController::class, 'store'])->name('store');
        Route::get('/{booking}', [BookingController::class, 'show'])->name('show');
        Route::patch('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');
    });
});

Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::patch('/services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::patch('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');

	Route::get('/content', [ContentController::class, 'index'])
    	->name('content.index');

	Route::put('/content', [ContentController::class, 'update'])
   	 ->name('content.update');

Route::get('/announcements', [AnnouncementController::class, 'index'])
    ->name('announcements.index');

Route::post('/announcements', [AnnouncementController::class, 'store'])
    ->name('announcements.store');

Route::patch('/announcements/{announcement}/toggle', [AnnouncementController::class, 'toggle'])
    ->name('announcements.toggle');

Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
    ->name('announcements.destroy');

Route::get('/services/{service}/image', [ServiceImageController::class, 'show'])
    ->name('services.image');

Route::post('/services/{service}/image', [ServiceController::class, 'uploadImage'])
    ->name('services.image.upload');
    });

require __DIR__.'/auth.php';
