@extends('admin.layouts.master')

@section('title', 'Liste des catégories')

@section('content')
<div class="bg-white rounded-[24px] shadow-lg overflow-hidden max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 border-b">
        <div>
            <h2 class="font-bold text-gray-800">Catégories</h2>
            <p class="text-xs text-gray-400">🔒 = liée au fonctionnement du site (prix viande, poisson, packs) : ni renommable ni supprimable.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold uppercase px-5 py-3 rounded-xl"><i class="fas fa-plus mr-2"></i>Ajouter une catégorie</a>
    </div>
    <div class="overflow-x-auto"><table class="w-full text-sm">
        <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
            <tr><th class="px-6 py-3 text-left">Nom</th><th class="px-4 py-3 text-left">Produits</th><th class="px-6 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($categories as $c)
                @php $verrouillee = in_array($c->name, $protegees, true); @endphp
                <tr class="hover:bg-green-50/50">
                    <td class="px-6 py-3">
                        @if($verrouillee)
                            <span class="font-bold">🔒 {{ $c->name }}</span>
                        @else
                            <form method="POST" action="{{ route('admin.categories.update', $c->id) }}" class="flex gap-2 max-w-sm">@csrf @method('PUT')
                                <input type="text" name="name" value="{{ $c->name }}" required maxlength="100" class="flex-1 p-2 border rounded-lg text-sm bg-gray-50">
                                <button type="submit" class="bg-blue-600 text-white text-xs font-bold px-3 rounded-lg">Renommer</button>
                            </form>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $c->nb_produits }}</td>
                    <td class="px-6 py-3 text-right">
                        @unless($verrouillee)
                            <form method="POST" action="{{ route('admin.categories.destroy', $c->id) }}" class="inline" onsubmit="return confirm('Supprimer cette catégorie ?');">@csrf @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-lg text-red-400 hover:bg-red-50 hover:text-red-600" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table></div>
</div>
@endsection
