<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountHeadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SalaryPaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;





Route::get('/', function () {
    return redirect('/login');
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::resource('account-heads', AccountHeadController::class);
Route::resource('accounts', AccountController::class);
Route::resource('coa', ChartOfAccountController::class);
Route::post('/salary-payments', [SalaryPaymentController::class, 'store']);
Route::resource('expenses', ExpenseController::class); 
Route::resource('invoices', InvoiceController::class); 
Route::resource('products', ProductController::class); 