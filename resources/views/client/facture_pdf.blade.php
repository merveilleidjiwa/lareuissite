@php use App\Support\StatutCommande as S; $f = fn ($n) => number_format($n, 0, '.', ' ').' F'; @endphp
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<style>
@page{margin:24px}
body{font-family:'DejaVu Sans',sans-serif;font-size:11px;color:#222;margin:0}
table{width:100%;border-collapse:collapse}
td,th{vertical-align:top;text-align:left;padding:7px 4px}
.d{text-align:right;white-space:nowrap}
small{color:#666}
.entete{background:#27ae60;color:#fff;border-bottom:6px solid #F9A825}
.entete td{padding:16px;vertical-align:middle}
.marque{font-size:1.15em}
.titre{font-size:1.7em;font-weight:bold;letter-spacing:2px}
.bloc{padding:14px}
.articles{margin-top:10px}
.articles th{background:#27ae60;color:#fff;font-size:.85em}
.articles td{border-bottom:1px solid #ddd}
.total{margin-top:10px;background:#e9f7ef;font-weight:bold;font-size:1.15em}
.nb{margin-top:10px;border-left:5px solid #F9A825;background:#fff7e6;padding:10px}
.code{margin-top:12px;border:2px dashed #27ae60;padding:10px;text-align:center}
.code b{font-size:2em;letter-spacing:6px;color:#27ae60}
.merci{text-align:center;color:#666;margin-top:12px}
</style></head><body>
@include('client._facture_corps')
</body></html>
