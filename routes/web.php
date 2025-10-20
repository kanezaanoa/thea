<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ParcelleController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\FertilisantController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\RapportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategorieController::class);
    Route::resource('parcelles', ParcelleController::class);
    Route::resource('periodes', PeriodeController::class);
    Route::resource('productions', ProductionController::class);
    Route::resource('fertilisants',FertilisantController::class);
    Route::resource('utilisateurs',UtilisateurController::class);
    Route::resource('rapports',RapportController::class);
});

require __DIR__.'/auth.php';
