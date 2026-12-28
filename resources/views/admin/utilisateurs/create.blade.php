@extends('admin.layouts.master')

@section('title', 'Ajouter un administrateur')

@section('content')
<form method="POST" action="{{ route('admin.ajouter_admin.store') }}" autocomplete="off" class="bg-white p-8 rounded-[24px] shadow-lg max-w-xl space-y-5">
    @csrf
    <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nom complet</label><input type="text" name="name" required value="{{ old('name') }}" class="w-full p-3 border rounded-xl bg-gray-50"></div>
    <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Email (identifiant de connexion)</label><input type="email" name="email" required autocomplete="off" value="{{ old('email') }}" class="w-full p-3 border rounded-xl bg-gray-50"></div>
    <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Mot de passe (8 caractères min.)</label><input type="password" name="password" required autocomplete="new-password" class="w-full p-3 border rounded-xl bg-gray-50"></div>
    <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Confirmer le mot de passe</label><input type="password" name="password_confirmation" required autocomplete="new-password" class="w-full p-3 border rounded-xl bg-gray-50"></div>
    <div class="flex gap-3">
        <a href="{{ route('admin.admins.index') }}" class="px-6 py-4 rounded-xl bg-gray-100 text-gray-500 font-bold text-xs uppercase">Annuler</a>
        <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl uppercase text-xs tracking-widest">Créer l'administrateur</button>
    </div>
</form>
@endsection
