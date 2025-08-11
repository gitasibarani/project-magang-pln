<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::prefix('admin')->group(function () {

    Route::group(['middleware' => 'auth'], function () {

        //dashboard
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard.index');
        //categories
        Route::resource('/category', App\Http\Controllers\Admin\CategoryController::class, ['except' => 'show', 'as' => 'admin']);
        //permissions
        Route::resource('/permission', App\Http\Controllers\Admin\PermissionController::class, ['except' => ['show', 'create', 'edit', 'update', 'delete'], 'as' => 'admin']);
        //locations
        Route::resource('/location', App\Http\Controllers\Admin\LocationController::class, ['except' => 'show', 'as' => 'admin']);
        //roles
        Route::resource('/role', App\Http\Controllers\Admin\RoleController::class, ['except' => 'show', 'as' => 'admin']);
        //users
        Route::resource('/user', App\Http\Controllers\Admin\UserController::class, ['except' => 'show', 'as' => 'admin']);
        //repairs
        Route::resource('/repair', App\Http\Controllers\Admin\RepairController::class, ['except' => 'show', 'as' => 'admin']);
        //employees
        Route::resource('/employee', App\Http\Controllers\Admin\EmployeeController::class, ['except' => 'show', 'as' => 'admin']);
        //products
        Route::resource('/product', App\Http\Controllers\Admin\ProductController::class, ['except' => 'show', 'as' => 'admin']);
        //print Qr
        Route::get('/product/{product}/print', [App\Http\Controllers\Admin\ProductController::class, 'print'])->name('admin.product.print');
        //Hasil scan QR
       Route::get('/admin/scan-view', [ScanController::class, 'show'])->name('admin.scan.view');



    });
});
