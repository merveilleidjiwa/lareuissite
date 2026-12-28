@extends('admin.layouts.master')

@section('title', 'Liste des slides')

@section('content')
<div class="bg-white rounded-[24px] shadow-lg overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 border-b">
        <div><h2 class="font-bold text-gray-800">Bannières de la page d'accueil</h2><p class="text-xs text-gray-400">{{ $slides->count() }} slide(s)</p></div>
        <a href="{{ route('admin.slides.create') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold uppercase px-5 py-3 rounded-xl"><i class="fas fa-plus mr-2"></i>Ajouter un slide</a>
    </div>
    <div class="overflow-x-auto"><table class="w-full text-sm">
        <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
            <tr><th class="px-6 py-3 text-left">Aperçu</th><th class="px-4 py-3 text-left">Statut</th><th class="px-6 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($slides as $slide)
                <tr class="hover:bg-green-50/50 {{ $slide->statut === 'actif' ? '' : 'opacity-60' }}">
                    <td class="px-6 py-3"><img src="{{ asset('storage/'.$slide->image) }}" alt="" class="w-48 h-24 object-cover rounded-xl border"></td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.slides.statut', $slide->id) }}">@csrf
                            <button type="submit" class="text-[10px] font-bold uppercase px-3 py-1 rounded-full {{ $slide->statut === 'actif' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' }}">{{ $slide->statut === 'actif' ? 'Affiché' : 'Masqué' }}</button>
                        </form>
                    </td>
                    <td class="px-6 py-3 text-right">
                        <form method="POST" action="{{ route('admin.slides.supprimer', $slide->id) }}" class="inline" onsubmit="return confirm('Supprimer définitivement ce slide ?');">@csrf @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-lg text-red-400 hover:bg-red-50 hover:text-red-600" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-6 py-14 text-center text-gray-400 italic">Aucun slide. <a class="text-green-600 font-bold not-italic" href="{{ route('admin.slides.create') }}">Ajouter le premier</a></td></tr>
            @endforelse
        </tbody>
    </table></div>
</div>
@endsection
