{{-- En-tête commun aux pages livreur. Paramètre : $page = 'missions' | 'profil' --}}
<header class="px-2 py-3 sm:p-4 flex justify-between items-center gap-2 mb-4 sticky top-0 bg-gray-900/90 backdrop-blur z-40 border-b border-gray-800">
    <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-3 min-w-0">
        <img src="{{ asset('logo-reussite.png') }}" alt="Logo" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover border-2 border-[#27ae60] bg-white">
        <h1 class="flex flex-col justify-center">
            <div class="flex items-baseline">
                <span class="text-lg sm:text-3xl whitespace-nowrap font-brand text-[#27ae60] leading-none">La Réussite</span>
                <span class="hidden sm:inline text-xl font-black uppercase text-[#27ae60] ml-2">Livreur</span>
            </div>
            <span class="text-[0.55rem] text-[#F9A825] uppercase tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span>
        </h1>
    </a>
    <nav class="flex items-center gap-1 text-xs font-bold shrink-0">
        <a href="{{ route('livreur') }}" class="px-3 py-2 rounded-xl {{ $page === 'missions' ? 'bg-[#27ae60]/20 text-[#27ae60]' : 'text-gray-400 hover:text-white' }}"><i class="fas fa-clipboard-list"></i><span class="hidden sm:inline ml-1">Missions</span></a>
        <a href="{{ route('livreur.profil') }}" class="px-3 py-2 rounded-xl {{ $page === 'profil' ? 'bg-[#27ae60]/20 text-[#27ae60]' : 'text-gray-400 hover:text-white' }}"><i class="fas fa-user-circle"></i><span class="hidden sm:inline ml-1">Mon profil</span></a>
        @if(!$livreur->isActif())
            <span class="bg-orange-500/20 text-orange-400 px-2 sm:px-3 py-1 whitespace-nowrap rounded-full text-[10px] uppercase font-mono">En attente</span>
        @elseif(!$livreur->disponible)
            <span class="bg-gray-500/20 text-gray-300 px-2 sm:px-3 py-1 whitespace-nowrap rounded-full text-[10px] uppercase font-mono">Hors service</span>
        @else
            <span class="bg-green-500/20 text-green-400 px-2 sm:px-3 py-1 whitespace-nowrap rounded-full text-[10px] uppercase font-mono">En service</span>
        @endif
    </nav>
</header>
