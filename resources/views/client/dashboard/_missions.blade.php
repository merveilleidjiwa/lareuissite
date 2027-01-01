@php use App\Support\StatutCommande as S; use App\Support\TarifLivraison as T; @endphp
{{-- Rémunération : les frais de livraison appartiennent au livreur --}}
<div class="bg-gray-800/70 border border-gray-700 rounded-[26px] p-5">
    <p class="text-[10px] text-gray-400 uppercase font-bold mb-3"><i class="fas fa-wallet mr-1"></i> Mes gains (frais de livraison encaissés)</p>
    <div class="grid grid-cols-3 gap-3 text-center">
        <div><p class="text-lg font-black text-[#27ae60]">{{ number_format($gains['aujourdhui'], 0, '.', ' ') }} F</p><p class="text-[10px] text-gray-500 uppercase">Aujourd'hui</p></div>
        <div><p class="text-lg font-black text-[#27ae60]">{{ number_format($gains['semaine'], 0, '.', ' ') }} F</p><p class="text-[10px] text-gray-500 uppercase">7 jours</p></div>
        <div><p class="text-lg font-black text-[#27ae60]">{{ number_format($gains['total'], 0, '.', ' ') }} F</p><p class="text-[10px] text-gray-500 uppercase">Total · {{ $gains['nombre'] }} course(s)</p></div>
    </div>
</div>

@foreach($offres as $o)
    <div class="bg-gray-800 p-6 rounded-[30px] border-l-4 border-orange-400 shadow-2xl" data-id="{{ $o->id }}" data-status="{{ $o->status }}">
        <p class="text-[10px] text-orange-400 uppercase font-bold">Nouvelle course #{{ $o->id }} — premier arrivé, premier servi</p>
        <h2 class="text-base font-black text-white break-words mt-1">{{ $o->shipping_address }}</h2>
        <p class="text-sm text-gray-300 mt-1">Votre gain : <b class="text-[#27ae60]">{{ $o->frais_livraison ? number_format($o->frais_livraison, 0, '.', ' ').' F' : 'à fixer sur place' }}</b></p>
        <form method="POST" action="{{ route('livreur.accepter', $o->id) }}" class="mt-4">
            @csrf
            <button type="submit" class="w-full bg-[#27ae60] py-4 rounded-2xl font-black uppercase text-sm shadow-lg">Accepter</button>
        </form>
    </div>
@endforeach

@forelse($missions as $m)
    <div class="bg-gray-800 p-6 rounded-[30px] border-l-4 border-[#27ae60] shadow-2xl" data-id="{{ $m->id }}" data-status="{{ $m->status }}">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start mb-4 gap-4">
            <div class="min-w-0 break-words">
                <p class="text-[10px] text-gray-500 uppercase font-bold">Course #{{ $m->id }}</p>
                <h2 class="text-lg font-black uppercase text-white">{{ $m->shipping_address }}</h2>
                @if($m->latitude && $m->longitude)
                    <a target="_blank" href="https://www.google.com/maps?q={{ $m->latitude }},{{ $m->longitude }}" class="text-xs text-blue-400 underline"><i class="fas fa-map-marker-alt mr-1"></i> Ouvrir dans Google Maps</a>
                @endif
                <p class="text-xs text-gray-400 mt-1"><i class="fas fa-phone mr-1"></i> {{ $m->user?->prenom }} — <a href="tel:{{ $m->user?->telephone }}" class="underline">{{ $m->user?->telephone }}</a></p>
            </div>
            <div class="sm:text-right sm:max-w-[45%] bg-black/20 sm:bg-transparent rounded-2xl p-3 sm:p-0">
                <p class="text-[10px] text-gray-400 italic">À encaisser auprès du client</p>
                @if(!$m->frais_livraison)
                    <p class="text-sm font-black text-orange-400">Fixez le prix de la livraison sur place</p>
                    @if($m->mode_paiement === 'livraison')
                        <p class="text-[10px] text-gray-500">+ {{ number_format($m->sous_total, 0, '.', ' ') }} F d'articles à reverser à la boutique</p>
                    @endif
                @elseif($m->mode_paiement === 'livraison')
                    <p class="text-xl font-black text-[#27ae60]">{{ number_format($m->total_amount, 0, '.', ' ') }} F</p>
                    <p class="text-[10px] text-gray-500">dont {{ number_format($m->frais_livraison, 0, '.', ' ') }} F pour vous · {{ number_format($m->sous_total, 0, '.', ' ') }} F à reverser à la boutique</p>
                @else
                    <p class="text-xl font-black text-[#27ae60]">{{ number_format($m->frais_livraison, 0, '.', ' ') }} F</p>
                    <p class="text-[10px] text-green-400">= votre rémunération · articles déjà payés en ligne</p>
                @endif
            </div>
        </div>

        <div class="bg-black/20 rounded-2xl px-4 py-2 mb-4 text-[11px] font-bold uppercase text-[#27ae60]">
            @if($m->status === S::VERS_BOUTIQUE) Étape 1/3 · En route vers la boutique
            @elseif($m->status === S::A_LA_BOUTIQUE) Étape 2/3 · À la boutique — récupérez la commande
            @elseif($m->status === S::COLIS_REMIS) Étape 2/3 · Colis remis — vous pouvez partir
            @else Étape 3/3 · En route vers le client
            @endif
        </div>

        <div class="mb-4">
                <div class="carte-mission rounded-2xl overflow-hidden border border-gray-700 h-56 bg-gray-900" data-id="{{ $m->id }}" data-statut="{{ $m->status }}"
                     data-boutique-lat="{{ T::BOUTIQUE_LAT }}" data-boutique-lon="{{ T::BOUTIQUE_LON }}"
                     @if($m->latitude && $m->longitude) data-client-lat="{{ $m->latitude }}" data-client-lon="{{ $m->longitude }}" @endif></div>
                <div class="flex items-center justify-between gap-2 mt-2">
                    <p class="info-trajet text-[11px] text-gray-400"></p>
                    @if(!in_array($m->status, [S::A_LA_BOUTIQUE, S::COLIS_REMIS], true))
                        <button type="button" class="btn-itineraire shrink-0 text-[10px] font-bold uppercase text-blue-400 underline" data-id="{{ $m->id }}">↻ Recalculer</button>
                    @endif
                </div>
            </div>

        @if($m->status === S::VERS_BOUTIQUE)
            <form method="POST" action="{{ route('livreur.boutique', $m->id) }}">
                @csrf
                <button type="submit" class="w-full bg-[#27ae60] py-4 rounded-2xl font-black uppercase text-sm shadow-lg"><i class="fas fa-store mr-2"></i> Je suis arrivé à la boutique</button>
            </form>
        @elseif($m->status === S::A_LA_BOUTIQUE)
            <p class="text-center text-sm text-orange-400 font-bold py-3">En attente : la boutique doit confirmer la remise du colis.</p>
        @elseif($m->status === S::COLIS_REMIS)
            <form method="POST" action="{{ route('livreur.recue', $m->id) }}">
                @csrf
                <button type="submit" class="w-full bg-[#27ae60] py-4 rounded-2xl font-black uppercase text-sm shadow-lg"><i class="fas fa-box mr-2"></i> Commande reçue — partir chez le client</button>
            </form>
        @else
            <form method="POST" action="{{ route('livreur.finaliser', $m->id) }}" class="space-y-3">
                @csrf
                <input type="text" name="code" inputmode="numeric" maxlength="6" required autocomplete="off" placeholder="Code donné par le client (6 chiffres)" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 text-white text-sm text-center tracking-widest">
                <button type="submit" class="w-full bg-[#27ae60] py-4 rounded-2xl font-black uppercase tracking-widest text-sm shadow-lg"><i class="fas fa-check-circle mr-2"></i> Terminer la livraison</button>
            </form>
        @endif
    </div>
@empty
    @if($offres->isEmpty())
    <div class="text-center py-16 opacity-30">
        <i class="fas fa-motorcycle text-6xl mb-4"></i>
        <p class="uppercase font-bold text-xs tracking-widest">Aucune mission en cours</p>
    </div>
    @endif
@endforelse

@if($gains['dernieres']->count())
    <div class="bg-gray-800/50 border border-gray-700 rounded-[26px] p-5">
        <p class="text-[10px] text-gray-400 uppercase font-bold mb-3">Dernières courses terminées</p>
        <ul class="divide-y divide-gray-700 text-sm">
            @foreach($gains['dernieres'] as $d)
                <li class="flex justify-between py-2"><span class="text-gray-400">Course #{{ $d->id }} · {{ $d->livree_at?->format('d/m H:i') }}</span><b class="text-[#27ae60]">+ {{ number_format($d->frais_livraison, 0, '.', ' ') }} F</b></li>
            @endforeach
        </ul>
    </div>
@endif
