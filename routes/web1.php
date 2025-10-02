<?php

use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\DashboardController;

Route::get('/', fn()=>view('home'));

Route::resource('etudiants', EtudiantController::class);
Route::resource('enseignants', EnseignantController::class);
Route::resource('stages', StageController::class);
Route::resource('affectations', AffectationController::class)->only(['index','create','store']);
Route::get('dashboard', [DashboardController::class,'index'])->name('dashboard.index');

Route::get('/api/charts', [DashboardController::class,'chartsData']);

});
