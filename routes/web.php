<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/track', [\App\Http\Controllers\TrackingController::class, 'index'])->name('track.index');

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/authenticate', [LoginController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [LoginController::class, 'logout'])->name('login.logout');
    Route::post('/switch-user', [LoginController::class, 'switchUser'])->name('login.switch_user');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/show', [DashboardController::class, 'show'])->name('dashboard.show');
    Route::get('/dashboard/edit', [DashboardController::class, 'edit'])->name('dashboard.edit');
    Route::put('/dashboard/update', [DashboardController::class, 'update'])->name('dashboard.update');

    Route::resource('/user', UserController::class)->middleware('role:Superadmin');
    
    Route::get('/shipment/{shipment}/label', [\App\Http\Controllers\ShipmentController::class, 'printLabel'])->name('shipment.label')->middleware('role:Superadmin,Admin');
    Route::post('/shipment/{shipment}/tracking', [\App\Http\Controllers\ShipmentController::class, 'storeTracking'])->name('shipment.tracking.store')->middleware('role:Superadmin,Admin');
    Route::resource('/shipment', \App\Http\Controllers\ShipmentController::class)->middleware('role:Superadmin,Admin');
    
    // COD Reconciliation
    Route::get('/cod', [\App\Http\Controllers\CodController::class, 'index'])->name('cod.index')->middleware('role:Superadmin,Admin');
    Route::post('/cod/reconcile', [\App\Http\Controllers\CodController::class, 'reconcile'])->name('cod.reconcile')->middleware('role:Superadmin,Admin');
    
    Route::get('/wallet', [App\Http\Controllers\WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/topup', [App\Http\Controllers\WalletController::class, 'topup'])->name('wallet.topup');

    // Courier routes
    Route::get('/route', [\App\Http\Controllers\RouteController::class, 'index'])->name('route.index')->middleware('role:Kurir,Admin,Superadmin');
    Route::get('/scanner', [\App\Http\Controllers\ScannerController::class, 'index'])->name('scanner.index')->middleware('role:Superadmin,Admin');
    Route::post('/scanner/process', [\App\Http\Controllers\ScannerController::class, 'process'])->name('scanner.process')->middleware('role:Superadmin,Admin');

    Route::resource('/payment', \App\Http\Controllers\PaymentController::class)->middleware('role:Superadmin,Admin');
    Route::resource('/complaint', \App\Http\Controllers\ComplaintController::class);
    Route::resource('/branch', \App\Http\Controllers\BranchController::class)->middleware('role:Superadmin,Admin');
    Route::resource('/service', \App\Http\Controllers\ServiceController::class)->middleware('role:Superadmin,Admin');
    Route::resource('/vehicle', \App\Http\Controllers\VehicleController::class)->middleware('role:Superadmin,Admin');
    Route::resource('/promo', \App\Http\Controllers\PromoController::class)->middleware('role:Superadmin,Admin');
    Route::resource('/address-book', \App\Http\Controllers\AddressBookController::class)->middleware('role:Pelanggan');

    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::put('/setting/{setting}/update', [SettingController::class, 'update'])->name('setting.update');
});
