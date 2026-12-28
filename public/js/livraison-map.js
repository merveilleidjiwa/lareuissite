/* Cartes de course du livreur : Leaflet + OpenStreetMap, itinéraire OSRM (repli : ligne droite),
   envoi de la position GPS toutes les ~10 s, et repli si le signal se coupe. */
(function () {
    const cartes = {};          // id de mission -> { map, livreur, route, ligne }
    let derniere = null;        // dernière position connue { lat, lon, precision, t }
    let suiviGps = null;
    let gpsPrecis = true;
    let dernierEnvoi = 0;

    const icone = (emoji) => L.divIcon({
        className: '',
        html: '<div style="font-size:26px;line-height:1;filter:drop-shadow(0 2px 3px rgba(0,0,0,.45))">' + emoji + '</div>',
        iconSize: [30, 30], iconAnchor: [15, 15]
    });

    function xsrf() {
        return decodeURIComponent(((document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN=')) || '').split('=').slice(1).join('=')) || '');
    }

    function barre(texte, type) {
        const b = document.getElementById('gps-barre');
        if (!b) return;
        b.classList.remove('hidden', 'bg-green-500/20', 'text-green-300', 'bg-red-500/20', 'text-red-300', 'bg-orange-500/20', 'text-orange-300');
        b.classList.add(...(type === 'ok' ? ['bg-green-500/20', 'text-green-300'] : type === 'erreur' ? ['bg-red-500/20', 'text-red-300'] : ['bg-orange-500/20', 'text-orange-300']));
        b.querySelector('[data-texte]').textContent = texte;
    }

    function km(a, b) {
        const R = 6371, rad = Math.PI / 180;
        const dLat = (b.lat - a.lat) * rad, dLon = (b.lon - a.lon) * rad;
        const x = Math.sin(dLat / 2) ** 2 + Math.cos(a.lat * rad) * Math.cos(b.lat * rad) * Math.sin(dLon / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(x), Math.sqrt(1 - x));
    }

    function envoyer(force) {
        if (!derniere) return;
        const maintenant = Date.now();
        if (!force && maintenant - dernierEnvoi < 10000) return;
        dernierEnvoi = maintenant;
        fetch('/livreur/position', {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-XSRF-TOKEN': xsrf() },
            body: JSON.stringify({ lat: derniere.lat, lon: derniere.lon, precision: derniere.precision })
        }).catch(() => {});
    }

    function positionRecue(pos) {
        derniere = { lat: pos.coords.latitude, lon: pos.coords.longitude, precision: Math.round(pos.coords.accuracy || 0), t: Date.now() };
        barre('GPS actif — votre position est partagée avec la boutique.', 'ok');
        Object.values(cartes).forEach(c => { majLivreur(c); if (!c.routeFaite) tracer(c); });
        envoyer(false);
    }

    function erreurGps(err) {
        // GPS précis indisponible (ordinateur, intérieur…) : on retente avec la position approximative du réseau
        if (err && err.code !== 1 && gpsPrecis) {
            gpsPrecis = false;
            navigator.geolocation.clearWatch(suiviGps);
            suiviGps = null;
            demarrerGps();
            return;
        }
        barre(err && err.code === 1
            ? 'Localisation refusée : autorisez-la dans votre navigateur. La course continue avec les boutons.'
            : 'Signal GPS indisponible. La course continue avec les boutons ; la boutique peut vous appeler.', 'erreur');
    }

    function demarrerGps() {
        if (suiviGps !== null) return;
        if (!navigator.geolocation) { barre('Ce téléphone ne permet pas la géolocalisation. Utilisez les boutons de la course.', 'erreur'); return; }
        barre('Recherche du signal GPS…', 'attente');
        suiviGps = navigator.geolocation.watchPosition(positionRecue, erreurGps, gpsPrecis
            ? { enableHighAccuracy: true, maximumAge: 5000, timeout: 20000 }
            : { enableHighAccuracy: false, maximumAge: 15000, timeout: 30000 });
    }

    // Repli : si aucune position depuis 30 s, on le dit et on propose d'envoyer la dernière connue
    setInterval(() => {
        if (suiviGps === null || !derniere) return;
        const age = Math.round((Date.now() - derniere.t) / 1000);
        if (age > 30) barre('Signal GPS perdu depuis ' + (age < 120 ? age + ' s' : Math.round(age / 60) + ' min') + '. La boutique voit votre dernière position connue et peut vous appeler. Continuez avec les boutons.', 'attente');
    }, 5000);

    function majLivreur(c) {
        if (!derniere) return;
        if (!c.livreur) c.livreur = L.marker([derniere.lat, derniere.lon], { icon: icone('🛵'), zIndexOffset: 1000 }).addTo(c.map);
        else c.livreur.setLatLng([derniere.lat, derniere.lon]);
    }

    async function tracer(c) {
        const el = c.el, statut = el.dataset.statut;
        const boutique = { lat: parseFloat(el.dataset.boutiqueLat), lon: parseFloat(el.dataset.boutiqueLon) };
        const client = el.dataset.clientLat ? { lat: parseFloat(el.dataset.clientLat), lon: parseFloat(el.dataset.clientLon) } : null;
        const info = el.parentElement.querySelector('.info-trajet');

        let depuis = null, vers = null;
        if (statut === 'Livreur en route vers la boutique') { depuis = derniere; vers = boutique; }
        else if (statut === 'En cours de livraison') { depuis = derniere || boutique; vers = client; }
        if (!vers) {
            if (statut === 'En cours de livraison' && info) info.textContent = 'Position du client non partagée : appelez-le pour vous localiser.';
            if (statut === 'Livreur à la boutique' && info) info.textContent = 'Récupérez la commande, puis appuyez sur « Commande reçue ».';
            return;
        }
        if (!depuis) { if (info) info.textContent = 'En attente du signal GPS pour tracer l\'itinéraire…'; return; }

        c.routeFaite = true;
        let coords, distance, duree, approx = false;
        const cle = 'route:' + el.dataset.id + ':' + statut;
        try {
            const cache = sessionStorage.getItem(cle);
            if (cache) { ({ coords, distance, duree, approx } = JSON.parse(cache)); }
            else {
                const url = 'https://router.project-osrm.org/route/v1/driving/' + depuis.lon + ',' + depuis.lat + ';' + vers.lon + ',' + vers.lat + '?overview=full&geometries=geojson';
                const ctrl = new AbortController(); const t = setTimeout(() => ctrl.abort(), 8000);
                const r = await fetch(url, { signal: ctrl.signal }); clearTimeout(t);
                const j = await r.json();
                if (j.code !== 'Ok' || !j.routes || !j.routes[0]) throw new Error('route');
                coords = j.routes[0].geometry.coordinates.map(p => [p[1], p[0]]);
                distance = j.routes[0].distance; duree = j.routes[0].duration;
                sessionStorage.setItem(cle, JSON.stringify({ coords, distance, duree, approx: false }));
            }
        } catch (e) {
            // Service d'itinéraire indisponible : ligne droite
            coords = [[depuis.lat, depuis.lon], [vers.lat, vers.lon]];
            distance = km(depuis, vers) * 1000; duree = null; approx = true;
        }
        if (c.ligne) c.map.removeLayer(c.ligne);
        c.ligne = L.polyline(coords, { color: '#27ae60', weight: 5, opacity: .9, dashArray: approx ? '8 10' : null }).addTo(c.map);
        c.map.fitBounds(c.ligne.getBounds(), { padding: [30, 30] });
        if (info) info.textContent = approx
            ? 'Itinéraire approximatif (à vol d\'oiseau) : environ ' + (distance / 1000).toFixed(1) + ' km.'
            : (distance / 1000).toFixed(1) + ' km — environ ' + Math.max(1, Math.round(duree / 60)) + ' min.';
    }

    function creer(el) {
        const map = L.map(el, { zoomControl: true, attributionControl: true });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(map);
        const boutique = [parseFloat(el.dataset.boutiqueLat), parseFloat(el.dataset.boutiqueLon)];
        L.marker(boutique, { icon: icone('🏪') }).addTo(map).bindPopup('Boutique La Réussite');
        const points = [boutique];
        if (el.dataset.clientLat) {
            const cl = [parseFloat(el.dataset.clientLat), parseFloat(el.dataset.clientLon)];
            L.marker(cl, { icon: icone('🏠') }).addTo(map).bindPopup('Client');
            points.push(cl);
        }
        map.fitBounds(L.latLngBounds(points), { padding: [40, 40], maxZoom: 16 });
        const c = { el, map, livreur: null, ligne: null, routeFaite: false };
        majLivreur(c);
        return c;
    }

    window.initCartesMissions = function () {
        // nettoie les cartes dont la fiche a disparu
        Object.keys(cartes).forEach(id => { if (!document.body.contains(cartes[id].el)) { cartes[id].map.remove(); delete cartes[id]; } });
        document.querySelectorAll('.carte-mission').forEach(el => {
            if (!cartes[el.dataset.id]) { cartes[el.dataset.id] = creer(el); tracer(cartes[el.dataset.id]); }
        });
        if (Object.keys(cartes).length) demarrerGps();
    };

    document.addEventListener('click', (e) => {
        const b = e.target.closest('.btn-itineraire');
        if (!b) return;
        const c = cartes[b.dataset.id];
        if (!c) return;
        Object.keys(sessionStorage).filter(k => k.startsWith('route:' + b.dataset.id + ':')).forEach(k => sessionStorage.removeItem(k));
        tracer(c);
    });
    document.addEventListener('click', (e) => {
        if (e.target.closest('#gps-envoyer')) { if (derniere) envoyer(true); else demarrerGps(); }
    });
})();
