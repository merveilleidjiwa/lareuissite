@php use App\Support\StatutCommande as S; $f = fn ($n) => number_format($n, 0, '.', ' ').' F'; @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Facture #{{ $c->id }} — La Réussite</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{font-family:system-ui,sans-serif;background:#eef5f0;color:#222;padding:12px;font-size:14px}
.f{max-width:420px;margin:0 auto;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 30px rgba(0,0,0,.12)}
header{background:#27ae60;color:#fff;padding:16px;display:flex;gap:12px;align-items:center;border-bottom:6px solid #F9A825}
header img{width:52px;height:52px;border-radius:50%;background:#fff}
section{padding:14px 16px}
table{width:100%;border-collapse:collapse}
td{padding:7px 0;border-bottom:1px dashed #ddd;vertical-align:top}
td:last-child{text-align:right;white-space:nowrap;padding-left:8px;font-weight:600}
small{color:#777}
.total td{border:0;font-size:18px;font-weight:800;color:#27ae60}
.code{margin:0 16px 16px;border:2px dashed #27ae60;border-radius:14px;padding:12px;text-align:center;background:#f4fbf7}
.code b{display:block;font-size:30px;letter-spacing:.3em;color:#27ae60}
button{display:block;width:100%;max-width:420px;margin:12px auto;background:#333;color:#fff;border:0;border-radius:12px;padding:14px;font-weight:700}
@media print{body{background:#fff;padding:0}.f{box-shadow:none}button{display:none}}
</style>
</head>
<body>
<div class="f">
    <header>
        <img src="/logo-reussite.png" alt="">
        <div><strong style="font-size:18px">La Réussite Agronomique</strong><br>+229 01 67 42 43 73</div>
    </header>
    <section>
        <strong>Facture — commande #{{ $c->id }}</strong><br>
        <small>{{ $c->created_at->format('d/m/Y H:i') }} · {{ $c->user?->prenom }} {{ $c->user?->nom }} · {{ $c->user?->telephone }}</small><br>
        <small>Livraison : {{ $c->shipping_address }}</small>
    </section>
    <section>
        <table>
            @foreach(($c->details ?? []) as $item)
                <tr><td>{{ $item['product']['nom'] ?? 'Article' }}<br><small>{{ $item['details'] ?? '' }}</small></td><td>{{ isset($item['prix']) ? $f($item['prix']) : '' }}</td></tr>
            @endforeach
            <tr><td>Sous-total articles<br><small>{{ $c->paye ? 'payés en ligne' : ($c->mode_paiement === 'livraison' ? ($c->status === S::LIVREE ? 'payés à la livraison' : 'à payer à la livraison') : 'paiement en vérification') }}</small></td><td>{{ $f($c->sous_total) }}</td></tr>
            <tr><td>Livraison<br><small>{{ $c->status === S::LIVREE ? 'réglée au livreur' : 'en espèces au livreur' }}</small></td><td>{{ $c->frais_livraison ? $f($c->frais_livraison) : 'à fixer' }}</td></tr>
            <tr class="total"><td>Total</td><td>{{ $f($c->sous_total + $c->frais_livraison) }}</td></tr>
        </table>
    </section>
    @if($c->status === S::LIVREE)
        <div class="code"><strong>Commande livrée ✅</strong></div>
    @elseif($c->status !== S::ANNULEE)
        <div class="code">Code de réception<b>{{ $c->code_confirmation }}</b><small>Donnez-le au livreur <strong>seulement après</strong> avoir reçu votre colis.</small></div>
    @endif
</div>
<a href="{{ $c->lienPdf() }}" style="display:block;max-width:420px;margin:12px auto;background:#333;color:#fff;border-radius:12px;padding:14px;font-weight:700;text-align:center;text-decoration:none">⬇️ Télécharger le PDF</a>
</body>
</html>
