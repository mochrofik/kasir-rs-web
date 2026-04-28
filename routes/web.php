<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardControler;
use App\Http\Controllers\HistoryBillingController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\VoucherController;
use App\Http\Controllers\LogActivityController;

Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'login'] )->name('login');
    Route::post('/proses-login', [AuthController::class, 'postLogin'] )->name('proses-login');
});


Route::middleware('auth')->group(function (){
    Route::post('/logout', [AuthController::class, 'logout'] )->name('logout');
    Route::get('/dashboard',[DashboardControler::class, 'index'])->name('dashboard');
    Route::get('/logs', [LogActivityController::class, 'index'])->name('logs.index');
    Route::get('/logs/{id}', [LogActivityController::class, 'show'])->name('logs.show');
   
    Route::middleware(['auth', 'role:marketing'])->group(function (){
        Route::get('/vouchers',[VoucherController::class, 'index'])->name('vouchers.index');
        Route::get('/vouchers/create',[VoucherController::class, 'create'])->name('vouchers.create');
        Route::post('/vouchers',[VoucherController::class, 'store'])->name('vouchers.store');
        Route::get('/vouchers/{id}/edit',[VoucherController::class, 'edit'])->name('vouchers.edit');
        Route::put('/vouchers/{id}',[VoucherController::class, 'update'])->name('vouchers.update');
        Route::delete('/vouchers/{id}',[VoucherController::class, 'destroy'])->name('vouchers.destroy');
    });

    Route::middleware('role:kasir')->group(function (){
        Route::get('/billings', [BillingController::class, 'index'])->name('billings.index');
        Route::post('/billings', [BillingController::class, 'store'])->name('billings.store');
        Route::get('/billings/prices/{procedure_id}', [BillingController::class, 'getPrices'])->name('billings.prices');

        Route::get('/history-billings', [HistoryBillingController::class, 'index'])->name('history-billings.index');
        Route::get('/history-billings/{id}', [HistoryBillingController::class, 'show'])->name('history-billings.show');
        Route::get('/history-billings/{id}/edit', [HistoryBillingController::class, 'edit'])->name('history-billings.edit');
        Route::put('/history-billings/{id}', [HistoryBillingController::class, 'update'])->name('history-billings.update');
        Route::patch('/history-billings/{id}/mark-as-paid', [HistoryBillingController::class, 'markAsPaid'])->name('history-billings.mark-as-paid');
        Route::patch('/history-billings/{id}/cancel', [HistoryBillingController::class, 'cancel'])->name('history-billings.cancel');
        Route::get('/history-billings/{id}/print', [HistoryBillingController::class, 'print'])->name('history-billings.print');
        Route::get('/history-billings-export', [HistoryBillingController::class, 'exportExcel'])->name('history-billings.export');
    });

});
