<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Slides - La Réussite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', light: '#f4fbf7', orange: '#F9A825', dark: '#333333' } } } } }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
</head>
<body class="bg-gray-50 p-6">
    <a href="{{ url('admin') }}" class="text-indigo-600 font-bold mb-6 block"><i class="fas fa-arrow-left"></i> RETOUR ACCUEIL ADMIN</a>
    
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

    <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Formulaire d'ajout (Gauche) -->
        <div class="bg-white p-8 rounded-[30px] shadow-lg lg:sticky lg:top-6 border-t-8 border-indigo-600">
            <h2 class="text-2xl font-bold mb-6 text-indigo-600 uppercase"><i class="fas fa-plus-circle"></i> Ajouter un Slide</h2>
            <form action="{{ route('admin.slides.ajouter') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div>
                    <label class="text-xs font-bold uppercase text-gray-400 mb-2 block">Nouvelle Image Slide</label>
                    <div id="drop-zone" class="relative border-2 border-dashed border-indigo-200 rounded-[25px] p-6 text-center hover:bg-indigo-50 transition-all cursor-pointer bg-gray-50 overflow-hidden min-h-[180px] flex flex-col items-center justify-center">
                        <div id="preview-default" class="flex flex-col items-center">
                            <i class="fas fa-cloud-upload-alt text-4xl text-indigo-300 mb-2"></i>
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
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest text-xs">Enregistrer le slide</button>
            </form>
        </div>

        <!-- Liste des Slides (Droite) -->
        <div class="lg:col-span-2 bg-white p-8 rounded-[30px] shadow-lg">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 uppercase"><i class="fas fa-images"></i> Slides Existants</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if(isset($slides) && count($slides) > 0)
                    @foreach($slides as $slide)
                        <div class="relative rounded-2xl overflow-hidden border-4 {{ $slide->statut === 'actif' ? 'border-green-400 shadow-md' : 'border-gray-300 opacity-60' }} transition-all group">
                            <img src="/{{ $slide->image }}" class="w-full h-48 object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('admin.slides.statut', $slide->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-white uppercase px-4 py-2 rounded-lg shadow-lg {{ $slide->statut === 'actif' ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' }} transition-colors">
                                            {{ $slide->statut === 'actif' ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.slides.supprimer', $slide->id) }}" onsubmit="return confirm('Supprimer définitivement ce slide ?');">
                                        @csrf
                                        <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg shadow-lg flex items-center justify-center transition-colors"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 bg-black/70 text-white text-[10px] font-bold px-3 py-1 rounded-tr-lg uppercase tracking-widest">
                                {{ $slide->statut === 'actif' ? 'ACTIF' : 'INACTIF' }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full py-10 text-center text-gray-400 italic">Aucun slide n'a été ajouté.</div>
                @endif
            </div>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('file-input');
        const previewContainer = document.getElementById('preview-container');
        const previewDefault = document.getElementById('preview-default');
        const imagePreview = document.getElementById('image-preview');
        const btnRemove = document.getElementById('btn-remove');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                    previewDefault.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        btnRemove.addEventListener('click', function(e) {
            e.preventDefault();
            fileInput.value = '';
            previewContainer.classList.add('hidden');
            previewDefault.classList.remove('hidden');
        });
    </script>
</body>
</html>
