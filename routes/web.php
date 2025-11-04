<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\LoanController;
use App\Http\Controllers\InstallmentController;

Route::get('/', fn() => redirect()->route('loans.index'));

Route::resource('loans', LoanController::class);
Route::post('loans/{loan}/installments', [InstallmentController::class, 'store'])->name('installments.store');


Route::resource('loans', LoanController::class);
Route::get('loans/{loan}/installments/create', [InstallmentController::class, 'create'])->name('installments.create');
Route::post('loans/{loan}/installments', [InstallmentController::class, 'store'])->name('installments.store');


Route::get('loans/{loan}/installments/create', [InstallmentController::class, 'create'])->name('installments.create');
Route::post('loans/{loan}/installments', [InstallmentController::class, 'store'])->name('installments.store');
Route::get('installments/{installment}/edit', [InstallmentController::class, 'edit'])->name('installments.edit');
Route::put('installments/{installment}', [InstallmentController::class, 'update'])->name('installments.update');
Route::delete('installments/{installment}', [InstallmentController::class, 'destroy'])->name('installments.destroy');
