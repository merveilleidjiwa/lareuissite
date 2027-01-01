@extends('admin.layouts.master')

@section('title', 'Suivi des livreurs en direct')

@push('head')
<link rel="stylesheet" href="/vendor/leaflet/leaflet.css">
@endpush

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-[24px] shadow-lg overflow-hidden">
        <div id="carte" class="isolate h-[70vh] min-h-[420px]"></div>
    </div>
    <div class="bg-white rounded-[24px] shadow-lg p-6">
        <h2 class="font-bold text-gray-800 mb-1">Courses en cours</h2>
        <p class="text-[11px] text-gray-400 mb-4">Mise à jour automatique toutes les 5 secondes. Si le GPS d'un livreur se coupe, sa dernière position reste affichée, avec l'heure de sa dernière étape et un bouton pour l'appeler.</p>
        <div id="liste" class="space-y-3"></div>
        <p id="vide" class="text-sm text-gray-400 italic py-8 text-center">Aucune course en cours.</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="/vendor/leaflet/leaflet.js"></script>
<script>
    (function () {
        const BOUTIQUE = [{{ $boutique['lat'] }}, {{ $boutique['lon'] }}];
        const carte = L.map('carte').setView(BOUTIQUE, 14);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(carte);
        const icone = (emoji, opacite) => L.divIcon({ className: '', html: '<div style="font-size:26px;line-height:1;opacity:' + opacite + ';filter:drop-shadow(0 2px 3px rgba(0,0,0,.45))">' + emoji + '</div>', iconSize: [30, 30], iconAnchor: [15, 15] });
        L.marker(BOUTIQUE, { icon: icone('🏪', 1) }).addTo(carte).bindPopup('Boutique La Réussite');

        const ETATS = {
            direct: { texte: 'En direct', classe: 'bg-green-100 text-green-700', opacite: 1 },
            faible: { texte: 'Signal faible', classe: 'bg-orange-100 text-orange-600', opacite: 0.8 },
            perdu: { texte: 'GPS coupé', classe: 'bg-red-100 text-red-600', opacite: 0.5 },
            inconnu: { texte: 'Position inconnue', classe: 'bg-gray-200 text-gray-500', opacite: 0.4 }
        };
        const objets = {};   // id livreur -> { marqueur, destination, ligne }
        let premiereFois = true;

        const echapper = (t) => String(t == null ? '' : t).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        function age(s) {
            if (s === null) return 'jamais';
            if (s < 60) return 'il y a ' + s + ' s';
            if (s < 3600) return 'il y a ' + Math.round(s / 60) + ' min';
            return 'il y a ' + Math.round(s / 3600) + ' h';
        }

        async function actualiser() {
            let donnees;
            try {
                const r = await fetch('{{ route('admin.suivi.donnees') }}', { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (r.status === 401) { location.reload(); return; }
                if (!r.ok) return;
                donnees = await r.json();
            } catch (e) { return; }

            const liste = document.getElementById('liste');
            const vus = new Set();
            let html = '';
            const points = [BOUTIQUE];

            donnees.livreurs.forEach(l => {
                vus.add(String(l.id));
                const etat = ETATS[l.etat] || ETATS.inconnu;
                const o = objets[l.id] || (objets[l.id] = {});
                if (l.lat !== null) {
                    points.push([l.lat, l.lon]);
                    if (!o.marqueur) o.marqueur = L.marker([l.lat, l.lon]).addTo(carte);
                    o.marqueur.setLatLng([l.lat, l.lon]).setIcon(icone('🛵', etat.opacite));
                    o.marqueur.bindPopup('<b>' + echapper(l.nom) + '</b><br>Course #' + l.mission.id + '<br>' + echapper(l.mission.statut) + '<br>Position ' + age(l.age));
                } else if (o.marqueur) { carte.removeLayer(o.marqueur); o.marqueur = null; }

                if (l.mission.lat !== null) {
                    if (!o.destination) o.destination = L.marker([l.mission.lat, l.mission.lon], { icon: icone('🏠', 1) }).addTo(carte);
                    if (l.lat !== null) {
                        if (o.ligne) carte.removeLayer(o.ligne);
                        o.ligne = L.polyline([[l.lat, l.lon], [l.mission.lat, l.mission.lon]], { color: '#27ae60', weight: 3, dashArray: '6 8', opacity: .7 }).addTo(carte);
                    }
                }

                const coupe = (l.etat === 'perdu' || l.etat === 'inconnu');
                html += '<div class="border rounded-2xl p-4 ' + (coupe ? 'border-red-200 bg-red-50/40' : '') + '">'
                    + '<div class="flex items-center justify-between gap-2"><p class="font-bold text-gray-800">' + echapper(l.nom) + '</p>'
                    + '<span class="text-[10px] font-bold uppercase px-3 py-1 rounded-full ' + etat.classe + '">' + etat.texte + '</span></div>'
                    + '<p class="text-xs text-gray-500 mt-1">Course #' + l.mission.id + ' · ' + echapper(l.mission.statut) + '</p>'
                    + '<p class="text-[11px] text-gray-400">' + echapper(l.mission.adresse) + '</p>'
                    + '<p class="text-[11px] text-gray-500 mt-1">Dernière étape : ' + echapper(l.etape) + '</p>'
                    + '<p class="text-[11px] ' + (coupe ? 'text-red-600 font-bold' : 'text-gray-400') + '">Position : ' + (l.lat === null ? 'jamais reçue' : age(l.age)) + '</p>'
                    + (coupe || l.etat === 'faible' ? '<a href="tel:' + echapper(l.telephone) + '" class="inline-block mt-2 bg-red-500 text-white text-[11px] font-bold uppercase px-4 py-2 rounded-lg"><i class="fas fa-phone mr-1"></i> Appeler ' + echapper(l.telephone) + '</a>' : '')
                    + '</div>';
            });

            // livreurs qui ont fini leur course : on retire leurs repères
            Object.keys(objets).forEach(id => {
                if (!vus.has(id)) {
                    ['marqueur', 'destination', 'ligne'].forEach(k => { if (objets[id][k]) carte.removeLayer(objets[id][k]); });
                    delete objets[id];
                }
            });

            liste.innerHTML = html;
            document.getElementById('vide').classList.toggle('hidden', donnees.livreurs.length > 0);
            if (premiereFois && points.length > 1) { carte.fitBounds(L.latLngBounds(points), { padding: [50, 50], maxZoom: 16 }); premiereFois = false; }
        }
        actualiser();
        setInterval(actualiser, 5000);
    })();
</script>
@endpush
