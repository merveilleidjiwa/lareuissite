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
                <p class="text-gray-600"><i class="fas fa-envelope text-[#27ae60] mr-2"></i>{{ $user->email }}</p>
                <p class="text-gray-600"><i class="fab fa-whatsapp text-[#27ae60] mr-2"></i>{{ $user->telephone }}</p>
                <p class="text-gray-400 col-span-2 text-xs italic">Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold uppercase"><i class="fas fa-sign-out-alt mr-1"></i> Déconnexion</button>
        </form>
    </div>

    <h2 class="text-xl font-black uppercase text-gray-800 mt-12 mb-4"><i class="fas fa-receipt text-[#27ae60] mr-2"></i> Mes commandes</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl text-sm font-bold mb-4">{{ session('success') }}</div>
    @endif
    @if(session('erreur'))
        <div class="bg-red-100 text-red-700 p-3 rounded-xl text-sm font-bold mb-4">{{ session('erreur') }}</div>
    @endif
    <div id="commandes-zone">
        @include('client.dashboard._commandes')
    </div>
</div>
@endsection

@push('scripts')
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
