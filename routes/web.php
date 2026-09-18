<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StatistiqueController;
use Illuminate\Support\Facades\Route;

// Authentification requise pour toutes les routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Page d'accueil - Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Transactions
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/{transaction}', [TransactionController::class, 'show'])->name('show');
        Route::get('/export/csv', [TransactionController::class, 'export'])->name('export');
    });

    // Alertes
    Route::resource('alertes', AlerteController::class)->only(['index', 'show', 'update']);
    Route::post('/alertes/mark-all-read', [AlerteController::class, 'markAllAsRead'])->name('alertes.markAllAsRead');

    // Rapports
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportController::class, 'index'])->name('index');
        Route::get('/create', [RapportController::class, 'create'])->name('create');
        Route::post('/', [RapportController::class, 'store'])->name('store');
        Route::get('/{rapport}', [RapportController::class, 'show'])->name('show');
        Route::get('/{rapport}/download', [RapportController::class, 'download'])->name('download');
    });

    // Imports
    Route::prefix('imports')->name('imports.')->group(function () {
        Route::get('/', [ImportController::class, 'index'])->name('index');
        Route::get('/create', [ImportController::class, 'create'])->name('create');
        Route::post('/', [ImportController::class, 'store'])->name('store');
        Route::get('/{import}', [ImportController::class, 'show'])->name('show');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Utilisateurs (réservé aux admins)
    Route::resource('users', UserController::class)->middleware('role:admin');

    // Statistiques
    Route::prefix('statistiques')->name('statistiques.')->group(function () {
        Route::get('/', [StatistiqueController::class, 'index'])->name('index');
        Route::get('/data', [StatistiqueController::class, 'data'])->name('data');
    });
});

require __DIR__ . '/auth.php';
