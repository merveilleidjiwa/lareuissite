@php use App\Support\StatutCommande as S; @endphp
<table class="entete">
    <tr>
        <td class="logo"><img src="{{ $logo }}" alt="" width="54" height="54"></td>
        <td><span class="marque">La Réussite</span><br><span class="sous">AGRONOMIQUE</span><br>+229 01 67 42 43 73</td>
        <td class="d titre">FACTURE</td>
    </tr>
</table>
<div class="bloc">
    <table>
        <tr>
            <td><small>FACTURÉ À</small><br><strong>{{ $c->user?->prenom }} {{ $c->user?->nom }}</strong><br>{{ $c->user?->telephone }}<br><small>{{ $c->shipping_address }}</small></td>
            <td class="d"><small>N°</small> <strong>{{ $c->id }}</strong><br><small>{{ $c->created_at->format('d/m/Y H:i') }}</small></td>
        </tr>
    </table>
    <table class="articles">
        <tr><th>Article</th><th class="d">Qté</th><th class="d">Prix unit.</th><th class="d">Total</th></tr>
        @foreach($c->lignes() as $l)
            <tr><td>{{ $l['nom'] }}@if($l['detail'])<br><small>{{ $l['detail'] }}</small>@endif</td><td class="d">{{ $l['qte'] }}</td><td class="d">{{ $l['unitaire'] === null ? '—' : $f($l['unitaire']) }}</td><td class="d">{{ $f($l['total']) }}</td></tr>
        @endforeach
    </table>
    <table class="total">
        <tr><td>Total articles<br><small>{{ $c->paye ? 'payés en ligne' : ($c->mode_paiement === 'livraison' ? ($c->status === S::LIVREE ? 'payés à la livraison' : 'à payer à la livraison') : 'paiement en vérification') }}</small></td><td class="d">{{ $f($c->sous_total) }}</td></tr>
    </table>
    <div class="nb"><strong>Livraison : {{ $c->frais_livraison ? $f($c->frais_livraison) : 'à fixer' }}</strong><br>NB : la livraison {{ $c->status === S::LIVREE ? 'a été réglée' : 'est à remettre' }} en espèces au livreur. Elle n'est pas comprise dans le total ci-dessus.</div>
    <div class="code">Code de réception<br><b>{{ $c->code_confirmation }}</b><br><small>{{ $c->status === S::LIVREE ? 'Commande livrée.' : 'Donnez-le au livreur seulement après avoir reçu votre colis.' }}</small></div>
    <p class="merci">Merci pour votre commande.</p>
</div>
