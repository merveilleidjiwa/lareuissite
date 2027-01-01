@php
    $roleVisible = \App\Support\Acces::roleVisible();
    $nomVisible = $roleVisible ? (\App\Support\Acces::nom($roleVisible) ?? '?') : '?';
@endphp
<script>
    var isConnected = {{ $roleVisible ? 'true' : 'false' }};
    var userInitial = "{{ strtoupper(mb_substr($nomVisible, 0, 1)) }}";
    var userRole = "{{ $roleVisible }}";
    var userName = @json($roleVisible ? $nomVisible : '');
    var clientId = @json(\App\Support\Acces::connecte('client') ? \App\Support\Acces::id('client') : null);
    var paiementLivraison = {{ config('livraison.paiement_a_la_livraison') ? 'true' : 'false' }};
</script>
<header class="sticky top-0 z-50 bg-white shadow-md">
    <div class="max-w-[1200px] mx-auto px-4 py-3 flex justify-between items-center">

        <div class="flex items-center gap-2 sm:gap-4 cursor-pointer min-w-0" onclick="window.location.href='{{ url('/') }}'">
            <img src="{{ asset('logo-reussite.png') }}" class="w-12 h-12 sm:w-16 sm:h-16 shrink-0 object-cover rounded-full border-2 border-[#27ae60]">
            <div class="flex flex-col justify-center mt-1"><span class="text-xl sm:text-3xl xl:text-4xl whitespace-nowrap font-brand text-[#27ae60] leading-none">La Réussite</span><span class="text-[0.55rem] sm:text-[0.65rem] text-[#F9A825] uppercase tracking-[0.15em] sm:tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span></div>
        </div>

        <nav class="hidden lg:flex items-center gap-4 xl:gap-8 font-bold text-sm uppercase">
            <a href="{{ url('/') }}" class="text-[#27ae60]">Accueil</a>
            <a href="{{ url('produits') }}" class="hover:text-[#27ae60] transition-colors">Produits</a>
            <a href="{{ url('promos') }}" class="text-red-500 hover:text-red-700 transition-colors animate-pulse"><i class="fas fa-fire"></i> Promos</a>
            <a href="{{ url('apropos') }}" class="hover:text-[#27ae60] transition-colors">À Propos</a>
            <a href="{{ url('contact') }}" class="hover:text-[#27ae60] transition-colors">Contact</a>

            @if($roleVisible)
                <div class="relative group flex items-center gap-2 cursor-pointer bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                    <div class="w-8 h-8 bg-[#27ae60] text-white rounded-full flex items-center justify-center font-black shadow-sm">
                        {{ strtoupper(mb_substr($nomVisible, 0, 1)) }}
                    </div>
                    <i class="fas fa-chevron-down text-[10px] text-gray-400"></i>

                    <div class="hidden group-hover:block absolute top-10 right-0 bg-white shadow-2xl rounded-2xl p-4 w-48 border border-gray-100 animate-fade-up z-50">
                        <p class="text-[9px] text-gray-400 uppercase tracking-widest mb-1">Session active</p>
                        <p class="text-xs font-black text-gray-800 mb-3 truncate">{{ $nomVisible }}</p>
                        <hr class="mb-2">
                        @if($roleVisible === 'client')
                            <a href="{{ url('profil') }}" class="block py-2 text-xs hover:text-[#27ae60]"><i class="fas fa-user-circle mr-2"></i> Mon Profil</a>
                        @elseif($roleVisible === 'livreur')
                            <a href="{{ url('livreur') }}" class="block py-2 text-xs hover:text-blue-500"><i class="fas fa-motorcycle mr-2"></i> Livraisons</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left py-2 text-xs text-red-500 mt-2 border-t border-gray-50 font-bold"><i class="fas fa-sign-out-alt mr-2"></i> Déconnexion</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ url('inscription') }}" class="hover:text-[#27ae60] transition-colors">S'inscrire</a>
                <a href="{{ url('connexion') }}" class="bg-[#27ae60] text-white px-6 py-2 rounded-full shadow-lg hover:scale-105 transition-all">Connexion</a>
            @endif
        </nav>

        <div class="flex items-center gap-2">
        <button onclick="toggleCart()" class="relative p-2 text-[#333333] hover:text-[#27ae60] transition-colors cursor-pointer">
            <i class="fas fa-shopping-cart text-3xl"></i>
            <span id="cart-count" class="absolute top-0 right-0 bg-[#F9A825] text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center shadow-md hidden">0</span>
        </button>

        {{-- Menu téléphone et tablette --}}
        <details class="group lg:hidden">
            <summary class="list-none [&::-webkit-details-marker]:hidden cursor-pointer p-2" aria-label="Menu"><i class="fas fa-bars text-3xl group-open:!hidden"></i><i class="fas fa-xmark text-3xl !hidden group-open:!inline-block w-7 text-center"></i></summary>
            <div class="absolute left-0 right-0 top-full bg-white shadow-xl px-6 pb-4 font-bold text-sm uppercase max-h-[75vh] overflow-y-auto">
                <a href="{{ url('/') }}" class="block py-3 border-b border-gray-100">Accueil</a>
                <a href="{{ url('produits') }}" class="block py-3 border-b border-gray-100">Produits</a>
                <a href="{{ url('promos') }}" class="block py-3 border-b border-gray-100 text-red-500">Promos</a>
                <a href="{{ url('apropos') }}" class="block py-3 border-b border-gray-100">À Propos</a>
                <a href="{{ url('contact') }}" class="block py-3 border-b border-gray-100">Contact</a>
                <a href="{{ route('postuler_livreur') }}" class="block py-3 border-b border-gray-100">Devenir livreur</a>
                <a href="{{ route('livreur.login') }}" class="block py-3 border-b border-gray-100">Espace livreur</a>
                @if($roleVisible === 'client')
                    <a href="{{ route('profil') }}" class="block py-3 text-[#27ae60]"><i class="fas fa-user-circle mr-2"></i>Mon profil</a>
                @elseif($roleVisible === 'livreur')
                    <a href="{{ route('livreur') }}" class="block py-3 text-[#27ae60]">Espace Livreur</a>
                @elseif($roleVisible === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block py-3 text-[#27ae60]">Espace Admin</a>
                @else
                    <a href="{{ url('inscription') }}" class="block py-3 border-b border-gray-100">S'inscrire</a>
                    <a href="{{ url('connexion') }}" class="block mt-3 text-center bg-[#27ae60] text-white py-3 rounded-full">Connexion</a>
                @endif
            </div>
        </details>
        </div>

    </div>
</header>

@include('partials.profile-drawer')
