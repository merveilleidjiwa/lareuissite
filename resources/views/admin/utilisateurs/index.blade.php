@extends('admin.layouts.master')

@section('title', 'Liste des administrateurs')

@section('content')
<div class="bg-white rounded-[24px] shadow-lg overflow-hidden max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 border-b">
        <div><h2 class="font-bold text-gray-800">Administrateurs</h2><p class="text-xs text-gray-400">{{ $admins->count() }} compte(s)</p></div>
        <a href="{{ route('admin.ajouter_admin') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold uppercase px-5 py-3 rounded-xl"><i class="fas fa-plus mr-2"></i>Ajouter un administrateur</a>
    </div>
    <div class="overflow-x-auto"><table class="w-full text-sm">
        <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
            <tr><th class="px-6 py-3 text-left">Nom</th><th class="px-4 py-3 text-left">Email</th><th class="px-6 py-3 text-left">Créé le</th><th class="px-6 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($admins as $a)
                <tr class="hover:bg-green-50/50"><td class="px-6 py-3 font-bold">{{ $a->name }}@if($a->id === $principal?->id) <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Principal</span>@endif</td><td class="px-4 py-3 text-gray-600">{{ $a->email }}</td><td class="px-6 py-3 text-xs text-gray-400">{{ $a->created_at?->format('d/m/Y') }}</td><td class="px-6 py-3 text-right">
                    @if($principal?->id === \App\Support\Acces::id('admin') && $a->id !== $principal->id)
                        <form method="POST" action="{{ route('admin.admins.supprimer', $a->id) }}" onsubmit="return confirm('Supprimer cet administrateur ?');">@csrf @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-lg text-red-400 hover:bg-red-50 hover:text-red-600" aria-label="Supprimer"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    @endif
                </td></tr>
            @endforeach
        </tbody>
    </table></div>
</div>
@endsection
