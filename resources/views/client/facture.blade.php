@php use App\Support\StatutCommande as S; $f = fn ($n) => number_format($n, 0, '.', ' ').' F'; @endphp
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Facture #{{ $c->id }} — La Réussite</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Grand+Hotel&family=Poppins:wght@400;700&display=swap">
<style>
*{box-sizing:border-box;margin:0;padding:0;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{font-family:'Poppins',sans-serif;background:#eef5f0;color:#222;padding:12px;font-size:14px}
.f{max-width:560px;margin:0 auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 30px rgba(0,0,0,.12)}
table{width:100%;border-collapse:collapse}
td,th{vertical-align:top;text-align:left;padding:7px 4px}
.d{text-align:right;white-space:nowrap}
small{color:#666}
.entete{background:#27ae60;color:#fff;border-bottom:6px solid #F9A825}
.entete td{padding:16px;vertical-align:middle}
.entete .logo{width:58px;padding-right:0}
.logo img{border-radius:50%}
.marque{font-family:'Grand Hotel',cursive;font-size:2em;font-weight:normal;line-height:1}
.sous{color:#F9A825;font-weight:bold;font-size:.75em;letter-spacing:3px}
.titre{font-family:'Bebas Neue',sans-serif;font-size:2.4em;font-weight:normal;letter-spacing:2px}
.bloc{padding:14px}
.articles{margin-top:10px}
.articles th{background:#27ae60;color:#fff;font-size:.85em}
.articles td{border-bottom:1px solid #ddd}
.total{margin-top:10px;background:#e9f7ef;font-weight:bold;font-size:1.15em}
.nb{margin-top:10px;border-left:5px solid #F9A825;background:#fff7e6;padding:10px}
.code{margin-top:12px;border:2px dashed #27ae60;padding:10px;text-align:center}
.code b{font-size:2em;letter-spacing:6px;color:#27ae60}
.merci{text-align:center;color:#666;margin-top:12px}
.pdf{display:block;max-width:560px;margin:12px auto;background:#333;color:#fff;border-radius:12px;padding:14px;font-weight:700;text-align:center;text-decoration:none}
@media print{body{background:#fff;padding:0}.f{box-shadow:none}.pdf{display:none}}
</style></head><body>
<div class="f">@include('client._facture_corps', ['logo' => '/logo-facture.jpg'])</div>
<a class="pdf" href="{{ $c->lienPdf() }}">⬇️ Télécharger le PDF</a>
</body></html>
