<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Vendeur - {{ $vendeurNom }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#f4fbf7] min-h-screen">

    <header class="bg-white shadow-sm p-4 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#27ae60] rounded-full flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr($vendeurNom, 0, 1)) }}
                </div>
                <div class="flex flex-col justify-center"><div class="flex items-baseline"><span class="text-2xl font-brand text-[#27ae60] leading-none">La Réussite</span><span class="text-gray-300 font-normal uppercase tracking-tighter text-xs ml-2">| Vendeur</span></div><span class="text-[0.45rem] text-[#F9A825] uppercase tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span></div>
            </div>
            <nav class="flex gap-4 items-center">
                <span class="text-xs font-bold text-gray-400 uppercase hidden md:block">Boutique : {{ $vendeurNom }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="bg-red-50 text-red-500 px-4 py-2 rounded-xl text-xs font-bold">Quitter</button></form>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto py-10 px-4">
        <div class="grid lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-1">
                <div class="bg-white p-8 rounded-[40px] shadow-xl border-b-8 border-[#27ae60]">
                    <h2 class="text-xl font-black mb-6 uppercase text-gray-800 italic">Ajouter un article</h2>

                    <div class="bg-orange-50 text-orange-600 p-4 rounded-2xl mb-4 text-xs font-bold border border-orange-200">
                        Cette fonctionnalité n'est pas encore branchée au serveur (pas de route derrière ce formulaire pour l'instant).
                    </div>

                    <form method="POST" enctype="multipart/form-data" class="space-y-4 text-xs font-bold" onsubmit="return false;">
                        <div>
                            <label class="block text-gray-400 mb-1 ml-2 uppercase text-[9px]">Nom du produit</label>
                            <input type="text" name="nom" required class="w-full p-4 bg-gray-50 border-none rounded-2xl outline-none focus:ring-2 ring-[#27ae60]">
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 mb-1 ml-2 uppercase text-[9px]">Catégorie</label>
                            <select name="categorie" required class="w-full p-4 bg-gray-50 border-none rounded-2xl outline-none focus:ring-2 ring-[#27ae60]">
                                <option value="Fruits et Légumes">Fruits et Légumes</option>
                                <option value="Viandes et Poissons">Viandes et Poissons</option>
                                <option value="Jus Naturels et Bio">Jus Naturels et Bio</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-400 mb-1 ml-2 uppercase text-[9px]">Prix de vente (FCFA)</label>
                            <input type="number" name="prix_standard" required class="w-full p-4 bg-gray-50 border-none rounded-2xl outline-none focus:ring-2 ring-[#27ae60]">
                        </div>

                        <div>
                            <label class="block text-gray-400 mb-1 ml-2 uppercase text-[9px]">Description</label>
                            <textarea name="description" class="w-full p-4 bg-gray-50 border-none rounded-2xl outline-none focus:ring-2 ring-[#27ae60] h-24"></textarea>
                        </div>

                        <div>
                            <label class="block text-gray-400 mb-1 ml-2 uppercase text-[9px]">Photo du produit</label>
                            <input type="file" name="image" required class="text-[10px]">
                        </div>

                        <button type="submit" name="ajouter_produit" class="w-full bg-[#27ae60] text-white py-4 rounded-2xl font-black uppercase tracking-widest shadow-lg">Soumettre à l'Admin</button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-xl font-black mb-6 uppercase text-gray-400 tracking-widest">Mes Articles en stock</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-2 text-center py-20 opacity-20 italic">
                            <i class="fas fa-box-open text-6xl mb-4"></i>
                            <p>Vous n'avez pas encore de produits.</p>
                        </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>