<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
| Rutele aplicației Budget Tracker.
| Spec 3.1: fără autentificare sunt accesibile doar Înregistrare, Autentificare și Help;
| orice altă pagină redirecționează la Autentificare (middleware-ul "auth").
*/

Route::get('/', fn () => redirect()->route('dashboard'));

// Spec 3.10: comutatorul de limbă RO / EN, accesibil cu și fără autentificare.
Route::get('/limba/{locale}', [LanguageController::class, 'switch'])
    ->whereIn('locale', ['ro', 'en'])
    ->name('language');

// Spec 3.9: Help este accesibil cu și fără autentificare.
Route::get('/help', [HelpController::class, 'index'])->name('help');

// Spec 3.2 și 3.3: Înregistrare și Autentificare, doar pentru utilizatori neautentificați.
Route::middleware('guest')->group(function () {
    Route::get('/inregistrare', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inregistrare', [AuthController::class, 'register']);
    Route::get('/autentificare', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/autentificare', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/deconectare', [AuthController::class, 'logout'])->name('logout');

    // Spec 3.4
    Route::get('/panou', [DashboardController::class, 'index'])->name('dashboard');

    // Spec 3.5
    Route::get('/tranzactii', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/tranzactii/adauga', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/tranzactii', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/tranzactii/{id}/editeaza', [TransactionController::class, 'edit'])->whereNumber('id')->name('transactions.edit');
    Route::put('/tranzactii/{id}', [TransactionController::class, 'update'])->whereNumber('id')->name('transactions.update');
    Route::get('/tranzactii/{id}/sterge', [TransactionController::class, 'confirmDelete'])->whereNumber('id')->name('transactions.delete');
    Route::delete('/tranzactii/{id}', [TransactionController::class, 'destroy'])->whereNumber('id')->name('transactions.destroy');

    // Spec 3.6
    Route::get('/categorii', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categorii', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categorii/{id}/redenumeste', [CategoryController::class, 'edit'])->whereNumber('id')->name('categories.edit');
    Route::put('/categorii/{id}', [CategoryController::class, 'update'])->whereNumber('id')->name('categories.update');
    Route::get('/categorii/{id}/sterge', [CategoryController::class, 'confirmDelete'])->whereNumber('id')->name('categories.delete');
    Route::delete('/categorii/{id}', [CategoryController::class, 'destroy'])->whereNumber('id')->name('categories.destroy');

    // Spec 3.7
    Route::get('/bugete', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('/bugete', [BudgetController::class, 'store'])->name('budgets.store');

    // Spec 3.8
    Route::get('/rapoarte', [ReportController::class, 'index'])->name('reports.index');
});
