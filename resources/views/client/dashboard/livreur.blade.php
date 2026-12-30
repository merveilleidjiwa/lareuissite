<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Livreur - La Réussite</title>
    <script src="/tailwind.js"></script>
    <link rel="stylesheet" href="/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
    <link rel="stylesheet" href="/vendor/leaflet/leaflet.css">
    <style>.leaflet-container{background:#1f2937}</style>
</head>
<body class="bg-gray-900 text-white min-h-screen relative">
    
    @include('client.dashboard._livreur_entete', ['page' => 'missions'])

    @if(!$isActive)
        <!-- Écran de blocage (Compte non confirmé) -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/95 backdrop-blur-md">
            <div class="bg-gray-800 p-8 md:p-12 rounded-[30px] shadow-2xl text-center max-w-md border-t-4 border-orange-500 relative overflow-hidden">
                @if($livreur->statut === 'refuse')
                    <i class="fas fa-camera text-6xl text-red-400 mb-6"></i>
                    <h2 class="text-2xl font-black text-white uppercase mb-4">Photos à reprendre</h2>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">Nous sommes désolés : nous n'avons pas pu vérifier votre identité.@if($livreur->motif_refus) <b class="text-gray-300">Motif : {{ $livreur->motif_refus }}.</b>@endif Merci de reprendre vos photos.</p>
                    <a href="{{ route('livreur.documents') }}" class="inline-block bg-[#27ae60] hover:bg-green-600 text-white font-black uppercase text-xs tracking-widest px-6 py-3 rounded-xl">Reprendre mes photos</a>
                @elseif($livreur->statut === 'suspendu')
                    <i class="fas fa-user-lock text-6xl text-orange-500 mb-6"></i>
                    <h2 class="text-2xl font-black text-white uppercase mb-4">Compte suspendu</h2>
                    <p class="text-gray-400 text-sm leading-relaxed">Votre compte est suspendu pour le moment. Contactez la boutique pour en savoir plus.</p>
                @else
                    <i class="fas fa-user-clock text-6xl text-orange-500 mb-6 animate-pulse"></i>
                    <h2 class="text-2xl font-black text-white uppercase mb-4">Candidature en cours d'examen</h2>
                    <p class="text-gray-400 text-sm leading-relaxed mb-8">Votre compte a bien été créé et vos photos ont été transmises. La boutique compare vos photos à votre inscription : vous aurez accès aux missions dès la validation. Vos photos sont ensuite supprimées.</p>
                    <div class="bg-gray-900/50 rounded-xl p-4 border border-gray-700">
                        <p class="text-xs text-orange-400 font-bold uppercase"><i class="fas fa-info-circle mr-1"></i> Que faire maintenant ?</p>
                        <p class="text-gray-500 text-xs mt-2">Revenez consulter cette page plus tard. Dès que votre profil sera validé, vous aurez directement accès aux livraisons.</p>
                    </div>
                @endif
                <a href="{{ route('livreur.profil') }}" class="inline-block mt-6 text-orange-400 hover:text-orange-300 text-xs font-bold uppercase tracking-widest"><i class="fas fa-user-circle mr-1"></i> Voir mon profil</a>
                <form action="{{ route('livreur.logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white text-xs font-bold uppercase tracking-widest transition-colors">
                        Se déconnecter
                    </button>
                </form>
            </div>
        </div>
    @else
        <!-- Dashboard Normal (Compte confirmé) -->
        <main class="space-y-4 p-4 max-w-3xl mx-auto">
            <h2 class="text-xl font-bold uppercase text-gray-300 mb-6"><i class="fas fa-clipboard-list mr-2"></i> Missions en cours</h2>
            
            @if(session('success'))
                <div class="bg-green-500/20 text-green-300 p-3 rounded-xl text-xs font-bold text-center">{{ session('success') }}</div>
            @endif
            @if(session('error') || $errors->any())
                <div class="bg-red-500/20 text-red-300 p-3 rounded-xl text-xs font-bold text-center">{{ session('error') }} {{ $errors->first() }}</div>
            @endif

            <div id="gps-barre" class="hidden rounded-2xl px-4 py-3 text-xs font-bold flex items-center justify-between gap-3">
                <span data-texte></span>
                <button type="button" id="gps-envoyer" class="shrink-0 underline uppercase text-[10px]">Envoyer ma position</button>
            </div>
            <div id="missions-zone" class="space-y-4">
                @include('client.dashboard._missions')
            </div>
        </main>
    @endif
@if($isActive)
<script src="/js/notify.js"></script>
<script src="/vendor/leaflet/leaflet.js"></script>
<script src="/js/livraison-map.js"></script>
<script>
    // Rafraîchissement automatique des missions + notification à chaque nouvelle course
    (function () {
        const zone = document.getElementById('missions-zone');
        let connus = null;
        const ids = () => Array.from(zone.querySelectorAll('[data-id]')).map(e => e.dataset.id + ':' + e.dataset.status);
        connus = ids();
        if (window.proposerNotifications) window.proposerNotifications();
        if (window.initCartesMissions) window.initCartesMissions();
        async function rafraichir() {
            // on ne remplace rien pendant que le livreur saisit le code
            if (zone.contains(document.activeElement) && document.activeElement.tagName === 'INPUT') return;
            try {
                const r = await fetch('{{ route('livreur.missions') }}', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (r.status === 401 || r.status === 403) { location.reload(); return; }
                if (!r.ok) return;
                const html = await r.text();
                const tmp = document.createElement('div'); tmp.innerHTML = html;
                const nouveaux = Array.from(tmp.querySelectorAll('[data-id]')).map(e => e.dataset.id + ':' + e.dataset.status);
                const nouvelleCourse = Array.from(tmp.querySelectorAll('[data-status="En recherche de livreur"]')).some(e => !connus.includes(e.dataset.id + ':En recherche de livreur'));
                if (nouveaux.join('|') !== connus.join('|')) {
                    zone.innerHTML = tmp.innerHTML;
                    if (window.initCartesMissions) window.initCartesMissions();
                    if (nouvelleCourse) notifier('🛵 Nouvelle course à accepter !', { type: 'urgent' });
                    connus = nouveaux;
                }
            } catch (e) {}
        }
        setInterval(rafraichir, 4000);
    })();
</script>
@endif
</body>
</html>