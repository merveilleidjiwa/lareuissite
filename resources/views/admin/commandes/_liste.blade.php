@php use App\Support\StatutCommande as S; @endphp
<div id="alertes" data-derniere="{{ $derniere }}" data-retard="{{ $enRetard->implode(',') }}"></div>
<div class="overflow-auto md:max-h-[calc(100vh-280px)]"><table class="w-full text-left text-sm">
    <thead class="sticky top-0 bg-white z-10">
        <tr class="text-gray-400 text-xs uppercase border-b">
            <th class="pb-3 pr-3">N°</th>
            <th class="pb-3 pr-3">Client</th>
            <th class="pb-3 pr-3">Adresse</th>
            <th class="pb-3 pr-3">Total</th>
            <th class="pb-3 pr-3">Statut</th>
            <th class="pb-3 pr-3">Livreur</th>
            <th class="pb-3 pr-3">Code</th>
            <th class="pb-3">Action</th>
        </tr>
    </thead>
    @forelse($commandes as $c)
        @php $sansLivreur = $c->status === S::PROPOSEE && $c->updated_at->lte(now()->subMinutes(S::DELAI_ALERTE)); @endphp
        <tbody data-id="{{ $c->id }}" data-status="{{ $c->status }}{{ $sansLivreur ? ' ⚠' : '' }}">
            <tr class="h-24 border-b align-middle {{ $c->remboursable() ? 'bg-red-100 border-l-8 border-l-red-600' : ($c->status === S::EN_ATTENTE ? 'bg-orange-50' : '') }}">
                <td class="py-2 pr-3 font-bold">#{{ $c->id }}<br><span class="text-[10px] text-gray-400 font-normal">{{ $c->created_at->format('d/m H:i') }}</span></td>
                <td class="py-2 pr-3">
                    <div class="max-w-[10rem] truncate">{{ $c->user?->prenom }} {{ $c->user?->nom }}</div>
                    <span class="text-xs text-gray-500">{{ $c->user?->telephone }}</span>
                </td>
                <td class="py-2 pr-3 text-xs">
                    <div class="max-w-[10rem] truncate" title="{{ $c->shipping_address }}">{{ $c->shipping_address }}</div>
                    @if($c->latitude && $c->longitude)
                        <a class="text-blue-600 underline" target="_blank" href="https://www.google.com/maps?q={{ $c->latitude }},{{ $c->longitude }}">Voir sur la carte</a>
                    @endif
                </td>
                <td class="py-2 pr-3 font-bold text-green-600 whitespace-nowrap">
                    {{ number_format($c->total_amount, 0, '.', ' ') }} F
                    @if($c->horsZone())<span class="text-[10px] font-bold bg-red-600 text-white px-2 py-0.5 rounded-full" title="Appeler le client">Hors zone</span>@endif
                    <br><span class="text-[10px] text-gray-400 font-normal">Art. {{ number_format($c->sous_total, 0, '.', ' ') }} · Livr. {{ $c->frais_livraison ? number_format($c->frais_livraison, 0, '.', ' ') : 'à fixer' }}</span>
                    <br>
                    @if($c->status === S::REMBOURSEE)
                        <span class="text-[10px] font-bold text-gray-500">Remboursée</span>
                    @elseif($c->status === S::ANNULEE)
                        @if($c->paye)<span class="text-[10px] font-bold text-red-600">À REMBOURSER</span>@else<span class="text-[10px] text-gray-400">Annulée</span>@endif
                    @elseif($c->paye)
                        <span class="text-[10px] text-green-600">Articles payés en ligne</span>
                    @elseif($c->paiementAVerifier())
                        <span class="text-[10px] font-bold text-red-600">Paiement à vérifier</span>
                    @elseif($c->status === S::LIVREE)
                        <span class="text-[10px] text-green-600">Articles encaissés en espèces</span>
                    @else
                        <span class="text-[10px] text-orange-500">Articles à encaisser en espèces</span>
                    @endif
                </td>
                <td class="py-2 pr-3 text-xs font-bold uppercase">{{ $c->status }}
                    @if($sansLivreur)<br><span class="text-red-600">⚠ Aucun livreur</span>@endif
                </td>
                <td class="py-2 pr-3 text-xs">{{ $c->livreur?->name ?? '—' }}</td>
                <td class="py-2 pr-3 font-mono text-xs">{{ $c->code_confirmation }}</td>
                <td class="py-2"><div class="flex items-center gap-1 whitespace-nowrap">
                    @if($c->paiementAVerifier())
                        <form method="POST" action="{{ route('admin.commandes.paiement', $c->id) }}" onsubmit="return confirm('Avez-vous vérifié ce paiement dans le tableau de bord Kkiapay ?{{ $c->transaction_id ? ' Transaction : '.$c->transaction_id : '' }}');">
                            @csrf
                            <button type="submit" class="bg-blue-600 text-white text-xs font-bold px-2 py-1.5 rounded-lg">Confirmer le paiement</button>
                        </form>
                    @endif
                    @if($c->status === S::EN_ATTENTE && !$c->paiementAVerifier())
                        <form method="POST" action="{{ route('admin.commandes.preparer', $c->id) }}" onsubmit="return confirm('Lancer la préparation ? Le client ne pourra plus annuler.');">
                            @csrf
                            <button type="submit" class="bg-orange-500 text-white text-xs font-bold px-2 py-1.5 rounded-lg">Préparation</button>
                        </form>
                    @endif
                    @if($c->lienFacture() && $c->user?->telephone)
                        @php
                            $tel = preg_replace('/\D/', '', $c->user->telephone);
                            $tel = str_starts_with($tel, '229') ? $tel : '229'.$tel;
                            $texte = "Bonjour {$c->user->prenom}, voici la facture de votre commande #{$c->id} : ".url($c->lienFacture());
                        @endphp
                        <a href="https://wa.me/{{ $tel }}?text={{ rawurlencode($texte) }}" target="_blank" rel="noopener" class="inline-block bg-[#25D366] text-white text-xs font-bold px-2 py-1.5 rounded-lg"><i class="fab fa-whatsapp mr-1"></i>Facture</a>
                    @endif
                    @if(in_array($c->status, [S::PREPARATION, S::ASSIGNEE], true))
                        <form method="POST" action="{{ route('admin.commandes.envoyer', $c->id) }}">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white text-xs font-bold px-2 py-1.5 rounded-lg"><i class="fas fa-motorcycle mr-1"></i>Envoyer aux livreurs</button>
                        </form>
                    @endif
                    @if($c->status === S::A_LA_BOUTIQUE)
                        <form method="POST" action="{{ route('admin.commandes.remis', $c->id) }}" onsubmit="return confirm('Vous avez bien donné le colis à ce livreur ?');">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white text-xs font-bold px-2 py-1.5 rounded-lg">Colis remis</button>
                        </form>
                    @endif
                    @if(in_array($c->status, [S::VERS_BOUTIQUE, S::A_LA_BOUTIQUE], true))
                        <form method="POST" action="{{ route('admin.commandes.reprendre', $c->id) }}" onsubmit="return confirm('Retirer la course à ce livreur et la proposer aux autres ?');">
                            @csrf
                            <button type="submit" class="bg-gray-600 text-white text-xs font-bold px-2 py-1.5 rounded-lg">Reprendre la course</button>
                        </form>
                    @endif
                    @if(in_array($c->status, [S::COLIS_REMIS, S::EN_LIVRAISON], true))
                        <form method="POST" action="{{ route('admin.commandes.revenu', $c->id) }}" onsubmit="return confirm('Le colis est-il revenu (ou refait) à la boutique ? La course sera retirée au livreur.');">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white text-xs font-bold px-2 py-1.5 rounded-lg">Colis revenu</button>
                        </form>
                    @endif
                    @if($c->remboursable())
                        <form method="POST" action="{{ route('admin.commandes.remboursee', $c->id) }}" onsubmit="return confirm('Rembourser {{ (int) $c->sous_total }} F au client maintenant ?');">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white text-xs font-bold px-2 py-1.5 rounded-lg">Rembourser</button>
                        </form>
                    @endif
                    <button type="button" onclick="ouvrirDetails({{ $c->id }})" class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-1.5 rounded-lg">Détails ({{ count($c->details ?? []) }})</button>
                    <template id="details-{{ $c->id }}">
                        <h3 class="font-bold mb-3">Commande #{{ $c->id }}</h3>
                        <ol class="list-decimal pl-5 space-y-2 text-sm">
                            @foreach(($c->details ?? []) as $item)
                                <li>{{ $item['product']['nom'] ?? 'Article' }} ({{ $item['details'] ?? '' }}){{ isset($item['prix']) ? ' — '.number_format($item['prix'], 0, '.', ' ').' F' : '' }}</li>
                            @endforeach
                        </ol>
                        <p class="text-xs text-gray-500 mt-3">Adresse : {{ $c->shipping_address }}</p>
                        @if($c->remboursable())
                            <form method="POST" action="{{ route('admin.commandes.remboursee', $c->id) }}" class="mt-4 border-t pt-3" onsubmit="this.confirmation.value = prompt('Avez-vous remboursé vous-même dans Kkiapay ? Tapez REMBOURSE') || ''; return this.confirmation.value !== '';">
                                @csrf
                                <input type="hidden" name="manuel" value="1"><input type="hidden" name="confirmation">
                                <button type="submit" class="text-xs underline text-gray-500">Déjà remboursé à la main dans Kkiapay</button>
                            </form>
                        @endif
                    </template>
                    </div>
                </td>
            </tr>
        </tbody>
    @empty
        <tbody><tr><td colspan="8" class="py-10 text-center text-gray-400 italic">{{ request('q') ? 'Aucune commande trouvée.' : 'Aucune commande pour l\'instant.' }}</td></tr></tbody>
    @endforelse
</table></div>
{{ $commandes->links('admin.partials.pagination') }}
