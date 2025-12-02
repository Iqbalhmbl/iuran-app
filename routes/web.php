<?php

use App\Http\Controllers\DueController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\LingkunganController;
use App\Http\Controllers\PaymentsController;

Route::get('/', function () {
    return view('welcome');
});

// Disable registration - only admin can create users
Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');
Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');
Route::get('/wilayah/create', [WilayahController::class, 'create'])->name('wilayah.create');
Route::post('/wilayah', [WilayahController::class, 'store'])->name('wilayah.store');
Route::get('/wilayah/{id}', [WilayahController::class, 'show'])->name('wilayah.show');
Route::get('/wilayah/{id}/edit', [WilayahController::class, 'edit'])->name('wilayah.edit');
Route::put('/wilayah/{id}', [WilayahController::class, 'update'])->name('wilayah.update');
Route::delete('/wilayah/{id}', [WilayahController::class, 'destroy'])->name('wilayah.destroy');

Route::get('/lingkungan', [LingkunganController::class, 'index'])->name('lingkungan.index');
Route::get('/lingkungan/create', [LingkunganController::class, 'create'])->name('lingkungan.create');
Route::post('/lingkungan', [LingkunganController::class, 'store'])->name('lingkungan.store');
Route::get('/lingkungan/{id}', [LingkunganController::class, 'show'])->name('lingkungan.show');
Route::get('/lingkungan/{id}/edit', [LingkunganController::class, 'edit'])->name('lingkungan.edit');
Route::put('/lingkungan/{id}', [LingkunganController::class, 'update'])->name('lingkungan.update');
Route::delete('/lingkungan/{id}', [LingkunganController::class, 'destroy'])->name('lingkungan.destroy');

Route::get('riwayat-pembayaran', [PaymentsController::class, 'index'])->name('riwayat-pembayaran.index');

Route::get('iuran', [DueController::class, 'iuran'])->name('iuran.index');
Route::post('iuran', [DueController::class, 'store'])->name('iuran.store');
Route::get('iuran/create', [DueController::class, 'create'])->name('iuran.create');
Route::get('iuran/{id}/edit', [DueController::class, 'edit'])->name('iuran.edit');
Route::put('iuran/{id}', [DueController::class, 'update'])->name('iuran.update');
Route::delete('iuran/{id}', [DueController::class, 'destroy'])->name('iuran.destroy');

// Frontend Umat Routes
use App\Http\Controllers\Frontend\UmatController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Bendahara\BendaharaController;

Route::prefix('umat')->name('umat.')->middleware(['auth', 'role:umat'])->group(function () {
    Route::get('/dashboard', [UmatController::class, 'dashboard'])->name('dashboard');
    
    // Notifications
    Route::get('/notifications', [UmatController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [UmatController::class, 'markNotificationRead'])->name('notifications.mark-read');
    Route::post('/notifications/read-all', [UmatController::class, 'markAllNotificationsRead'])->name('notifications.mark-all-read');
    
    // Payment
    Route::get('/payment/create', [UmatController::class, 'createPayment'])->name('payment.create');
    Route::post('/payment/store', [UmatController::class, 'storePayment'])->name('payment.store');
    Route::get('/payment/history', [UmatController::class, 'paymentHistory'])->name('payment.history');
    Route::get('/payment/{id}/receipt', [UmatController::class, 'downloadReceipt'])->name('payment.receipt');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Manage Umat
    Route::get('/umat', [AdminController::class, 'umatIndex'])->name('umat.index');
    Route::get('/umat/create', [AdminController::class, 'umatCreate'])->name('umat.create');
    Route::post('/umat', [AdminController::class, 'umatStore'])->name('umat.store');
    Route::get('/umat/{id}/edit', [AdminController::class, 'umatEdit'])->name('umat.edit');
    Route::put('/umat/{id}', [AdminController::class, 'umatUpdate'])->name('umat.update');
    Route::delete('/umat/{id}', [AdminController::class, 'umatDestroy'])->name('umat.destroy');
    
    // Manage Bendahara
    Route::get('/bendahara', [AdminController::class, 'bendaharaIndex'])->name('bendahara.index');
    Route::get('/bendahara/create', [AdminController::class, 'bendaharaCreate'])->name('bendahara.create');
    Route::post('/bendahara', [AdminController::class, 'bendaharaStore'])->name('bendahara.store');
    Route::get('/bendahara/{id}/edit', [AdminController::class, 'bendaharaEdit'])->name('bendahara.edit');
    Route::put('/bendahara/{id}', [AdminController::class, 'bendaharaUpdate'])->name('bendahara.update');
    Route::delete('/bendahara/{id}', [AdminController::class, 'bendaharaDestroy'])->name('bendahara.destroy');
});

// Bendahara Routes
Route::prefix('bendahara')->name('bendahara.')->middleware(['auth', 'role:bendahara'])->group(function () {
    Route::get('/dashboard', [BendaharaController::class, 'dashboard'])->name('dashboard');
    
    // Payment Verification
    Route::get('/verification', [BendaharaController::class, 'verificationList'])->name('verification.list');
    Route::get('/verification/{id}', [BendaharaController::class, 'verificationDetail'])->name('verification.detail');
    Route::post('/verification/{id}/approve', [BendaharaController::class, 'approve'])->name('verification.approve');
    Route::post('/verification/{id}/reject', [BendaharaController::class, 'reject'])->name('verification.reject');
    
    // Export
    Route::get('/export/excel', [BendaharaController::class, 'exportExcel'])->name('export.excel');
});