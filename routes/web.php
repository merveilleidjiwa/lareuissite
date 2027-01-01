<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategorieController;
use App\Http\Controllers\Admin\AdminCommandeController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLivraisonController;
use App\Http\Controllers\Admin\AdminSuiviController;
use App\Http\Controllers\Admin\AdminLivreurController;
use App\Http\Controllers\Admin\AdminProduitController;
use App\Http\Controllers\Admin\AdminProfilController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\LivreurController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::get('/', [ClientController::class, 'index'])->name('index');
Route::get('/apropos', [ClientController::class, 'apropos'])->name('apropos');
Route::get('/contact', [ClientController::class, 'contact'])->name('contact');

// Authentification client
Route::get('/connexion', [ClientController::class, 'loginForm'])->name('login');
Route::post('/connexion', [ClientController::class, 'login'])->middleware('throttle:connexion');
Route::get('/inscription', [ClientController::class, 'registerForm'])->name('register');
Route::post('/inscription', [ClientController::class, 'register']);
Route::post('/logout', [ClientController::class, 'logout'])->name('logout');

// Mot de passe oublié (type = client | livreur | admin)
Route::get('/mot-de-passe-oublie/{type}', [PasswordResetController::class, 'requestForm'])->whereIn('type', ['client', 'livreur', 'admin'])->name('password.request');
Route::post('/mot-de-passe-oublie/{type}', [PasswordResetController::class, 'sendLink'])->whereIn('type', ['client', 'livreur', 'admin'])->middleware('throttle:reinitialisation')->name('password.email');
Route::get('/reinitialiser/{type}/{token}', [PasswordResetController::class, 'resetForm'])->whereIn('type', ['client', 'livreur', 'admin'])->name('password.reset');
Route::post('/reinitialiser/{type}', [PasswordResetController::class, 'reset'])->whereIn('type', ['client', 'livreur', 'admin'])->name('password.update');

// Authentification livreur
Route::get('/postuler_livreur', fn () => view('client.auth.postuler_livreur'))->name('postuler_livreur');
Route::get('/inscription_livreur', [LivreurController::class, 'registerForm'])->name('livreur.signup');
Route::post('/inscription_livreur', [LivreurController::class, 'register'])->name('livreur.signup.submit');
Route::get('/connexion_livreur', [LivreurController::class, 'loginForm'])->name('livreur.login');
Route::post('/connexion_livreur', [LivreurController::class, 'login'])->middleware('throttle:connexion')->name('livreur.login.submit');

// Produits et Promos (public)
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
Route::get('/promos', [ProduitController::class, 'promos'])->name('promos.index');
Route::get('/get_produits', fn () => response()->json(\App\Models\Produit::where('statut', 'actif')->get()));
Route::get('/get_categories', fn () => response()->json(\App\Models\Categorie::all()));
Route::get('/tarif_livraison.json', fn () => response()->json(['prix_km' => \App\Support\TarifLivraison::prixKm()]));

// Ancien suivi (texte brut), conservé
Route::get('/check_statut', [CommandeController::class, 'statut'])->name('commande.statut');
Route::get('/get_user_info', [ClientController::class, 'userInfo'])->name('user.info');

// Espace client (middleware 'client' : connexion obligatoire, JSON 401 pour les appels AJAX)
Route::middleware('client')->group(function () {
    Route::get('/profil', [ClientController::class, 'profil'])->name('profil');
    Route::put('/profil', [ClientController::class, 'majProfil'])->name('profil.update');
    Route::put('/profil/mot-de-passe', [ClientController::class, 'majMotDePasse'])->name('profil.password');
    Route::get('/profil/commandes', [ClientController::class, 'commandesPartial'])->name('profil.commandes');

    Route::post('/commande/estimation', [CommandeController::class, 'estimation'])->name('commande.estimation');
    Route::post('/sauvegarder_commande', [CommandeController::class, 'store'])->name('commande.store');
    Route::get('/mes_commandes/etat', [CommandeController::class, 'etat'])->name('commande.etat');
    Route::post('/commandes/{commande}/annuler', [CommandeController::class, 'annuler'])->name('commande.annuler');
});

// Espace livreur : tableau de bord visible même en attente de validation ; les actions exigent un livreur actif
Route::middleware('livreur')->group(function () {
    Route::get('/livreur', [LivreurController::class, 'dashboard'])->name('livreur');
    Route::get('/livreur/missions', [LivreurController::class, 'missions'])->name('livreur.missions');
    Route::post('/livreur/logout', [LivreurController::class, 'logout'])->name('livreur.logout');
    Route::get('/livreur/profil', [LivreurController::class, 'profil'])->name('livreur.profil');
    Route::put('/livreur/profil', [LivreurController::class, 'majProfil'])->name('livreur.profil.update');
    Route::put('/livreur/profil/mot-de-passe', [LivreurController::class, 'majMotDePasse'])->name('livreur.profil.password');
    Route::post('/livreur/disponibilite', [LivreurController::class, 'disponibilite'])->name('livreur.disponibilite');
    Route::get('/livreur/documents', [LivreurController::class, 'documentsForm'])->name('livreur.documents');
    Route::post('/livreur/documents', [LivreurController::class, 'documentsStore'])->name('livreur.documents.store');
});

Route::post('/livreur/position', [LivreurController::class, 'position'])->middleware('livreur.actif')->name('livreur.position');

Route::middleware('livreur.actif')->prefix('livreur/missions')->name('livreur.')->group(function () {
    Route::post('/{commande}/accepter', [LivreurController::class, 'accepter'])->name('accepter');
    Route::post('/{commande}/boutique', [LivreurController::class, 'arriveBoutique'])->name('boutique');
    Route::post('/{commande}/recue', [LivreurController::class, 'commandeRecue'])->name('recue');
    Route::post('/{commande}/finaliser', [LivreurController::class, 'finaliserLivraison'])->name('finaliser');
});

// Admin : connexion publique, tout le reste protégé par le middleware 'admin'.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/connexion', [AdminAuthController::class, 'loginForm'])->name('login');
    Route::post('/connexion', [AdminAuthController::class, 'login'])->middleware('throttle:connexion')->name('login.submit');
});

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [AdminProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [AdminProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/mot-de-passe', [AdminProfilController::class, 'motDePasse'])->name('profil.password');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats', [AdminDashboardController::class, 'stats'])->name('stats');
    Route::get('/administrateurs', [AdminDashboardController::class, 'adminsIndex'])->name('admins.index');
    Route::delete('/administrateurs/{admin}', [AdminDashboardController::class, 'supprimerAdmin'])->name('admins.supprimer');
    Route::get('/ajouter-admin', [AdminDashboardController::class, 'addAdminForm'])->name('ajouter_admin');

    // Livraison : tarifs et suivi en direct des livreurs
    Route::get('/livraison', [AdminLivraisonController::class, 'index'])->name('livraison.index');
    Route::post('/livraison/tarif', [AdminLivraisonController::class, 'tarif'])->name('livraison.tarif');
    Route::get('/suivi', [AdminSuiviController::class, 'index'])->name('suivi.index');
    Route::get('/suivi/donnees', [AdminSuiviController::class, 'donnees'])->name('suivi.donnees');
    Route::post('/ajouter-admin', [AdminDashboardController::class, 'storeAdmin'])->name('ajouter_admin.store');

    // Commandes
    Route::get('/commandes', [AdminCommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/liste', [AdminCommandeController::class, 'liste'])->name('commandes.liste');
    Route::post('/commandes/{commande}/paiement', [AdminCommandeController::class, 'confirmerPaiement'])->name('commandes.paiement');
    Route::post('/commandes/{commande}/envoyer', [AdminCommandeController::class, 'envoyer'])->name('commandes.envoyer');
    Route::post('/commandes/{commande}/preparer', [AdminCommandeController::class, 'preparer'])->name('commandes.preparer');

    Route::post('/commandes/{commande}/colis-remis', [AdminCommandeController::class, 'colisRemis'])->name('commandes.remis');
    Route::post('/commandes/{commande}/reprendre', [AdminCommandeController::class, 'reprendre'])->name('commandes.reprendre');
    Route::post('/commandes/{commande}/colis-revenu', [AdminCommandeController::class, 'colisRevenu'])->name('commandes.revenu');

    Route::post('/commandes/{commande}/remboursee', [AdminCommandeController::class, 'rembourser'])->name('commandes.remboursee');

    // Produits
    Route::get('/produits', [AdminProduitController::class, 'index'])->name('produits.index');
    Route::post('/produits', [AdminProduitController::class, 'store'])->name('produits.store');
    Route::get('/produits/ajouter', [AdminProduitController::class, 'create'])->name('produits.create');
    Route::get('/produits/{produit}/modifier', [AdminProduitController::class, 'edit'])->name('produits.edit');
    Route::put('/produits/{produit}', [AdminProduitController::class, 'update'])->name('produits.update');
    Route::delete('/produits/{produit}', [AdminProduitController::class, 'destroy'])->name('produits.supprimer');
    Route::post('/produits/statut/{produit}', [AdminProduitController::class, 'toggleStatut'])->name('produits.statut');
    Route::post('/produits/stock/{produit}', [AdminProduitController::class, 'toggleStock'])->name('produits.stock');

    // Promos
    Route::get('/promos', [AdminProduitController::class, 'promosIndex'])->name('promos.index');
    Route::post('/promos/ajouter', [AdminProduitController::class, 'ajouterPromo'])->name('promos.ajouter');
    Route::post('/promos/retirer/{produit}', [AdminProduitController::class, 'retirerPromo'])->name('promos.retirer');

    // Slides
    Route::get('/slides', [AdminProduitController::class, 'slidesIndex'])->name('slides.index');
    Route::get('/slides/ajouter', [AdminProduitController::class, 'slidesCreate'])->name('slides.create');
    Route::post('/slides/ajouter', [AdminProduitController::class, 'ajouterSlide'])->name('slides.ajouter');
    Route::post('/slides/statut/{slide}', [AdminProduitController::class, 'toggleStatutSlide'])->name('slides.statut');
    Route::delete('/slides/{slide}', [AdminProduitController::class, 'supprimerSlide'])->name('slides.supprimer');

    // Catégories
    Route::get('/categories', [AdminCategorieController::class, 'index'])->name('categories.index');
    Route::get('/categories/ajouter', [AdminCategorieController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCategorieController::class, 'store'])->name('categories.store');
    Route::put('/categories/{categorie}', [AdminCategorieController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{categorie}', [AdminCategorieController::class, 'destroy'])->name('categories.destroy');

    // Livreurs
    Route::get('/livreurs', [AdminLivreurController::class, 'index'])->name('livreurs.index');
    Route::post('/livreurs/statut/{livreur}', [AdminLivreurController::class, 'toggleStatut'])->name('livreurs.statut');
    Route::post('/livreurs/valider/{livreur}', [AdminLivreurController::class, 'valider'])->name('livreurs.valider');
    Route::post('/livreurs/refuser/{livreur}', [AdminLivreurController::class, 'refuser'])->name('livreurs.refuser');
    Route::get('/livreurs/{livreur}/document/{type}', [AdminLivreurController::class, 'voirDocument'])->name('livreurs.document');
    Route::delete('/livreurs/{livreur}', [AdminLivreurController::class, 'destroy'])->name('livreurs.supprimer');
});

// Facture : lien signé + connexion du client propriétaire (ou admin)
Route::get('/facture/{commande}', function (\App\Models\Commande $commande) {
    abort_unless($commande->lienFacture(), 404);

    return view('client.facture', ['c' => $commande->load('user')]);
})->middleware(['signed:relative', 'facture'])->name('facture');

Route::get('/facture/{commande}/pdf', function (\App\Models\Commande $commande) {
    abort_unless($commande->lienFacture(), 404);
    if (!class_exists(\Dompdf\Dompdf::class)) {
        return redirect($commande->lienFacture()); // bibliothèque absente : page imprimable
    }

    // Les polices sont préparées dans le volume : le dossier vendor peut être en lecture seule
    $dossier = storage_path('app/dompdf');
    \Illuminate\Support\Facades\File::ensureDirectoryExists($dossier);
    $pdf = new \Dompdf\Dompdf(['fontDir' => $dossier, 'fontCache' => $dossier]);
    $pdf->loadHtml(view('client.facture_pdf', ['c' => $commande->load('user')])->render(), 'UTF-8');
    $pdf->setPaper('A5');
    $pdf->render();

    return response($pdf->output(), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'attachment; filename="facture-'.$commande->id.'.pdf"',
    ]);
})->middleware(['signed:relative', 'facture', 'throttle:30,1'])->name('facture.pdf');
