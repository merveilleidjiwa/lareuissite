<?php
if (!isset($compteur)) $compteur = '';
if (!isset($promos_actives)) $promos_actives = [];
if (!isset($nom)) $nom = '';
?>
<?php
if (!isset($produits)) $produits = [];
?>
<?php
if (!isset($is_connected)) $is_connected = false;
if (!isset($user_nom)) $user_nom = '';
if (!isset($initiale)) $initiale = '';
if (!isset($erreur)) $erreur = '';
if (!isset($message)) $message = '';
if (!isset($success)) $success = '';
?>
<?php
$erreur = '';
$message = '';
$success = '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Promotions - La Réussite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', light: '#f4fbf7', orange: '#F9A825', dark: '#333333' } } } } }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        function openPromoModal(id, name) {
            document.getElementById('modal_produit_id').value = id;
            document.getElementById('modal_produit_nom').innerText = name;
            document.getElementById('promoModal').classList.remove('hidden');
        }
        function closePromoModal() {
            document.getElementById('promoModal').classList.add('hidden');
        }
    </script>
</head>
<body class="bg-gray-50 p-6">
    <a href="{{ url('admin') }}" class="text-orange-600 font-bold mb-6 block"><i class="fas fa-arrow-left"></i> RETOUR ACCUEIL ADMIN</a>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 max-w-[1200px] mx-auto" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 max-w-[1200px] mx-auto">
            <ul>
                @foreach($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-[1200px] mx-auto bg-white p-8 rounded-[30px] shadow-lg border-t-8 border-orange-500">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 uppercase"><i class="fas fa-tags text-orange-500 mr-2"></i> Gestion des Promotions</h2>
        
        <div class="space-y-4 max-h-[700px] overflow-y-auto pr-2">
            @if(empty($produits))
                <p class="text-gray-400 text-sm italic py-10 text-center">Aucun produit disponible.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($produits as $p)
                        <div class="relative bg-white p-5 rounded-2xl border-2 {{ ($p['en_promo'] ?? false) ? 'border-orange-400' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-shadow group overflow-hidden">
                            
                            @if($p['en_promo'] ?? false)
                                <div class="absolute top-0 right-0 bg-orange-500 text-white text-[9px] font-black uppercase px-3 py-1 rounded-bl-lg">
                                    -{{ $p['pourcentage_promo'] ?? 0 }}% ({{ $p['nom_promo'] ?? '' }})
                                </div>
                            @endif

                            <div class="flex items-center gap-4 mb-4">
                                <img src="{{ $p['image'] ?? '' }}" class="w-16 h-16 rounded-xl object-cover border border-gray-100 shadow-sm">
                                <div>
                                    <h3 class="font-bold text-gray-800 text-sm uppercase leading-tight">{{ $p['nom'] ?? 'Produit' }}</h3>
                                    <p class="text-xs text-gray-500 mt-1 font-bold">{{ $p['prix'] ?? 0 }} FCFA</p>
                                </div>
                            </div>
                            
                            <div class="w-full flex gap-2">
                                @if($p['en_promo'] ?? false)
                                    <form method="POST" action="{{ route('admin.promos.retirer', $p['id']) }}" class="w-full" onsubmit="return confirm('Retirer la promotion pour ce produit ?');">
                                        @csrf
                                        <button type="submit" class="w-full bg-red-100 text-red-500 hover:bg-red-500 hover:text-white px-3 py-2 rounded-lg text-xs font-bold uppercase transition-colors">
                                            <i class="fas fa-times-circle mr-1"></i> Retirer Promo
                                        </button>
                                    </form>
                                @else
                                    <button type="button" onclick="openPromoModal({{ $p['id'] }}, '{{ addslashes($p['nom']) }}')" class="w-full bg-orange-100 text-orange-600 hover:bg-orange-500 hover:text-white px-3 py-2 rounded-lg text-xs font-bold uppercase transition-colors border border-orange-200">
                                        <i class="fas fa-tag mr-1"></i> Mettre en Promo
                                    </button>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Modal d'ajout de promo -->
    <div id="promoModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-[30px] p-8 w-full max-w-md shadow-2xl transform scale-100 transition-all border-t-8 border-orange-500">
            <h3 class="text-xl font-bold mb-2 text-gray-800 uppercase">Nouvelle Promotion</h3>
            <p class="text-xs text-gray-500 mb-6 font-bold">Produit : <span id="modal_produit_nom" class="text-orange-500"></span></p>
            
            <form action="{{ route('admin.promos.ajouter') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="produit_id" id="modal_produit_id">
                
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nom de la promo (ex: Solde d'été)</label>
                    <input type="text" name="nom_promo" required class="w-full p-3 border rounded-xl bg-gray-50 outline-none focus:border-orange-500">
                </div>
                
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Pourcentage de réduction (%)</label>
                    <input type="number" name="pourcentage" min="1" max="99" required class="w-full p-3 border rounded-xl bg-gray-50 outline-none focus:border-orange-500" placeholder="Ex: 15">
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closePromoModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 rounded-xl transition-colors uppercase text-xs">Annuler</button>
                    <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl shadow-lg transition-colors uppercase text-xs">Activer</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>