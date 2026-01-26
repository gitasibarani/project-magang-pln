<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ScanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NotificationController;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::prefix('admin')->group(function () {

    Route::group(['middleware' => 'auth'], function () {

        // dashboard
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard.index');
        // categories
        Route::resource('/category', App\Http\Controllers\Admin\CategoryController::class, ['except' => 'show', 'as' => 'admin']);
        // permissions
        Route::resource('/permission', App\Http\Controllers\Admin\PermissionController::class, ['except' => ['show', 'create', 'edit', 'update', 'delete'], 'as' => 'admin']);
        // locations
        Route::resource('/location', App\Http\Controllers\Admin\LocationController::class, ['except' => 'show', 'as' => 'admin']);
        // roles
        Route::resource('/role', App\Http\Controllers\Admin\RoleController::class, ['except' => 'show', 'as' => 'admin']);
        // users
        Route::resource('/user', App\Http\Controllers\Admin\UserController::class, ['except' => 'show', 'as' => 'admin']);
        // repairs
        Route::resource('/repair', App\Http\Controllers\Admin\RepairController::class, ['except' => 'show', 'as' => 'admin']);
        // employees
        Route::resource('/employee', App\Http\Controllers\Admin\EmployeeController::class, ['except' => 'show', 'as' => 'admin']);
        // products
        // product import (place before resource to avoid conflict with /product/{product})
        Route::get('/product/import', [App\Http\Controllers\Admin\ProductController::class, 'showImportForm'])->name('admin.product.import');
        Route::post('/product/import', [App\Http\Controllers\Admin\ProductController::class, 'importProcess'])->name('admin.product.import.process');
        Route::get('/product/import/template', [App\Http\Controllers\Admin\ProductController::class, 'downloadTemplate'])->name('admin.product.import.template');

        Route::resource('/product', App\Http\Controllers\Admin\ProductController::class, ['except' => 'show', 'as' => 'admin']);
        // print Qr
        Route::get('/product/{product}/print', [App\Http\Controllers\Admin\ProductController::class, 'print'])->name('admin.product.print');
        // tampilkan hasil scan QR
        Route::get('/product/{id}/qrshow', [App\Http\Controllers\Admin\ProductController::class, 'qrshow'])->name('admin.product.qrshow');
        // Hasil scan QR
        Route::get('/scan', [ScanController::class, 'show'])->name('scan.show');
        // Detail
        Route::get('/product/{id}', [ProductController::class, 'show'])->name('admin.product.show');


        // reports
        Route::get('/report', [App\Http\Controllers\Admin\ReportController::class, 'index'])
            ->name('admin.report.index');

        Route::get('/report/print', [App\Http\Controllers\Admin\ReportController::class, 'print'])
            ->name('admin.report.print');

        // perpanjangan aset
        Route::resource('/perpanjangan', App\Http\Controllers\Admin\PerpanjanganController::class, [
            'except' => 'show',
            'as' => 'admin', ]);

        // notifikasi
        Route::get('/admin/notifications/fetch', [NotificationController::class, 'fetch'])
            ->name('admin.notifications.fetch');

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('admin.notifications.index');

        Route::post('/notifications', [NotificationController::class, 'store'])
            ->name('admin.notifications.store');

        // Mark all unread notifications as read (AJAX)
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('admin.notifications.read_all');

        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('admin.notifications.read');


    });
});
