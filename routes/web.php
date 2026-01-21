<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ParcelleController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\FertilisantController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\AuthController;

// ============================================
// ROUTES PUBLIQUES
// ============================================

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ============================================
// ROUTES PROTÉGÉES (auth)
// ============================================
Route::middleware(['auth'])->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ============================================
    // ROUTES ADMIN
    // ============================================
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('utilisateurs', UtilisateurController::class);
        Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique.index');
    });

    // ============================================
    // ROUTES PRODUCTIONS
    // ============================================
    Route::get('/productions', [ProductionController::class, 'index'])->name('productions.index');
    Route::get('/productions/performance', [ProductionController::class, 'performance'])->name('productions.performance');
    Route::get('/productions/comparatif', [ProductionController::class, 'comparatif'])->name('productions.comparatif');

    Route::middleware(['role:Vulgarisateur'])->group(function () {
        Route::get('/productions/create', [ProductionController::class, 'create'])->name('productions.create');
        Route::post('/productions', [ProductionController::class, 'store'])->name('productions.store');
        Route::get('/productions/{production}/edit', [ProductionController::class, 'edit'])->name('productions.edit');
        Route::put('/productions/{production}', [ProductionController::class, 'update'])->name('productions.update');
        Route::delete('/productions/{production}', [ProductionController::class, 'destroy'])->name('productions.destroy');
    });

    // ============================================
    // ROUTES PARCELLES
    // ============================================
    Route::get('/parcelles', [ParcelleController::class, 'index'])->name('parcelles.index');

    Route::middleware(['role:Vulgarisateur'])->group(function () {
        Route::get('parcelles/create', [ParcelleController::class, 'create'])->name('parcelles.create');
        Route::post('parcelles', [ParcelleController::class, 'store'])->name('parcelles.store');
        Route::get('parcelles/{parcelle}/edit', [ParcelleController::class, 'edit'])->name('parcelles.edit');
        Route::put('parcelles/{parcelle}', [ParcelleController::class, 'update'])->name('parcelles.update');
        Route::delete('parcelles/{parcelle}', [ParcelleController::class, 'destroy'])->name('parcelles.destroy');
    });

    // ============================================
    // AUTRES RESSOURCES
    // ============================================
    Route::resource('categories', CategorieController::class)->parameters([
        'categories' => 'categorie'
    ]);
    Route::resource('periodes', PeriodeController::class);
    Route::resource('fertilisants', FertilisantController::class);

    // ============================================
    // RAPPORTS
    // ============================================
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportController::class, 'index'])->name('index');
        Route::get('/production', [RapportController::class, 'production'])->name('production');
        Route::get('/performance', [RapportController::class, 'performance'])->name('performance');
        Route::get('/inventaire', [RapportController::class, 'inventaire'])->name('inventaire');
        Route::get('/comparatif', [RapportController::class, 'comparatif'])->name('comparatif');
    });

    // ============================================
    // STATISTIQUES
    // ============================================
    Route::prefix('statistiques')->name('statistiques.')->group(function () {
        Route::get('/productions', [DashboardController::class, 'statistiquesProductions'])->name('productions');
        Route::get('/parcelles', [DashboardController::class, 'statistiquesParcelles'])->name('parcelles');
        Route::get('/vulgarisateurs', [DashboardController::class, 'statistiquesVulgarisateurs'])->name('vulgarisateurs');
        Route::get('/export', [DashboardController::class, 'export'])->name('export');
    });

    // ============================================
    // RECHERCHE GLOBALE
    // ============================================
    Route::get('/recherche', [RapportController::class, 'recherche'])->name('recherche');

    // ============================================
    // PROFIL
    // ============================================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// **Plus besoin de require auth.php**
