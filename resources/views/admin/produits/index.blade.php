<?php
if (!isset($message_km)) $message_km = '';
if (!isset($afficher)) $afficher = '';
?>
<?php
if (!isset($tarif_data)) $tarif_data = ['prix_km' => 100];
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
    <title>Gestion Stocks - La Réussite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', light: '#f4fbf7', orange: '#F9A825', dark: '#333333' } } } } }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
    <script>
        function updateFormulairePrix() {
            const cat = document.getElementById('select-cat').value;
            const sousCatBox = document.getElementById('box-sous-cat');
            const prixStandardBox = document.getElementById('box-prix-standard');
            const prixViandeBox = document.getElementById('box-prix-viande');
            const sousCat = document.getElementById('select-sous-cat').value;

            const facturationBox = document.getElementById('box-facturation');

            if (cat === 'Viandes et Poissons') {
                sousCatBox.classList.remove('hidden');
                if(sousCat === 'viande') {
                    prixStandardBox.classList.add('hidden');
                    prixViandeBox.classList.remove('hidden');
                } else {
                    prixStandardBox.classList.remove('hidden');
                    prixViandeBox.classList.add('hidden');
                }
            } else {
                sousCatBox.classList.add('hidden');
                prixStandardBox.classList.remove('hidden');
                prixViandeBox.classList.add('hidden');
            }

            if (cat === 'Packs Sur Mesure' || cat === 'Packs' || cat === 'Packs Promo') {
                facturationBox.classList.add('hidden');
            } else {
                facturationBox.classList.remove('hidden');
            }
        }

        function updateQuantiteDefaut() {
            const unite = document.getElementById('select-unite').value;
            const qte = document.getElementById('input-qte');
            if (unite === 'g') {
                qte.value = 100;
            } else {
                qte.value = 1;
            }
        }
    </script>
</head>
<body class="bg-gray-50 p-6">
    <a href="{{ url('admin') }}" class="text-green-600 font-bold mb-6 block"><i class="fas fa-arrow-left"></i> RETOUR ACCUEIL</a>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-[30px] shadow-lg">
            <?php
// Logique pour sauvegarder le prix du KM
if (isset($_POST['maj_tarif_km'])) {
    file_put_contents('tarif_livraison.json', json_encode(['prix_km' => (int)$_POST['prix_km']]));
    $message_km = "Tarif mis à jour !";
}
$tarif_content = @file_get_contents('tarif_livraison.json');
$tarif_data = $tarif_content ? json_decode($tarif_content, true) : ['prix_km' => 100];
?>

<div class="bg-white p-6 rounded-[30px] shadow-lg border-l-8 border-blue-500 mb-8">
    <h3 class="font-bold uppercase text-xs text-blue-500 mb-4">Configuration Livraison</h3>
    <form method="POST" class="flex items-center gap-4">
        @csrf
        <div class="flex-1">
            <label class="text-[10px] font-bold text-gray-400">PRIX PAR KILOMÈTRE (FCFA)</label>
            <input type="number" name="prix_km" value="<?php echo $tarif_data['prix_km']; ?>" class="w-full p-2 border rounded-xl font-black">
        </div>
        <button type="submit" name="maj_tarif_km" class="bg-blue-600 text-white px-6 py-2 rounded-xl text-xs font-bold mt-4">VALIDER</button>
    </form>
    <?php if(!empty($message_km)) echo "<p class='text-[10px] text-green-600 mt-2 font-bold'>" . htmlspecialchars($message_km, ENT_QUOTES, 'UTF-8') . "</p>"; ?>
</div>
            <h2 class="text-2xl font-bold mb-6 text-green-600 uppercase">Ajouter un Produit</h2>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="text" name="nom" placeholder="Nom du produit" required class="w-full p-3 border rounded-xl bg-gray-50">
                <select name="categorie" id="select-cat" onchange="updateFormulairePrix()" required class="w-full p-3 border rounded-xl bg-gray-50">
                    <option value="">-- Catégorie --</option>
                    @if(isset($categories))
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    @endif
                </select>
                <div id="box-sous-cat" class="hidden"><select name="sous_categorie" id="select-sous-cat" onchange="updateFormulairePrix()" class="w-full p-3 border rounded-xl bg-blue-50"><option value="viande">Viande / Volaille</option><option value="poisson">Poisson</option></select></div>
                <div id="box-prix-standard"><input type="number" name="prix_standard" placeholder="Prix (FCFA)" class="w-full p-3 border rounded-xl font-bold"></div>
                <div id="box-prix-viande" class="hidden grid grid-cols-3 gap-2 bg-orange-50 p-4 rounded-xl"><input type="number" name="prix_male" placeholder="Mâle"><input type="number" name="prix_femelle" placeholder="Femelle"><input type="number" name="prix_abattu" placeholder="Abattu"></div>
                
                <div id="box-facturation" class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Unité de Facturation</label>
                        <select name="unite_mesure" id="select-unite" onchange="updateQuantiteDefaut()" class="w-full p-3 border rounded-xl bg-white">
                            <option value="g">Gramme (g)</option>
                            <option value="kg">Kilogramme (kg)</option>
                            <option value="unite">Unité / Pièce</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Quantité (Par défaut)</label>
                        <input type="number" name="quantite_mesure" id="input-qte" value="100" class="w-full p-3 border rounded-xl bg-white font-bold">
                    </div>
                </div>
                <textarea name="description" placeholder="Description..." required class="w-full p-3 border rounded-xl h-24"></textarea>
                <div class="mb-6">
                    <label class="text-xs font-bold uppercase text-gray-400 mb-2 block">Photo du produit</label>
                    
                    <div id="drop-zone" class="relative border-2 border-dashed border-green-200 rounded-[25px] p-6 text-center hover:bg-green-50 transition-all cursor-pointer bg-gray-50 overflow-hidden min-h-[180px] flex flex-col items-center justify-center">
                        
                        <div id="preview-default" class="flex flex-col items-center">
                            <i class="fas fa-cloud-upload-alt text-4xl text-green-300 mb-2"></i>
                            <p class="text-sm text-gray-500">Cliquez pour choisir une photo</p>
                        </div>

                        <div id="preview-container" class="hidden absolute inset-0 w-full h-full bg-white flex items-center justify-center">
                            <img id="image-preview" src="" class="w-full h-full object-cover">
                            
                            <button type="button" id="btn-remove" class="absolute top-3 right-3 bg-red-500 text-white w-8 h-8 rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition-transform z-20">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <input type="file" name="image" id="file-input" accept="image/*" required class="absolute inset-0 opacity-0 cursor-pointer z-10">
                    </div>
                </div>

                    <script>
                        const fileInput = document.getElementById('file-input');
                        const previewContainer = document.getElementById('preview-container');
                        const previewImage = document.getElementById('image-preview');
                        const previewDefault = document.getElementById('preview-default');
                        const btnRemove = document.getElementById('btn-remove');

                        // DÉTECTION DE L'IMAGE
                        fileInput.addEventListener('change', function() {
                            const file = this.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    previewImage.src = e.target.result;
                                    previewContainer.classList.remove('hidden');
                                    previewDefault.classList.add('hidden');
                                    // On baisse le z-index de l'input pour pouvoir cliquer sur la croix
                                    fileInput.classList.add('hidden');
                                }
                                reader.readAsDataURL(file);
                            }
                        });

                        // SUPPRESSION DE L'IMAGE
                        btnRemove.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation(); // Empêche d'ouvrir la galerie photo au clic sur la croix

                            fileInput.value = ""; // Vide le fichier
                            previewImage.src = ""; // Efface l'image
                            previewContainer.classList.add('hidden'); // Cache l'aperçu
                            previewDefault.classList.remove('hidden'); // Remet l'icône
                            fileInput.classList.remove('hidden'); // Réactive l'input
                        });
                    </script>
                <button type="submit" name="ajouter_produit" class="w-full bg-green-600 text-white font-bold py-4 rounded-full shadow-lg">PUBLIER</button>
            </form>
        </div>

        <div class="bg-white p-8 rounded-[30px] shadow-lg">
            <h2 class="text-2xl font-bold mb-6 text-gray-400 uppercase">Catalogue Actif</h2>
            <div class="space-y-3 max-h-[600px] overflow-y-auto">
                <?php foreach ($produits as $p): ?>
                    <div class="flex items-center justify-between border-b p-2 hover:bg-gray-50 transition-colors <?php echo $p['statut'] === 'inactif' ? 'opacity-50 grayscale' : ''; ?>">
                        <div class="flex items-center gap-3 w-1/2">
                            <img src="/<?php echo $p['image']; ?>" class="w-10 h-10 rounded object-cover border shadow-sm">
                            <div>
                                <span class="text-xs font-bold block"><?php echo $p['nom']; ?></span>
                                <span class="text-[10px] text-green-600 font-bold"><?php echo $p['prix']; ?> FCFA</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.produits.statut', $p['id']) }}">
                                @csrf
                                <button type="submit" class="text-[10px] font-bold uppercase px-2 py-1 rounded <?php echo $p['statut'] === 'actif' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'; ?>">
                                    <?php echo $p['statut'] === 'actif' ? 'Désactiver' : 'Activer'; ?>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.produits.stock', $p['id']) }}">
                                @csrf
                                <button type="submit" class="text-[10px] font-bold uppercase px-2 py-1 rounded <?php echo $p['en_stock'] ? 'bg-blue-100 text-blue-600' : 'bg-orange-100 text-orange-600'; ?>">
                                    <?php echo $p['en_stock'] ? 'En Stock' : 'Rupture'; ?>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.produits.index') }}" onsubmit="return confirm('Supprimer définitivement ce produit ?');">
                                @csrf
                                <input type="hidden" name="id_produit" value="<?php echo $p['id']; ?>">
                                <input type="hidden" name="supprimer_produit" value="1">
                                <button type="submit" class="text-red-300 hover:text-red-600 p-2 transition-colors">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Les slides ont été déplacés vers leur propre vue /admin/slides -->
    
</body>
</html>