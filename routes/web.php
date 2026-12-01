<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('purchase-invoices', InvoiceController::class)->names('purchase-invoices')
    ->parameters(['purchase-invoices' => 'invoice']);
Route::resource('sales-invoices', InvoiceController::class)->names('sales-invoices')
    ->parameters(['sales-invoices' => 'invoice']);

Route::resource('budgets', BudgetController::class);
Route::resource('expenses', ExpenseController::class);
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/api-rates', [DashboardController::class, 'rates'])->name('api.rates');
