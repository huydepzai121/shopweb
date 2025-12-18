<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FileUploadController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes - require authentication and admin access
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // File upload routes
    Route::post('/files/upload/avatar/{model}/{id}', [FileUploadController::class, 'uploadAvatar'])
        ->name('files.upload.avatar');
    Route::post('/files/upload/product/{id}', [FileUploadController::class, 'uploadProductImage'])
        ->name('files.upload.product');
    Route::delete('/files/{id}', [FileUploadController::class, 'destroy'])
        ->name('files.destroy');

    // Users management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)
        ->middleware(['permission:users.view']);

    // Shippers management
    Route::resource('shippers', \App\Http\Controllers\Admin\ShipperController::class)
        ->middleware(['permission:shippers.view']);

    // Customers management
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class)
        ->middleware(['permission:customers.view']);

    // Products management
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)
        ->middleware(['permission:products.view']);

    // Orders management
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)
        ->middleware(['permission:orders.view']);

    // Reports
    Route::middleware(['permission:reports.view'])->group(function () {
        Route::get('/reports', function () {
            return view('admin.reports.index');
        })->name('reports.index');
    });

    // Settings
    Route::middleware(['permission:settings.view'])->group(function () {
        Route::get('/settings', function () {
            return view('admin.settings.index');
        })->name('settings.index');
    });

    // Audit logs
    Route::middleware(['permission:audit_logs.view'])->group(function () {
        Route::get('/audit-logs', function () {
            return view('admin.audit-logs.index');
        })->name('audit-logs.index');
    });
});

// Super admin only routes
Route::middleware(['auth', 'super.admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/tenants', function () {
        return view('super-admin.tenants.index');
    })->name('tenants.index');
});

require __DIR__.'/auth.php';
