<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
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
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Users management
    Route::middleware(['permission:users.view'])->group(function () {
        Route::get('/users', function () {
            return view('admin.users.index');
        })->name('users.index');
    });

    // Shippers management
    Route::middleware(['permission:shippers.view'])->group(function () {
        Route::get('/shippers', function () {
            return view('admin.shippers.index');
        })->name('shippers.index');
    });

    // Customers management
    Route::middleware(['permission:customers.view'])->group(function () {
        Route::get('/customers', function () {
            return view('admin.customers.index');
        })->name('customers.index');
    });

    // Products management
    Route::middleware(['permission:products.view'])->group(function () {
        Route::get('/products', function () {
            return view('admin.products.index');
        })->name('products.index');
    });

    // Orders management
    Route::middleware(['permission:orders.view'])->group(function () {
        Route::get('/orders', function () {
            return view('admin.orders.index');
        })->name('orders.index');
    });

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
