@php use App\Support\StatutCommande as S; @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — Livreur La Réussite</title>
    <script src="/tailwind.js"></script>
    <link rel="stylesheet" href="/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">
    @include('client.dashboard._livreur_entete', ['page' => 'profil'])

    <main class="p-4 max-w-3xl mx-auto space-y-5 pb-16">
        @if(session('success'))
            <div class="bg-green-500/20 text-green-300 p-3 rounded-xl text-sm font-bold">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-500/20 text-red-300 p-3 rounded-xl text-sm font-bold">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-500/20 text-red-300 p-3 rounded-xl text-sm font-bold space-y-1">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        {{-- Résumé --}}
        <section class="bg-gray-800 rounded-[26px] p-6 flex flex-col sm:flex-row items-center gap-5 border-t-4 border-[#27ae60]">
            <div class="w-20 h-20 rounded-full bg-[#27ae60] text-white flex items-center justify-center text-4xl font-black shrink-0">{{ strtoupper(mb_substr($livreur->name, 0, 1)) }}</div>
            <div class="text-center sm:text-left flex-1">
                <h2 class="text-2xl font-black">{{ $livreur->name }}</h2>
                <p class="text-xs text-gray-400">Livreur depuis le {{ $livreur->created_at->format('d/m/Y') }}</p>
                <p class="text-xs mt-1">
                    @if($livreur->isActif())<span class="text-green-400 font-bold">Compte validé</span>
                    @elseif($livreur->statut === 'en_attente')<span class="text-orange-400 font-bold">Candidature en cours d'examen</span>
                    @elseif($livreur->statut === 'suspendu')<span class="text-orange-400 font-bold">Compte suspendu — contactez la boutique</span>
                    @else<span class="text-red-400 font-bold">Candidature refusée</span>@endif
                </p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-black text-[#27ae60]">{{ number_format($gains['total'], 0, '.', ' ') }} F</p>
                <p class="text-[10px] text-gray-400 uppercase">{{ $gains['nombre'] }} course(s) · gains totaux</p>
            </div>
        </section>

        {{-- Disponibilité --}}
        @if($livreur->isActif())
            <section class="bg-gray-800 rounded-[26px] p-6">
                <h3 class="text-xs font-bold uppercase text-gray-400 mb-3"><i class="fas fa-power-off mr-1"></i> Disponibilité</h3>
                <form method="POST" action="{{ route('livreur.disponibilite') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    @csrf
                    <input type="hidden" name="disponible" value="{{ $livreur->disponible ? 0 : 1 }}">
                    <p class="text-sm {{ $livreur->disponible ? 'text-green-300' : 'text-gray-300' }}">
                        {{ $livreur->disponible ? 'Vous êtes en service : la boutique peut vous assigner des courses.' : 'Vous êtes hors service : aucune course ne vous est assignée.' }}
                        @if($enMission && $livreur->disponible)<span class="block text-[11px] text-orange-300">Terminez votre course en cours pour pouvoir vous mettre hors service.</span>@endif
                    </p>
                    <button type="submit" class="shrink-0 px-5 py-3 rounded-xl text-xs font-black uppercase {{ $livreur->disponible ? 'bg-gray-600 hover:bg-gray-500' : 'bg-[#27ae60] hover:bg-green-600' }}">
                        {{ $livreur->disponible ? 'Me mettre hors service' : 'Me mettre en service' }}
                    </button>
                </form>
            </section>
        @endif

        {{-- Informations --}}
        <section class="bg-gray-800 rounded-[26px] p-6">
            <h3 class="text-xs font-bold uppercase text-gray-400 mb-4"><i class="fas fa-id-card mr-1"></i> Mes informations</h3>
            <dl class="grid sm:grid-cols-2 gap-4 text-sm mb-4">
                <div><dt class="text-[10px] font-bold text-gray-500 uppercase">Nom</dt><dd class="font-semibold">{{ $livreur->name }}</dd></div>
                <div><dt class="text-[10px] font-bold text-gray-500 uppercase">Téléphone</dt><dd class="font-semibold">{{ $livreur->phone }}</dd></div>
                <div><dt class="text-[10px] font-bold text-gray-500 uppercase">Email</dt><dd class="font-semibold break-all">{{ $livreur->email }}</dd></div>
            </dl>
            <details {{ $errors->hasAny(['phone', 'email', 'current_password']) ? 'open' : '' }}>
            <summary class="cursor-pointer inline-block bg-[#27ae60] hover:bg-green-600 px-5 py-3 rounded-xl font-black uppercase text-xs"><i class="fas fa-pen mr-2"></i>Modifier mes informations</summary>
            <form method="POST" action="{{ route('livreur.profil.update') }}" autocomplete="off" class="space-y-4 mt-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase block mb-1"><i class="fas fa-lock mr-1"></i> Nom (non modifiable)</label>
                    <input type="text" value="{{ $livreur->name }}" disabled class="w-full p-3 rounded-xl bg-gray-900/60 border border-gray-700 text-gray-400 text-sm">
                    <p class="text-[11px] text-gray-500 mt-1">Il correspond à votre pièce d'identité. Pour le corriger, contactez la boutique.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Téléphone</label>
                        <input type="text" name="phone" required value="{{ old('phone', $livreur->phone) }}" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 text-white text-sm">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Email</label>
                        <input type="email" name="email" required value="{{ old('email', $livreur->email) }}" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 text-white text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Mot de passe actuel <span class="normal-case font-normal">(demandé seulement si vous changez l'email)</span></label>
                    <input type="password" name="current_password" autocomplete="current-password" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 text-white text-sm">
                </div>
                <button type="submit" class="w-full bg-[#27ae60] hover:bg-green-600 py-3 rounded-xl font-black uppercase text-xs tracking-widest">Enregistrer</button>
            </form>
            </details>
        </section>

        {{-- Mot de passe --}}
        <details class="bg-gray-800 rounded-[26px] p-6" {{ $errors->hasAny(['ancien_mot_de_passe', 'password']) ? 'open' : '' }}>
            <summary class="cursor-pointer text-xs font-bold uppercase text-gray-400"><i class="fas fa-key mr-1"></i> Changer mon mot de passe</summary>
            <form method="POST" action="{{ route('livreur.profil.password') }}" class="space-y-4 mt-4">
                @csrf
                @method('PUT')
                <input type="password" name="ancien_mot_de_passe" required placeholder="Mot de passe actuel" autocomplete="current-password" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 text-white text-sm">
                <div class="grid sm:grid-cols-2 gap-4">
                    <input type="password" name="password" required placeholder="Nouveau mot de passe (6 caractères min.)" autocomplete="new-password" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 text-white text-sm">
                    <input type="password" name="password_confirmation" required placeholder="Confirmer le nouveau" autocomplete="new-password" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 text-white text-sm">
                </div>
                @include('partials.deconnecter-autres')
                <button type="submit" class="w-full bg-gray-700 hover:bg-gray-600 py-3 rounded-xl font-black uppercase text-xs tracking-widest">Modifier le mot de passe</button>
            </form>
        </details>

        {{-- Préférences et documents --}}
        <section class="bg-gray-800 rounded-[26px] p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase text-gray-400"><i class="fas fa-sliders-h mr-1"></i> Préférences et documents</h3>
            <div id="zone-notif"></div>
            <div class="border-t border-gray-700 pt-4 text-sm space-y-1">
                @if($livreur->identite_verifiee_at)
                    <p><i class="fas fa-shield-alt text-green-400 mr-2"></i> Identité vérifiée le {{ $livreur->identite_verifiee_at->format('d/m/Y') }}</p>
                    <p class="text-[11px] text-gray-500">Vos documents ont été supprimés après la vérification : la boutique ne les conserve pas.</p>
                @elseif($livreur->statut === 'refuse')
                    <p><i class="fas fa-exclamation-circle text-red-400 mr-2"></i> Documents à reprendre</p>
                    <a href="{{ route('livreur.documents') }}" class="inline-block text-[#27ae60] underline text-sm font-bold">Reprendre mes photos</a>
                @else
                    <p><i class="fas fa-hourglass-half text-orange-400 mr-2"></i> Documents reçus, vérification en cours</p>
                    <p class="text-[11px] text-gray-500">Ils seront supprimés dès que la boutique aura fait la vérification.</p>
                @endif
            </div>
            <a href="https://wa.me/2290167424373" target="_blank" class="block text-center bg-[#25D366]/20 text-[#25D366] hover:bg-[#25D366]/30 py-3 rounded-xl text-xs font-black uppercase"><i class="fab fa-whatsapp mr-2"></i> Contacter la boutique</a>
        </section>

        {{-- Historique --}}
        <section class="bg-gray-800 rounded-[26px] p-6">
            <h3 class="text-xs font-bold uppercase text-gray-400 mb-4"><i class="fas fa-history mr-1"></i> Mes dernières courses</h3>
            <div class="grid grid-cols-3 gap-3 text-center mb-4">
                <div><p class="text-lg font-black text-[#27ae60]">{{ number_format($gains['aujourdhui'], 0, '.', ' ') }} F</p><p class="text-[10px] text-gray-500 uppercase">Aujourd'hui</p></div>
                <div><p class="text-lg font-black text-[#27ae60]">{{ number_format($gains['semaine'], 0, '.', ' ') }} F</p><p class="text-[10px] text-gray-500 uppercase">7 jours</p></div>
                <div><p class="text-lg font-black text-[#27ae60]">{{ number_format($gains['total'], 0, '.', ' ') }} F</p><p class="text-[10px] text-gray-500 uppercase">Total</p></div>
            </div>
            @forelse($historique as $h)
                <div class="flex justify-between py-2 border-t border-gray-700 text-sm">
                    <span class="text-gray-400">#{{ $h->id }} · {{ $h->livree_at?->format('d/m/Y H:i') }} · {{ $h->shipping_address }}</span>
                    <b class="text-[#27ae60] shrink-0 ml-3">+ {{ number_format($h->frais_livraison, 0, '.', ' ') }} F</b>
                </div>
            @empty
                <p class="text-sm text-gray-500 italic">Aucune course terminée pour l'instant.</p>
            @endforelse
        </section>

        <form action="{{ route('livreur.logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-red-500/20 hover:bg-red-500/30 text-red-300 py-4 rounded-2xl font-black uppercase text-xs tracking-widest"><i class="fas fa-sign-out-alt mr-2"></i> Se déconnecter</button>
        </form>
    </main>

    <script src="/js/notify.js"></script>
    <script>
        proposerNotifications(document.getElementById('zone-notif'));
    </script>
<script src="/js/oeil-mdp.js"></script>
</body>
</html>
