@php use App\Support\StatutCommande as S; $f = fn ($n) => number_format($n, 0, '.', ' ').' F'; @endphp
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
@php
    // Dompdf ne lit pas les polices de Google : on embarque les fichiers
    $police = fn ($fichier) => 'data:font/truetype;base64,'.base64_encode(file_get_contents(resource_path('fonts/'.$fichier.'.ttf')));
@endphp
<style>
@font-face{font-family:'Poppins';font-weight:normal;src:url({{ $police('Poppins-Regular') }}) format('truetype')}
@font-face{font-family:'Poppins';font-weight:bold;src:url({{ $police('Poppins-Bold') }}) format('truetype')}
@font-face{font-family:'Grand Hotel';font-weight:normal;src:url({{ $police('GrandHotel-Regular') }}) format('truetype')}
@font-face{font-family:'Bebas Neue';font-weight:normal;src:url({{ $police('BebasNeue-Regular') }}) format('truetype')}
@page{margin:24px}
body{font-family:'Poppins','DejaVu Sans',sans-serif;font-size:11px;color:#222;margin:0}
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
</style></head><body>
@include('client._facture_corps', ['logo' => 'data:image/jpeg;base64,'.base64_encode(file_get_contents(public_path('logo-facture.jpg')))])
</body></html>
