<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AppearanceController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\VehicleAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/armada', [VehicleController::class, 'index'])
    ->name('fleet');

Route::get('/armada/{slug}', [VehicleController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('vehicle.detail');

Route::get('/tentang-kami', [AboutController::class, 'index'])
    ->name('about');

Route::get('/kontak', [ContactController::class, 'index'])
    ->name('contact');

// CMS Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/appearance', [AppearanceController::class, 'edit'])->name('appearance.edit');
        Route::put('/appearance', [AppearanceController::class, 'update'])->name('appearance.update');

        Route::get('/pages/{section}', [PageContentController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{section}', [PageContentController::class, 'update'])->name('pages.update');

        Route::resource('vehicles', VehicleAdminController::class)->except(['show']);
    });
});
