<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register')
        ->middleware('first-user-registration');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('first-user-registration');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Akses operasional untuk semua staf bengkel (owner, admin, mekanik, kasir)
    Route::resource('items', ItemController::class)->except(['show', 'destroy']);
    Route::resource('customers', CustomerController::class)->except(['show', 'destroy']);
    Route::resource('work-orders', WorkOrderController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/work-orders/{workOrder}/receipt', [WorkOrderController::class, 'receipt'])
        ->name('work-orders.receipt');
    Route::patch('/work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus'])
        ->name('work-orders.status');
    Route::patch('/work-orders/{workOrder}/payment', [WorkOrderController::class, 'updatePayment'])
        ->name('work-orders.payment');

    // Hak akses khusus Owner / Admin
    Route::middleware('role:owner,admin')->group(function () {
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
