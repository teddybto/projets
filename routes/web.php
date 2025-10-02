<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\AuthController;

// Page d’accueil → redirection vers login
Route::get('/', function () {
    return redirect()->route('login');
});

// --- Authentification ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Routes protégées ---
Route::middleware(['auth'])->group(function () {

    // Dashboard unique pour tous les rôles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // === Routes accessibles uniquement à l'admin ===
    Route::middleware(['role:admin'])->group(function () {

        // CRUD Étudiants
        Route::resource('etudiants', EtudiantController::class);

        // CRUD Enseignants
        Route::resource('enseignants', EnseignantController::class);

        // CRUD Stages
        Route::resource('stages', StageController::class);

        // CRUD Affectations
        Route::resource('affectations', AffectationController::class);
    });

    // API JSON pour Chart.js
    Route::get('/api/charts', [DashboardController::class, 'chartsData'])->name('charts.data');
});
