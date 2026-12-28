{{-- En-tête commun aux pages livreur. Paramètre : $page = 'missions' | 'profil' --}}
<header class="p-4 flex justify-between items-center mb-4 sticky top-0 bg-gray-900/90 backdrop-blur z-40 border-b border-gray-800">
    <a href="{{ url('/') }}" class="flex items-center gap-3">
        <img src="{{ asset('logo-reussite.png') }}" alt="Logo" class="w-12 h-12 rounded-full object-cover border-2 border-[#27ae60] bg-white">
        <h1 class="flex flex-col justify-center">
            <div class="flex items-baseline">
                <span class="text-3xl font-brand text-[#27ae60] leading-none">La Réussite</span>
                <span class="text-xl font-black uppercase text-[#27ae60] ml-2">Livreur</span>
            </div>
            <span class="text-[0.55rem] text-[#F9A825] uppercase tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span>
        </h1>
    </a>
    <nav class="flex items-center gap-1 text-xs font-bold">
        <a href="{{ route('livreur') }}" class="px-3 py-2 rounded-xl {{ $page === 'missions' ? 'bg-[#27ae60]/20 text-[#27ae60]' : 'text-gray-400 hover:text-white' }}"><i class="fas fa-clipboard-list"></i><span class="hidden sm:inline ml-1">Missions</span></a>
        <a href="{{ route('livreur.profil') }}" class="px-3 py-2 rounded-xl {{ $page === 'profil' ? 'bg-[#27ae60]/20 text-[#27ae60]' : 'text-gray-400 hover:text-white' }}"><i class="fas fa-user-circle"></i><span class="hidden sm:inline ml-1">Mon profil</span></a>
        @if(!$livreur->isActif())
            <span class="bg-orange-500/20 text-orange-400 px-3 py-1 rounded-full text-[10px] uppercase font-mono">En attente</span>
        @elseif(!$livreur->disponible)
            <span class="bg-gray-500/20 text-gray-300 px-3 py-1 rounded-full text-[10px] uppercase font-mono">Hors service</span>
        @else
            <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-[10px] uppercase font-mono">En service</span>
        @endif
        <form action="{{ route('livreur.logout') }}" method="POST">
            @csrf
            <button type="submit" class="px-3 py-2 text-gray-500 hover:text-red-400 transition-colors" title="Se déconnecter"><i class="fas fa-sign-out-alt"></i><span class="hidden sm:inline ml-1">Déconnexion</span></button>
        </form>
    </nav>
</header>
