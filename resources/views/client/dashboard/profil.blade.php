@extends('layouts.site')

@section('title', 'Mon Profil - La Réussite')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">

    <div class="bg-white rounded-[30px] shadow-lg p-8 flex flex-col md:flex-row items-center gap-8 border-t-8 border-[#27ae60]">
        <div class="w-28 h-28 bg-[#27ae60] text-white rounded-full flex items-center justify-center font-black text-5xl shadow-inner flex-shrink-0">
            {{ strtoupper(substr($user->prenom, 0, 1)) }}
        </div>
        <div class="flex-grow text-center md:text-left space-y-3">
            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Mon espace personnel</p>
            <h1 class="text-3xl font-extrabold text-gray-900">{{ $user->prenom }} {{ $user->nom }}</h1>
            <div class="grid md:grid-cols-2 gap-3 pt-3 border-t border-gray-100 text-sm">
                <p class="text-gray-600 break-all"><i class="fas fa-envelope text-[#27ae60] mr-2"></i>{{ $user->email }}</p>
                <p class="text-gray-600"><i class="fab fa-whatsapp text-[#27ae60] mr-2"></i>{{ $user->telephone }}</p>
                <p class="text-gray-400 md:col-span-2 text-xs italic">Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl text-sm font-bold mt-4">{{ session('success') }}</div>
    @endif
    @if(session('erreur'))
        <div class="bg-red-100 text-red-700 p-3 rounded-xl text-sm font-bold mt-4">{{ session('erreur') }}</div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-xl text-sm font-bold mt-4">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif

    <div id="zone-notif" class="bg-white rounded-2xl shadow p-5 mt-4"></div>

    <details class="bg-white rounded-2xl shadow p-5 mt-4" {{ $errors->hasAny(['prenom', 'nom', 'email', 'telephone', 'current_password']) ? 'open' : '' }}>
        <summary class="cursor-pointer text-sm font-black uppercase text-[#27ae60]"><i class="fas fa-pen mr-2"></i>Modifier mes informations</summary>
        <form method="POST" action="{{ route('profil.update') }}" class="grid md:grid-cols-2 gap-3 mt-4">
            @csrf
            @method('PUT')
            <input type="text" name="prenom" required placeholder="Prénom" aria-label="Prénom" value="{{ old('prenom', $user->prenom) }}" class="w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            <input type="text" name="nom" required placeholder="Nom" aria-label="Nom" value="{{ old('nom', $user->nom) }}" class="w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            <input type="email" name="email" required placeholder="Email" aria-label="Email" value="{{ old('email', $user->email) }}" class="w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            <input type="text" name="telephone" required placeholder="Téléphone" aria-label="Téléphone" value="{{ old('telephone', $user->telephone) }}" class="w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            <input type="password" name="current_password" placeholder="Mot de passe actuel (seulement si l'email change)" autocomplete="current-password" class="md:col-span-2 w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            <button type="submit" class="md:col-span-2 bg-[#27ae60] text-white py-3 rounded-xl font-bold uppercase text-xs">Enregistrer</button>
        </form>
    </details>

    <details class="bg-white rounded-2xl shadow p-5 mt-4" {{ $errors->hasAny(['ancien_mot_de_passe', 'password']) ? 'open' : '' }}>
        <summary class="cursor-pointer text-sm font-black uppercase text-[#27ae60]"><i class="fas fa-key mr-2"></i>Changer mon mot de passe</summary>
        <form method="POST" action="{{ route('profil.password') }}" class="grid gap-3 mt-4">
            @csrf
            @method('PUT')
            <input type="password" name="ancien_mot_de_passe" required placeholder="Mot de passe actuel" aria-label="Mot de passe actuel" class="w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            <input type="password" name="password" required placeholder="Nouveau mot de passe (6 caractères min.)" aria-label="Nouveau mot de passe (6 caractères min.)" class="w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            <input type="password" name="password_confirmation" required placeholder="Confirmer le nouveau" aria-label="Confirmer le nouveau" class="w-full p-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">
            @include('partials.deconnecter-autres')
            <button type="submit" class="bg-gray-700 text-white py-3 rounded-xl font-bold uppercase text-xs">Modifier le mot de passe</button>
        </form>
    </details>

    <h2 id="commandes" class="text-xl font-black uppercase text-gray-800 mt-12 mb-4"><i class="fas fa-receipt text-[#27ae60] mr-2"></i> Mes commandes</h2>

    <div id="commandes-zone">
        @include('client.dashboard._commandes')
    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-12">
        @csrf
        <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold py-4 rounded-2xl uppercase text-xs tracking-widest"><i class="fas fa-sign-out-alt mr-2"></i> Se déconnecter</button>
    </form>
</div>
@endsection

@push('scripts')
<script>if (window.proposerNotifications) window.proposerNotifications(document.getElementById('zone-notif'));</script>
<script>
    // Mise à jour automatique de la liste : statut, code de livraison, annulation
    (function () {
        const zone = document.getElementById('commandes-zone');
        let connus = {};
        zone.querySelectorAll('[data-id]').forEach(e => connus[e.dataset.id] = e.dataset.status);
        setInterval(async () => {
            try {
                const r = await fetch('{{ route('profil.commandes') }}', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!r.ok) return;
                const tmp = document.createElement('div'); tmp.innerHTML = await r.text();
                let changement = false, message = '';
                tmp.querySelectorAll('[data-id]').forEach(e => {
                    if (connus[e.dataset.id] !== e.dataset.status) {
                        changement = true;
                        if (connus[e.dataset.id] !== undefined) message = 'Commande #' + e.dataset.id + ' : ' + e.querySelector('.font-black.uppercase').textContent.trim();
                        connus[e.dataset.id] = e.dataset.status;
                    }
                });
                if (changement) {
                    zone.innerHTML = tmp.innerHTML;
                    if (message) notifier(message, { type: 'info' });
                }
            } catch (e) {}
        }, 5000);
    })();
</script>
@endpush
