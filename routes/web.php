<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Models\Account;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\InvestmentController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $accounts = Account::all();
    return view('dashboard', compact('accounts'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/create', [AccountController::class, 'create'])->name('accounts.create'); // Mostrar form
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store'); // Guardar datos de nueva cuenta
    Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy'); //Borrar cuenta
    Route::get('/accounts/{account}/edit', [AccountController::class, 'edit'])->name('accounts.edit'); // Muestra el form para modificar la cuenta
    Route::put('/accounts/{account}', [AccountController::class, 'update'])->name('accounts.update'); //Modificar cuenta
    // Rutas de Transacciones
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    // Rutas de Inversiones
    Route::get('/investments', [InvestmentController::class, 'index'])->name('investments.index');
    Route::post('/investments', [InvestmentController::class, 'store'])->name('investments.store');
    Route::patch('/investments/{investment}/value', [InvestmentController::class, 'updateValue'])->name('investments.update-value');
    Route::delete('/investments/{investment}', [InvestmentController::class, 'destroy'])->name('investments.destroy');
});

require __DIR__.'/auth.php';
