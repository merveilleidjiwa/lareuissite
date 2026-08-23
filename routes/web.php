<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProduitController;

// Pages Client
Route::get('/', [ClientController::class, 'index'])->name('index');
Route::get('/apropos', [ClientController::class, 'apropos'])->name('apropos');
Route::get('/contact', [ClientController::class, 'contact'])->name('contact');

// Authentification
Route::get('/connexion', [AuthController::class, 'loginForm'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);
Route::get('/inscription', [AuthController::class, 'registerForm'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);

// Routes spécifiques pour Livreur
Route::get('/postuler_livreur', function () {
    return view('client.auth.postuler_livreur');
})->name('postuler_livreur');

Route::get('/inscription_livreur', [AuthController::class, 'registerLivreurForm'])->name('livreur.signup');
Route::post('/inscription_livreur', [AuthController::class, 'registerLivreur'])->name('livreur.signup.submit');

Route::get('/connexion_livreur', [AuthController::class, 'loginLivreurForm'])->name('livreur.login');
Route::post('/connexion_livreur', [AuthController::class, 'loginLivreur'])->name('livreur.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Produits et Promos
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
Route::get('/promos', [ProduitController::class, 'promos'])->name('promos.index');
Route::get('/get_produits', function () {
    return response()->json(\Illuminate\Support\Facades\DB::table('produits')->where('statut', 'actif')->get());
});
Route::get('/get_categories', function () {
    return response()->json(\App\Models\Category::all());
});

// Profils (Dashboard utilisateur)
Route::group([], function () {
    Route::get('/profil', [DashboardController::class, 'profil'])->name('profil');
    Route::get('/livreur', [DashboardController::class, 'livreur'])->name('livreur');
    Route::get('/vendeur', [DashboardController::class, 'vendeur'])->name('vendeur');
    Route::get('/vip', [DashboardController::class, 'vip'])->name('vip');
});

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::match(['get', 'post'], '/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::match(['get', 'post'], '/produits', [AdminController::class, 'produits'])->name('produits.index');
    Route::post('/produits/statut/{id}', [AdminController::class, 'toggleStatutProduit'])->name('produits.statut');
    Route::post('/produits/stock/{id}', [AdminController::class, 'toggleStockProduit'])->name('produits.stock');
    
    Route::post('/slides/ajouter', [AdminController::class, 'ajouterSlide'])->name('slides.ajouter');
    Route::post('/slides/statut/{id}', [AdminController::class, 'toggleStatutSlide'])->name('slides.statut');
    Route::post('/slides/supprimer/{id}', [AdminController::class, 'supprimerSlide'])->name('slides.supprimer');
    
    Route::get('/promos', [AdminController::class, 'promos'])->name('promos.index');
    Route::post('/promos/ajouter', [AdminController::class, 'ajouterPromo'])->name('promos.ajouter');
    Route::post('/promos/retirer/{id}', [AdminController::class, 'retirerPromo'])->name('promos.retirer');
    Route::get('/stats', [AdminController::class, 'stats'])->name('stats');
    Route::get('/ajouter-admin', [AdminController::class, 'addAdmin'])->name('ajouter_admin');
    
    // Nouvelles routes
    Route::get('/slides', [AdminController::class, 'slides'])->name('slides.index');
    Route::get('/livreurs', [AdminController::class, 'livreurs'])->name('livreurs.index');
    Route::post('/livreurs/ajouter', [AdminController::class, 'ajouterLivreur'])->name('livreurs.ajouter');
    Route::post('/livreurs/statut/{id}', [AdminController::class, 'statutLivreur'])->name('livreurs.statut');
    Route::post('/livreurs/supprimer/{id}', [AdminController::class, 'supprimerLivreur'])->name('livreurs.supprimer');
});
