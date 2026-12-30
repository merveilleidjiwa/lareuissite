@php use App\Support\StatutCommande as S; $f = fn ($n) => number_format($n, 0, '.', ' ').' F'; @endphp
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><style>
@page{margin:24px}
body{font-family:'DejaVu Sans',sans-serif;font-size:11px;color:#222;margin:0}
table{width:100%;border-collapse:collapse}
.tete{background:#27ae60;color:#fff;padding:12px;border-bottom:5px solid #F9A825}
td{padding:6px 0;border-bottom:1px dashed #ddd;vertical-align:top}
td.p{text-align:right;white-space:nowrap;font-weight:bold}
small{color:#777}
.total td{border:0;font-size:15px;font-weight:bold;color:#27ae60}
.code{margin-top:14px;border:2px dashed #27ae60;background:#f4fbf7;padding:10px;text-align:center}
.code b{font-size:24px;letter-spacing:8px;color:#27ae60}
</style></head><body>
<div class="tete"><strong style="font-size:15px">La Réussite Agronomique</strong><br>+229 01 67 42 43 73</div>
<p><strong>Facture — commande #{{ $c->id }}</strong><br>
<small>{{ $c->created_at->format('d/m/Y H:i') }} · {{ $c->user?->prenom }} {{ $c->user?->nom }} · {{ $c->user?->telephone }}<br>Livraison : {{ $c->shipping_address }}</small></p>
<table>
@foreach(($c->details ?? []) as $item)
<tr><td>{{ $item['product']['nom'] ?? 'Article' }}<br><small>{{ $item['details'] ?? '' }}</small></td><td class="p">{{ isset($item['prix']) ? $f($item['prix']) : '' }}</td></tr>
@endforeach
<tr><td>Sous-total articles<br><small>{{ $c->paye ? 'payés en ligne' : ($c->mode_paiement === 'livraison' ? ($c->status === S::LIVREE ? 'payés à la livraison' : 'à payer à la livraison') : 'paiement en vérification') }}</small></td><td class="p">{{ $f($c->sous_total) }}</td></tr>
<tr><td>Livraison<br><small>{{ $c->status === S::LIVREE ? 'réglée au livreur' : 'en espèces au livreur' }}</small></td><td class="p">{{ $c->frais_livraison ? $f($c->frais_livraison) : 'à fixer' }}</td></tr>
<tr class="total"><td>Total</td><td class="p">{{ $f($c->sous_total + $c->frais_livraison) }}</td></tr>
</table>
<div class="code">
@if($c->status === S::LIVREE)
<strong>Commande livrée</strong>
@else
Code de réception<br><b>{{ $c->code_confirmation }}</b><br><small>Donnez-le au livreur seulement après avoir reçu votre colis.</small>
@endif
</div>
</body></html>
