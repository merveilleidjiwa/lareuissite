@extends('admin.layouts.master')

@section('title', 'Mon profil')

@section('content')
<div class="max-w-3xl space-y-6">
    <section class="bg-white rounded-[24px] shadow-lg p-8 flex items-center gap-5 border-t-8 border-brand-green">
        <div class="w-20 h-20 rounded-full bg-[#27ae60] text-white flex items-center justify-center text-4xl font-black shrink-0">{{ strtoupper(mb_substr($admin->name, 0, 1)) }}</div>
        <div>
            <h2 class="text-2xl font-black text-gray-800">{{ $admin->name }}</h2>
            <p class="text-sm text-gray-500">{{ $admin->email }}</p>
            <p class="text-xs text-gray-400 mt-1">Administrateur depuis le {{ $admin->created_at?->format('d/m/Y') }}</p>
        </div>
    </section>

    <section class="bg-white rounded-[24px] shadow-lg p-8 space-y-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-green-600">Mes informations</h3>
        <dl class="grid md:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-[10px] font-bold text-gray-400 uppercase">Nom</dt><dd class="font-semibold text-gray-800">{{ $admin->name }}</dd></div>
            <div><dt class="text-[10px] font-bold text-gray-400 uppercase">Email</dt><dd class="font-semibold text-gray-800 break-all">{{ $admin->email }}</dd></div>
        </dl>
        <details {{ $errors->hasAny(['name', 'email', 'current_password']) ? 'open' : '' }}>
            <summary class="cursor-pointer inline-block bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-3 rounded-xl uppercase text-xs"><i class="fas fa-pen mr-2"></i>Modifier mes informations</summary>
    <form method="POST" action="{{ route('admin.profil.update') }}" autocomplete="off" class="mt-4 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid md:grid-cols-2 gap-4">
            <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nom</label><input type="text" name="name" required value="{{ old('name', $admin->name) }}" class="w-full p-3 border rounded-xl bg-gray-50"></div>
            <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Email (identifiant de connexion)</label><input type="email" name="email" required value="{{ old('email', $admin->email) }}" class="w-full p-3 border rounded-xl bg-gray-50"></div>
        </div>
        <div><label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Mot de passe actuel <span class="normal-case font-normal">(demandé seulement si vous changez l'email)</span></label><input type="password" name="current_password" autocomplete="current-password" class="w-full p-3 border rounded-xl bg-gray-50"></div>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl uppercase text-xs tracking-widest">Enregistrer</button>
    </form>
        </details>
    </section>

    <div id="zone-notif" class="bg-white rounded-[24px] shadow-lg p-8"></div>

    <details class="bg-white rounded-[24px] shadow-lg p-8" {{ $errors->hasAny(['ancien_mot_de_passe', 'password']) ? 'open' : '' }}>
    <summary class="cursor-pointer text-sm font-bold uppercase tracking-wider text-green-600"><i class="fas fa-key mr-2"></i>Changer mon mot de passe</summary>
    <form method="POST" action="{{ route('admin.profil.password') }}" class="mt-4 space-y-4">
        @csrf
        @method('PUT')
        <input type="password" name="ancien_mot_de_passe" required placeholder="Mot de passe actuel" autocomplete="current-password" class="w-full p-3 border rounded-xl bg-gray-50">
        <div class="grid md:grid-cols-2 gap-4">
            <input type="password" name="password" required placeholder="Nouveau mot de passe (8 caractères min.)" autocomplete="new-password" class="w-full p-3 border rounded-xl bg-gray-50">
            <input type="password" name="password_confirmation" required placeholder="Confirmer le nouveau" autocomplete="new-password" class="w-full p-3 border rounded-xl bg-gray-50">
        </div>
        @include('partials.deconnecter-autres')
        <button type="submit" class="w-full bg-gray-700 hover:bg-gray-800 text-white font-bold py-3 rounded-xl uppercase text-xs tracking-widest">Modifier le mot de passe</button>
    </form>
    </details>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold py-4 rounded-2xl uppercase text-xs tracking-widest"><i class="fas fa-sign-out-alt mr-2"></i> Se déconnecter</button>
    </form>
</div>
@endsection

@push('scripts')
<script>proposerNotifications(document.getElementById('zone-notif'));</script>
@endpush

