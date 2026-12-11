<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MonthlySettingController;
use App\Http\Controllers\OtherIncomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Fitur Anggota & Umum
    Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
    Route::get('/bills/{bill}/pay', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/bills/{bill}/pay', [PaymentController::class, 'store'])->name('payments.store');

    // Fitur Khusus Admin / Bendahara
    Route::middleware('role:admin')->group(function () {
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::post('/members', [MemberController::class, 'store'])->name('members.store');
        Route::patch('/members/{user}/toggle', [MemberController::class, 'toggleStatus'])->name('members.toggle');

        Route::get('/settings', [MonthlySettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/generate', [MonthlySettingController::class, 'storeAndGenerate'])->name('settings.generate');

        Route::get('/payments/verify', [PaymentController::class, 'verifyIndex'])->name('payments.verify.index');
        Route::post('/payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');

        Route::get('/other-incomes', [OtherIncomeController::class, 'index'])->name('other-incomes.index');
        Route::post('/other-incomes', [OtherIncomeController::class, 'store'])->name('other-incomes.store');
        Route::delete('/other-incomes/{otherIncome}', [OtherIncomeController::class, 'destroy'])->name('other-incomes.destroy');

        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/reports/monthly/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/monthly/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    });
});
