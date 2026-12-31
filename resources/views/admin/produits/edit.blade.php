@extends('admin.layouts.master')

@section('title', 'Modifier le produit')

@section('content')
    @php
        $t = $produit->tarifs ?? [];
        $viande = $produit->categorie === 'Viandes et Poissons' && $produit->sous_categorie === 'viande';
    @endphp
    <div class="max-w-3xl bg-white p-8 rounded-[30px] shadow-lg">
        <form method="POST" action="{{ route('admin.produits.update', $produit->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nom</label>
                <input type="text" name="nom" required value="{{ old('nom', $produit->nom) }}" class="w-full p-3 border rounded-xl bg-gray-50">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Catégorie</label>
                    <select name="categorie" id="select-cat" onchange="majPrix()" required class="w-full p-3 border rounded-xl bg-gray-50">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" @selected(old('categorie', $produit->categorie) === $cat->name)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="box-sous-cat" class="{{ $produit->categorie === 'Viandes et Poissons' ? '' : 'hidden' }}">
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Type</label>
                    <select name="sous_categorie" id="select-sous-cat" onchange="majPrix()" class="w-full p-3 border rounded-xl bg-blue-50">
                        <option value="viande" @selected(old('sous_categorie', $produit->sous_categorie) === 'viande')>Viande / Volaille</option>
                        <option value="poisson" @selected(old('sous_categorie', $produit->sous_categorie) === 'poisson')>Poisson</option>
                    </select>
                </div>
            </div>

            <div id="box-prix-standard" class="{{ $viande ? 'hidden' : '' }}">
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Prix (FCFA)</label>
                <input type="number" name="prix_standard" min="0" value="{{ old('prix_standard', (int) $produit->prix) }}" class="w-full p-3 border rounded-xl font-bold">
            </div>
            <div id="box-prix-viande" class="{{ $viande ? '' : 'hidden' }} grid grid-cols-3 gap-2 bg-orange-50 p-4 rounded-xl">
                <div><label class="text-[10px] font-bold text-gray-400 uppercase">Mâle</label><input type="number" name="prix_male" min="0" value="{{ old('prix_male', $t['male'] ?? '') }}" class="w-full p-2 border rounded-lg"></div>
                <div><label class="text-[10px] font-bold text-gray-400 uppercase">Femelle</label><input type="number" name="prix_femelle" min="0" value="{{ old('prix_femelle', $t['femelle'] ?? '') }}" class="w-full p-2 border rounded-lg"></div>
                <div><label class="text-[10px] font-bold text-gray-400 uppercase">Abattu (/kg)</label><input type="number" name="prix_abattu" min="0" value="{{ old('prix_abattu', $t['abattu'] ?? '') }}" class="w-full p-2 border rounded-lg"></div>
            </div>

            <div id="box-facturation" class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Unité de facturation</label>
                    <select name="unite_mesure" class="w-full p-3 border rounded-xl bg-white">
                        @foreach(['g' => 'Gramme (g)', 'kg' => 'Kilogramme (kg)', 'unite' => 'Unité / Pièce'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('unite_mesure', $produit->unite_mesure) === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Quantité par défaut</label>
                    <input type="number" name="quantite_mesure" min="1" value="{{ old('quantite_mesure', $produit->quantite_mesure) }}" class="w-full p-3 border rounded-xl bg-white font-bold">
                </div>
            </div>

            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Description</label>
                <textarea name="description" class="w-full p-3 border rounded-xl h-24">{{ old('description', $produit->description) }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Visibilité sur le site</label>
                    <select name="statut" class="w-full p-3 border rounded-xl bg-gray-50">
                        <option value="actif" @selected(old('statut', $produit->statut) === 'actif')>Actif (visible)</option>
                        <option value="inactif" @selected(old('statut', $produit->statut) === 'inactif')>Inactif (masqué)</option>
                    </select>
                </div>
                <label class="flex items-center gap-3 p-3 border rounded-xl bg-gray-50 mt-5">
                    <input type="hidden" name="en_stock" value="0">
                    <input type="checkbox" name="en_stock" value="1" @checked(old('en_stock', $produit->en_stock)) class="w-5 h-5 accent-green-600">
                    <span class="text-sm font-bold">En stock</span>
                </label>
            </div>

            @include('partials.image-upload', ['hint' => 'Taille conseillée : carrée, 800 × 800 px, produit au centre.', 'name' => 'image', 'label' => 'Photo du produit (laisser vide pour la conserver)', 'actuelle' => $produit->image ? asset('storage/'.$produit->image) : null])

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.produits.index') }}" class="px-6 py-3 rounded-xl bg-gray-100 text-gray-600 font-bold text-xs uppercase">Annuler</a>
                <button type="submit" class="flex-1 bg-green-600 text-white font-bold py-3 rounded-xl uppercase text-xs tracking-widest">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function majPrix() {
        const cat = document.getElementById('select-cat').value;
        const sous = document.getElementById('select-sous-cat').value;
        const viandePoisson = cat === 'Viandes et Poissons';
        document.getElementById('box-sous-cat').classList.toggle('hidden', !viandePoisson);
        const viande = viandePoisson && sous === 'viande';
        document.getElementById('box-prix-viande').classList.toggle('hidden', !viande);
        document.getElementById('box-prix-standard').classList.toggle('hidden', viande);
        document.getElementById('box-facturation').classList.toggle('hidden', ['Packs Sur Mesure', 'Packs', 'Packs Promo'].includes(cat));
    }
    majPrix();
</script>
@endpush
