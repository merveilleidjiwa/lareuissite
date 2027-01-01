@extends('admin.layouts.master')

@section('title', 'Commandes')

@section('content')
    @include('admin.partials.recherche', ['aide' => 'N° de commande, nom ou téléphone'])
    <div id="commandes-zone" class="bg-white p-6 rounded-[30px] shadow-lg overflow-x-auto">
        @include('admin.commandes._liste')
    </div>
    <dialog id="details-fenetre" class="rounded-2xl p-6 w-[94vw] max-w-2xl max-h-[85vh] shadow-2xl backdrop:bg-black/50">
        <div id="details-corps"></div>
        <form method="dialog" class="text-right mt-4"><button class="bg-[#27ae60] text-white text-sm font-bold px-4 py-2 rounded-xl">Fermer</button></form>
    </dialog>
@endsection

@push('scripts')
<script>
    function ouvrirDetails(id, e) {
        // un clic sur un bouton ou un lien de la ligne garde son propre rôle
        if (e && e.target.closest('a, button, form, input, select, template')) return;
        document.getElementById('details-corps').replaceChildren(document.getElementById('details-' + id).content.cloneNode(true));
        document.getElementById('details-fenetre').showModal();
    }
    // Liste actualisée toutes les 5 s : nouvelle commande = notification, changement de statut = bulle.
    (function () {
        const zone = document.getElementById('commandes-zone');
        const etat = () => { const m = {}; zone.querySelectorAll('tbody[data-id]').forEach(e => m[e.dataset.id] = e.dataset.status); return m; };
        let connus = etat();
        if (window.proposerNotifications) window.proposerNotifications();
        const alerter = (id) => notifier('⚠️ Aucun livreur pour la commande #' + id, { type: 'urgent' });
        const lire = (racine) => {
            const a = racine.querySelector('#alertes').dataset;
            return { derniere: Number(a.derniere), retard: a.retard ? a.retard.split(',') : [] };
        };
        let global = lire(zone);
        global.retard.forEach(alerter);

        let dernierHtml = '';
        setInterval(async () => {
            // pas de remplacement pendant que l'admin choisit un livreur
            if (zone.contains(document.activeElement) && ['SELECT', 'INPUT'].includes(document.activeElement.tagName)) return;
            try {
                const r = await fetch('{{ route('admin.commandes.liste') }}' + location.search, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (r.status === 401 || r.status === 302) { location.reload(); return; }
                if (!r.ok) return;
                const html = await r.text();
                if (html === dernierHtml) return; // rien de neuf : on ne redessine pas
                dernierHtml = html;
                const tmp = document.createElement('div'); tmp.innerHTML = html;
                const nouveau = {};
                tmp.querySelectorAll('tbody[data-id]').forEach(e => nouveau[e.dataset.id] = e.dataset.status);

                const suivant = lire(tmp);
                const changements = [];
                for (const id in nouveau) {
                    if (id in connus && connus[id] !== nouveau[id] && !nouveau[id].endsWith('⚠')) changements.push('#' + id + ' → ' + nouveau[id]);
                }
                suivant.retard.filter(id => !global.retard.includes(id)).forEach(alerter);
                const nouvelle = suivant.derniere > global.derniere;
                global = suivant;
                if (nouvelle) notifier('🛒 Nouvelle commande !', { type: 'urgent' });
                if (JSON.stringify(nouveau) !== JSON.stringify(connus)) {
                    zone.innerHTML = tmp.innerHTML;
                    connus = nouveau;
                    if (!nouvelle && changements.length) notifier('Commande ' + changements[0], { type: 'info' });
                } else {
                    // même statuts : on met quand même à jour (paiement confirmé, livreur…)
                    zone.innerHTML = tmp.innerHTML;
                }
            } catch (e) {}
        }, 5000);
    })();
</script>
@endpush
