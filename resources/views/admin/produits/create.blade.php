@extends('admin.layouts.master')

@section('title', 'Ajouter un produit')

@section('content')
<form method="POST" action="{{ route('admin.produits.store') }}" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6 max-w-6xl">
    @csrf
    <div class="lg:col-span-2 space-y-6">
        <section class="bg-white p-8 rounded-[24px] shadow-lg space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-green-600">Informations</h2>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nom du produit</label>
                <input type="text" name="nom" required value="{{ old('nom') }}" placeholder="Ex : Poulet fermier" class="w-full p-3 border rounded-xl bg-gray-50 focus:bg-white focus:border-green-400 outline-none">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Catégorie</label>
                    <select name="categorie" id="select-cat" onchange="majFormulaire()" required class="w-full p-3 border rounded-xl bg-gray-50">
                        <option value="">— Choisir —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" @selected(old('categorie') === $cat->name)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="box-sous-cat" class="hidden">
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Type</label>
                    <select name="sous_categorie" id="select-sous-cat" onchange="majFormulaire()" class="w-full p-3 border rounded-xl bg-blue-50">
                        <option value="viande" @selected(old('sous_categorie') === 'viande')>Viande / Volaille</option>
                        <option value="poisson" @selected(old('sous_categorie') === 'poisson')>Poisson</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Description</label>
                <textarea name="description" rows="4" placeholder="Quelques mots sur le produit…" class="w-full p-3 border rounded-xl bg-gray-50 focus:bg-white focus:border-green-400 outline-none">{{ old('description') }}</textarea>
            </div>
        </section>

        <section class="bg-white p-8 rounded-[24px] shadow-lg space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-green-600">Prix</h2>
            <div id="box-prix-standard">
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Prix (FCFA)</label>
                <input type="number" name="prix_standard" min="0" value="{{ old('prix_standard') }}" placeholder="Ex : 2500" class="w-full p-3 border rounded-xl font-bold bg-gray-50 focus:bg-white focus:border-green-400 outline-none">
            </div>
            <div id="box-prix-viande" class="hidden grid grid-cols-3 gap-3 bg-orange-50 p-4 rounded-2xl">
                <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Mâle</label><input type="number" name="prix_male" min="0" value="{{ old('prix_male') }}" class="w-full p-3 border rounded-xl"></div>
                <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Femelle</label><input type="number" name="prix_femelle" min="0" value="{{ old('prix_femelle') }}" class="w-full p-3 border rounded-xl"></div>
                <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Abattu (/kg)</label><input type="number" name="prix_abattu" min="0" value="{{ old('prix_abattu') }}" class="w-full p-3 border rounded-xl"></div>
            </div>
            <div id="box-facturation" class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Unité de facturation</label>
                    <select name="unite_mesure" id="select-unite" onchange="qteParDefaut()" class="w-full p-3 border rounded-xl bg-white">
                        <option value="g" @selected(old('unite_mesure') === 'g')>Gramme (g)</option>
                        <option value="kg" @selected(old('unite_mesure') === 'kg')>Kilogramme (kg)</option>
                        <option value="unite" @selected(old('unite_mesure') === 'unite')>Unité / Pièce</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Quantité par défaut</label>
                    <input type="number" name="quantite_mesure" id="input-qte" min="1" value="{{ old('quantite_mesure', 100) }}" class="w-full p-3 border rounded-xl bg-white font-bold">
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="bg-white p-8 rounded-[24px] shadow-lg">
            @include('partials.image-upload', ['hint' => 'Taille conseillée : carrée, 800 × 800 px, produit au centre.', 'name' => 'image', 'label' => 'Photo du produit', 'required' => true])
        </section>
        <div class="flex gap-3">
            <a href="{{ route('admin.produits.index') }}" class="px-6 py-4 rounded-xl bg-white text-gray-500 font-bold text-xs uppercase shadow">Annuler</a>
            <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl shadow-lg uppercase text-xs tracking-widest">Publier le produit</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function majFormulaire() {
        const cat = document.getElementById('select-cat').value;
        const sous = document.getElementById('select-sous-cat').value;
        const vp = cat === 'Viandes et Poissons';
        document.getElementById('box-sous-cat').classList.toggle('hidden', !vp);
        const viande = vp && sous === 'viande';
        document.getElementById('box-prix-viande').classList.toggle('hidden', !viande);
        document.getElementById('box-prix-standard').classList.toggle('hidden', viande);
        document.getElementById('box-facturation').classList.toggle('hidden', ['Packs Sur Mesure', 'Packs', 'Packs Promo'].includes(cat));
    }
    function qteParDefaut() {
        document.getElementById('input-qte').value = document.getElementById('select-unite').value === 'g' ? 100 : 1;
    }
    majFormulaire();
</script>
@endpush
