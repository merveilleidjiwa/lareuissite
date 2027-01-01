@php use App\Support\StatutCommande as S; @endphp
@forelse($commandes as $c)
    @php
        $bordure = $c->status === S::LIVREE ? 'border-[#27ae60]' : (in_array($c->status, [S::ANNULEE, S::REMBOURSEE], true) ? 'border-red-400' : 'border-[#F9A825]');
        $couleur = $c->status === S::LIVREE ? 'text-[#27ae60]' : (in_array($c->status, [S::ANNULEE, S::REMBOURSEE], true) ? 'text-red-500' : 'text-[#F9A825]');
        $especes = $c->mode_paiement === 'livraison';
        $paiement = $especes
            ? ($c->status === S::LIVREE ? 'payé en espèces à la livraison' : 'à payer en espèces à la livraison')
            : ($c->paye ? 'articles payés en ligne' : 'paiement en ligne en cours de vérification');
    @endphp
    <div class="bg-white rounded-2xl shadow p-5 mb-4 border-l-4 {{ $bordure }}" data-id="{{ $c->id }}" data-status="{{ $c->status }}">
        <div class="flex justify-between items-center flex-wrap gap-2">
            <p class="font-bold">Commande #{{ $c->id }} <span class="text-xs text-gray-400 font-normal">— {{ $c->created_at->format('d/m/Y H:i') }}</span></p>
            <p class="text-xs font-black uppercase {{ $couleur }}">{{ S::libelleClient($c->status) }}</p>
        </div>
        <p class="text-sm text-gray-600 mt-1">Total : <b>{{ number_format($c->total_amount, 0, '.', ' ') }} F</b> — articles {{ number_format($c->sous_total, 0, '.', ' ') }} F ({{ $paiement }})</p>
        @if(!$especes && !in_array($c->status, [S::ANNULEE, S::REMBOURSEE], true))
            <p class="text-xs text-gray-500">Livraison {{ $c->frais_livraison ? number_format($c->frais_livraison, 0, '.', ' ').' F' : '(prix fixé par le livreur)' }} : {{ $c->status === S::LIVREE ? 'réglée au livreur' : 'à remettre en espèces au livreur' }}</p>
        @endif
        @if(S::codeVisible($c->status))
            <p class="mt-3 text-sm bg-green-50 border border-green-200 rounded-xl p-3">Code à donner au livreur à la réception : <b class="tracking-widest text-lg">{{ $c->code_confirmation }}</b></p>
        @endif
        @if($c->lienFacture())
            <div class="flex gap-2 mt-3">
                <a href="{{ $c->lienFacture() }}" target="_blank" class="inline-block bg-[#27ae60] text-white text-xs font-bold uppercase px-4 py-2 rounded-xl"><i class="fas fa-file-invoice mr-1"></i> Facture</a>
                <a href="{{ $c->lienPdf() }}" aria-label="Télécharger la facture" title="Télécharger" class="w-10 h-10 flex items-center justify-center bg-gray-800 text-white rounded-xl"><i class="fas fa-download"></i></a>
            </div>
        @endif
        @if($c->status === S::ANNULEE && $c->paye)
            <p class="mt-2 text-xs">Pour être remboursé, faites votre réclamation depuis la page <a href="{{ url('contact') }}" class="underline font-bold">Contact</a>.</p>
        @endif
        @if(in_array($c->status, S::ANNULABLE, true))
            <form method="POST" action="{{ route('commande.annuler', $c->id) }}" class="mt-3" onsubmit="return confirm('Annuler cette commande ?');">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold uppercase"><i class="fas fa-times-circle mr-1"></i> Annuler la commande</button>
            </form>
        @endif
    </div>
@empty
    <p class="text-gray-400 italic text-sm">Vous n'avez pas encore passé de commande.</p>
@endforelse
