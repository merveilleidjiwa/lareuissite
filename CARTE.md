# Carte du projet La Réussite (adresse → fichiers)

Vues : `resources/views/` · Contrôleurs : `app/Http/Controllers/` · Routes : `routes/web.php`

## Site public
| Adresse | Vue | Contrôleur |
|---|---|---|
| `/` | `index.blade.php` | `ClientController@index` |
| `/apropos` | `client/apropos.blade.php` | `ClientController@apropos` |
| `/contact` | `client/contact.blade.php` | `ClientController@contact` |
| `/produits` | `client/produits/index.blade.php` | `ProduitController@index` |
| `/promos` | `client/promos/index.blade.php` | `ProduitController@promos` |
| `/connexion`, `/inscription` | `client/auth/login.blade.php` | `ClientController` |
| `/mot-de-passe-oublie/{type}` | `client/auth/forgot.blade.php` | `PasswordResetController` |
| `/reinitialiser/{type}/{token}` | `client/auth/reset.blade.php` | `PasswordResetController` |

## Client
| Adresse | Vue | Contrôleur |
|---|---|---|
| `/profil` | `client/dashboard/profil.blade.php` + `_commandes.blade.php` | `ClientController@profil` |
| Panneau « Mon Espace » | `partials/profile-drawer.blade.php` (ouvert par `public/script.js`) | `ClientController@userInfo` |
| Panier, commande, paiement | `public/script.js` | `CommandeController` |

## Livreur
| Adresse | Vue | Contrôleur |
|---|---|---|
| `/postuler_livreur` | `client/auth/postuler_livreur.blade.php` | (route directe) |
| `/inscription_livreur` | `client/auth/sign_up_livreur.blade.php` | `LivreurController` |
| `/connexion_livreur` | `client/auth/sign_in_livreur.blade.php` | `LivreurController` |
| `/livreur` | `client/dashboard/livreur.blade.php` + `_missions.blade.php` | `LivreurController@dashboard` |
| `/livreur/profil` | `client/dashboard/livreur_profil.blade.php` | `LivreurController@profil` |
| `/livreur/documents` | `client/dashboard/livreur_documents.blade.php` | `LivreurController@documentsForm` |
| En-tête livreur | `client/dashboard/_livreur_entete.blade.php` | |

## Admin (cadre : `admin/layouts/master.blade.php` + `sidebar.blade.php`)
| Adresse | Vue (dans `admin/`) | Contrôleur (dans `Admin/`) |
|---|---|---|
| `/admin/connexion` | `auth/login` | `AdminAuthController` |
| `/admin` | `dashboard` | `AdminDashboardController` |
| `/admin/stats` | `stats` | `AdminDashboardController` |
| `/admin/profil` | `profil` | `AdminProfilController` |
| `/admin/commandes` | `commandes/index`, `_liste` | `AdminCommandeController` |
| `/admin/produits` | `produits/*` | `AdminProduitController` |
| `/admin/promos` | `promos/index` | `AdminProduitController` |
| `/admin/slides` | `slides/*` | `AdminProduitController` |
| `/admin/categories` | `categories/*` | `AdminCategorieController` |
| `/admin/livreurs` | `livreurs/index` | `AdminLivreurController` |
| `/admin/livraison` | `livraison/index` | `AdminLivraisonController` |
| `/admin/suivi` | `suivi/index` | `AdminSuiviController` |
| `/admin/administrateurs`, `/admin/ajouter-admin` | `utilisateurs/*` | `AdminDashboardController` |

## Commun au site public
- Cadre : `layouts/site.blade.php`, `partials/header.blade.php`, `partials/footer.blade.php`
- Le menu du haut est **réécrit par `public/script.js`** : modifier `header.blade.php` seul ne suffit pas.
- `client/dashboard/vip.blade.php` et `vendeur.blade.php` : aucune route trouvée dans `web.php`.
