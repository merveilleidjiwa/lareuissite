<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Livreurs - La Réussite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', light: '#f4fbf7', orange: '#F9A825', dark: '#333333' } } } } }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
    <script>
        function openLivreurModal(id, name, email, phone, photoId, photoSelfie, isActive) {
            document.getElementById('modal_name').innerText = name;
            document.getElementById('modal_email').innerText = email;
            document.getElementById('modal_phone').innerText = phone;
            
            const photoIdEl = document.getElementById('modal_photo_id');
            if (photoId && photoId !== 'null' && photoId !== '') {
                photoIdEl.src = photoId;
                photoIdEl.classList.remove('hidden');
                document.getElementById('modal_photo_id_none').classList.add('hidden');
            } else {
                photoIdEl.classList.add('hidden');
                document.getElementById('modal_photo_id_none').classList.remove('hidden');
            }

            const photoSelfieEl = document.getElementById('modal_photo_selfie');
            if (photoSelfie && photoSelfie !== 'null' && photoSelfie !== '') {
                photoSelfieEl.src = photoSelfie;
                photoSelfieEl.classList.remove('hidden');
                document.getElementById('modal_photo_selfie_none').classList.add('hidden');
            } else {
                photoSelfieEl.classList.add('hidden');
                document.getElementById('modal_photo_selfie_none').classList.remove('hidden');
            }

            // Statut form
            const form = document.getElementById('modal_statut_form');
            form.action = '/admin/livreurs/statut/' + id;
            
            const btn = document.getElementById('modal_statut_btn');
            if (isActive == 1 || isActive == 'true') {
                btn.innerText = 'Désactiver ce livreur';
                btn.className = 'w-full bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 rounded-xl uppercase text-xs transition-colors';
            } else {
                btn.innerText = 'Confirmer ce livreur';
                btn.className = 'w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl uppercase text-xs transition-colors animate-pulse';
            }

            document.getElementById('livreurModal').classList.remove('hidden');
        }
        function closeLivreurModal() {
            document.getElementById('livreurModal').classList.add('hidden');
        }
    </script>
</head>
<body class="bg-gray-50 p-6 relative">
    <a href="{{ url('admin') }}" class="text-orange-600 font-bold mb-6 block"><i class="fas fa-arrow-left"></i> RETOUR ACCUEIL ADMIN</a>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 max-w-[1400px] mx-auto" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 max-w-[1400px] mx-auto" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 max-w-[1400px] mx-auto">
            <ul>
                @foreach($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Formulaire d'ajout (Gauche) -->
        <div class="bg-white p-8 rounded-[30px] shadow-lg lg:sticky lg:top-6 border-t-8 border-orange-500">
            <h2 class="text-xl font-bold mb-6 text-orange-600 uppercase"><i class="fas fa-plus-circle"></i> Ajouter un Livreur</h2>
            <form action="{{ route('admin.livreurs.ajouter') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nom Complet</label>
                    <input type="text" name="name" required class="w-full p-3 border rounded-xl bg-gray-50">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Email</label>
                    <input type="email" name="email" required class="w-full p-3 border rounded-xl bg-gray-50">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Téléphone</label>
                    <input type="text" name="phone" required class="w-full p-3 border rounded-xl bg-gray-50">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Mot de passe</label>
                    <input type="password" name="password" required class="w-full p-3 border rounded-xl bg-gray-50">
                </div>
                
                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest text-xs mt-4">Enregistrer le livreur</button>
            </form>
        </div>

        <!-- Liste des Livreurs (Droite) -->
        <div class="lg:col-span-2 bg-white p-8 rounded-[30px] shadow-lg">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 uppercase"><i class="fas fa-motorcycle"></i> Livreurs Inscrits</h2>
            
            <div class="space-y-4 max-h-[700px] overflow-y-auto pr-2">
                @if(empty($livreurs))
                    <p class="text-gray-400 text-sm italic py-10 text-center">Aucun livreur n'a été ajouté ou inscrit pour le moment.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($livreurs as $livreur)
                            <div class="relative bg-orange-50 p-6 rounded-2xl border-2 {{ $livreur->is_active ? 'border-orange-200' : 'border-red-400' }} flex flex-col items-center text-center shadow-sm hover:shadow-md transition-shadow group overflow-hidden">
                                
                                @if(!$livreur->is_active)
                                    <div class="absolute top-0 inset-x-0 bg-red-500 text-white text-[10px] font-bold uppercase py-1 tracking-widest">
                                        En attente de confirmation
                                    </div>
                                @endif

                                <div class="w-16 h-16 {{ $livreur->is_active ? 'bg-orange-500' : 'bg-red-400' }} text-white rounded-full flex items-center justify-center text-2xl font-black mb-4 mt-4">
                                    {{ strtoupper(substr($livreur->name, 0, 1)) }}
                                </div>
                                <h3 class="font-bold text-gray-800 uppercase">{{ $livreur->name }}</h3>
                                
                                <button type="button" onclick="openLivreurModal({{ $livreur->id }}, '{{ addslashes($livreur->name) }}', '{{ addslashes($livreur->email) }}', '{{ addslashes($livreur->phone) }}', '{{ $livreur->photo_id ?? '' }}', '{{ $livreur->photo_selfie ?? '' }}', {{ $livreur->is_active ? 'true' : 'false' }})" class="mt-3 text-xs bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-full font-bold uppercase hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-eye mr-1"></i> Voir détails
                                </button>
                                
                                <div class="w-full flex gap-2 mt-6">
                                    <form method="POST" action="{{ route('admin.livreurs.statut', $livreur->id) }}" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full text-[10px] font-bold text-white uppercase px-3 py-2 rounded-lg shadow-sm {{ $livreur->is_active ? 'bg-gray-400 hover:bg-gray-500' : 'bg-green-500 hover:bg-green-600 animate-pulse' }} transition-colors">
                                            {{ $livreur->is_active ? 'Désactiver' : 'Confirmer' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.livreurs.supprimer', $livreur->id) }}" onsubmit="return confirm('Supprimer définitivement ce livreur ?');">
                                        @csrf
                                        <button type="submit" class="bg-red-100 hover:bg-red-500 text-red-500 hover:text-white w-10 h-10 rounded-lg flex items-center justify-center transition-colors"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal des Détails du Livreur -->
    <div id="livreurModal" class="fixed inset-0 bg-black/70 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white rounded-[30px] p-8 w-full max-w-3xl shadow-2xl relative my-8">
            <button onclick="closeLivreurModal()" class="absolute top-4 right-4 bg-gray-100 hover:bg-gray-200 text-gray-700 w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                <i class="fas fa-times"></i>
            </button>
            
            <h3 class="text-2xl font-bold mb-6 text-orange-600 uppercase border-b pb-4"><i class="fas fa-id-card mr-2"></i> Dossier Livreur</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Nom Complet</p>
                    <p id="modal_name" class="font-black text-gray-800 text-lg mb-4"></p>
                    
                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Téléphone</p>
                    <p id="modal_phone" class="font-bold text-gray-700 mb-4"></p>

                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Email</p>
                    <p id="modal_email" class="font-bold text-gray-700"></p>
                </div>
                
                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase mb-2">Pièce d'Identité (Recto/Verso)</p>
                        <div class="bg-gray-100 rounded-xl overflow-hidden border-2 border-dashed border-gray-300 flex items-center justify-center" style="min-height: 150px;">
                            <img id="modal_photo_id" src="" alt="Pièce d'identité" class="w-full object-contain hidden max-h-[300px]">
                            <p id="modal_photo_id_none" class="text-gray-400 text-xs italic p-4">Aucune photo fournie</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase mb-2">Selfie + Pièce</p>
                        <div class="bg-gray-100 rounded-xl overflow-hidden border-2 border-dashed border-gray-300 flex items-center justify-center" style="min-height: 150px;">
                            <img id="modal_photo_selfie" src="" alt="Selfie" class="w-full object-contain hidden max-h-[300px]">
                            <p id="modal_photo_selfie_none" class="text-gray-400 text-xs italic p-4">Aucun selfie fourni</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex gap-4 border-t pt-6">
                <button type="button" onclick="closeLivreurModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 rounded-xl transition-colors uppercase text-xs">Fermer</button>
                <form id="modal_statut_form" method="POST" action="" class="flex-1">
                    @csrf
                    <button type="submit" id="modal_statut_btn" class="w-full"></button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
