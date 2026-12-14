<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminLocationController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintExportController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/complaints/export/pdf', [ComplaintExportController::class, 'pdf'])->name('complaints.export.pdf');
    Route::get('/complaints/export/excel', [ComplaintExportController::class, 'excel'])->name('complaints.export.excel');
    Route::get('/complaints/export/print', [ComplaintExportController::class, 'printView'])->name('complaints.export.print');

    Route::resource('complaints', ComplaintController::class);
    Route::post('/complaints/{complaint}/comments', [ComplaintController::class, 'storeComment'])->name('complaints.comments.store');
    Route::post('/complaints/{complaint}/feedback', [ComplaintController::class, 'storeFeedback'])->name('complaints.feedback.store');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', function () {
            return redirect()->route('admin.users.index');
        })->name('admin');

        Route::get('/admin/users/export/excel', [AdminUserController::class, 'exportExcel'])->name('admin.users.export.excel');
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::patch('/admin/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.update-role');

        Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
        Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
        Route::put('/admin/categories/{category}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/admin/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

        Route::get('/admin/locations', [AdminLocationController::class, 'index'])->name('admin.locations.index');
        Route::post('/admin/locations', [AdminLocationController::class, 'store'])->name('admin.locations.store');
        Route::put('/admin/locations/{location}', [AdminLocationController::class, 'update'])->name('admin.locations.update');
        Route::delete('/admin/locations/{location}', [AdminLocationController::class, 'destroy'])->name('admin.locations.destroy');
    });
});
