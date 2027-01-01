@extends('admin.layouts.master')

@section('title', 'Liste des produits')

@section('content')
@include('admin.partials.recherche', ['aide' => 'Nom ou catégorie'])
<div class="bg-white rounded-[24px] shadow-lg overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 border-b">
        <div>
            <h2 class="font-bold text-gray-800">Catalogue</h2>
            <p class="text-xs text-gray-400">{{ $produits->total() }} produit(s)</p>
        </div>
        <a href="{{ route('admin.produits.create') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold uppercase px-5 py-3 rounded-xl"><i class="fas fa-plus mr-2"></i>Ajouter un produit</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
                <tr>
                    <th class="px-6 py-3 text-left">Produit</th>
                    <th class="px-4 py-3 text-left">Catégorie</th>
                    <th class="px-4 py-3 text-left">Prix</th>
                    <th class="px-4 py-3 text-left">Stock</th>
                    <th class="px-4 py-3 text-left">Visibilité</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($produits as $p)
                    <tr class="hover:bg-green-50/50 transition-colors {{ $p->statut === 'inactif' ? 'opacity-60' : '' }}">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $p->image ? asset('storage/'.$p->image) : asset('logo-reussite.png') }}" alt="" class="w-12 h-12 rounded-xl object-cover border bg-gray-50">
                                <div>
                                    <p class="font-bold text-gray-800">{{ $p->nom }}</p>
                                    <p class="text-xs text-gray-400 line-clamp-1 max-w-[240px]">{{ $p->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-600">{{ $p->categorie }}@if($p->sous_categorie)<br><span class="text-gray-400">{{ $p->sous_categorie }}</span>@endif</td>
                        <td class="px-4 py-3 font-bold text-green-600 whitespace-nowrap">
                            {{ number_format($p->prix, 0, '.', ' ') }} F
                            <span class="block text-[10px] font-normal text-gray-400">/ {{ $p->unite_mesure === 'unite' ? 'pièce' : $p->quantite_mesure.' '.$p->unite_mesure }}</span>
                            @if($p->en_promo)<span class="inline-block mt-1 text-[10px] font-bold bg-red-100 text-red-600 px-2 py-0.5 rounded-full">-{{ $p->pourcentage_promo }}% {{ $p->nom_promo }}</span>@endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.produits.stock', $p->id) }}">@csrf
                                <button type="submit" class="text-[10px] font-bold uppercase px-3 py-1 rounded-full {{ $p->en_stock ? 'bg-blue-100 text-blue-600' : 'bg-orange-100 text-orange-600' }}">{{ $p->en_stock ? 'En stock' : 'Rupture' }}</button>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.produits.statut', $p->id) }}">@csrf
                                <button type="submit" class="text-[10px] font-bold uppercase px-3 py-1 rounded-full {{ $p->statut === 'actif' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' }}">{{ $p->statut === 'actif' ? 'Visible' : 'Masqué' }}</button>
                            </form>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.produits.edit', $p->id) }}" class="w-9 h-9 rounded-lg flex items-center justify-center text-blue-500 hover:bg-blue-50" title="Modifier"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.produits.supprimer', $p->id) }}" onsubmit="return confirm('Supprimer définitivement ce produit ?');">@csrf @method('DELETE')
                                    <button type="submit" class="w-9 h-9 rounded-lg flex items-center justify-center text-red-400 hover:bg-red-50 hover:text-red-600" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-14 text-center text-gray-400 italic">Aucun produit pour l'instant. <a class="text-green-600 font-bold not-italic" href="{{ route('admin.produits.create') }}">Ajouter le premier</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6">{{ $produits->links('admin.partials.pagination') }}</div>
</div>
@endsection
