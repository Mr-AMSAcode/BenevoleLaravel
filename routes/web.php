<?php

use App\Http\Controllers\AffectationController;
use App\Http\Controllers\BenevoleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisponibiliteController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/missions', [MissionController::class, 'index'])->name('missions.index');
    Route::get('/disponibilites', [DisponibiliteController::class, 'index'])->name('disponibilites.index');
    Route::post('/disponibilites', [DisponibiliteController::class, 'store'])->name('disponibilites.store');
    Route::delete('/disponibilites/{disponibilite}', [DisponibiliteController::class, 'destroy'])->name('disponibilites.destroy');

    Route::middleware('role:admin,coordinateur')->group(function () {
        Route::resource('benevoles', BenevoleController::class)->except(['show', 'destroy']);
        Route::get('/missions/create', [MissionController::class, 'create'])->name('missions.create');
        Route::post('/missions', [MissionController::class, 'store'])->name('missions.store');
        Route::get('/missions/{mission}/edit', [MissionController::class, 'edit'])->name('missions.edit');
        Route::put('/missions/{mission}', [MissionController::class, 'update'])->name('missions.update');
        Route::post('/missions/{mission}/affectations', [AffectationController::class, 'store'])->name('missions.affectations.store');
        Route::delete('/missions/{mission}/affectations/{affectation}', [AffectationController::class, 'destroy'])->name('missions.affectations.destroy');
    });

    Route::get('/missions/{mission}', [MissionController::class, 'show'])->name('missions.show');
});

require __DIR__.'/auth.php';
