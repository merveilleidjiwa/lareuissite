@extends('admin.layouts.master')

@section('title', 'Ajouter une catégorie')

@section('content')
<form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white p-8 rounded-[24px] shadow-lg max-w-xl space-y-5">
    @csrf
    <div>
        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nom de la catégorie</label>
        <input type="text" name="name" required maxlength="100" value="{{ old('name') }}" placeholder="Ex : Épices et condiments" class="w-full p-3 border rounded-xl bg-gray-50 focus:bg-white focus:border-green-400 outline-none">
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.categories.index') }}" class="px-6 py-4 rounded-xl bg-gray-100 text-gray-500 font-bold text-xs uppercase">Annuler</a>
        <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl uppercase text-xs tracking-widest">Ajouter la catégorie</button>
    </div>
</form>
@endsection
