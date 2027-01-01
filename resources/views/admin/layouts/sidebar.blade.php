@php
    $menu = [
        ['label' => 'Tableau de bord', 'icon' => 'fa-gauge', 'route' => 'admin.dashboard'],
        ['label' => 'Commandes', 'icon' => 'fa-receipt', 'route' => 'admin.commandes.index'],
        ['label' => 'Produits', 'icon' => 'fa-carrot', 'match' => ['admin.produits.*'], 'enfants' => [
            ['label' => 'Liste des produits', 'route' => 'admin.produits.index'],
            ['label' => 'Ajouter un produit', 'route' => 'admin.produits.create'],
        ]],
        ['label' => 'Catégories', 'icon' => 'fa-layer-group', 'match' => ['admin.categories.*'], 'enfants' => [
            ['label' => 'Liste des catégories', 'route' => 'admin.categories.index'],
            ['label' => 'Ajouter une catégorie', 'route' => 'admin.categories.create'],
        ]],
        ['label' => 'Promotions', 'icon' => 'fa-tags', 'route' => 'admin.promos.index'],
        ['label' => 'Slides', 'icon' => 'fa-images', 'match' => ['admin.slides.*'], 'enfants' => [
            ['label' => 'Liste des slides', 'route' => 'admin.slides.index'],
            ['label' => 'Ajouter un slide', 'route' => 'admin.slides.create'],
        ]],
        ['label' => 'Livreurs', 'icon' => 'fa-motorcycle', 'route' => 'admin.livreurs.index'],
        ['label' => 'Livraison', 'icon' => 'fa-route', 'match' => ['admin.livraison.*', 'admin.suivi.*'], 'enfants' => [
            ['label' => 'Suivi en direct', 'route' => 'admin.suivi.index'],
            ['label' => 'Tarifs de livraison', 'route' => 'admin.livraison.index'],
        ]],
        ['label' => 'Statistiques', 'icon' => 'fa-chart-line', 'route' => 'admin.stats'],
        ['label' => 'Administrateurs', 'icon' => 'fa-user-shield', 'match' => ['admin.admins.*', 'admin.ajouter_admin*'], 'enfants' => [
            ['label' => 'Liste des administrateurs', 'route' => 'admin.admins.index'],
            ['label' => 'Ajouter un administrateur', 'route' => 'admin.ajouter_admin'],
        ]],
    ];
@endphp
{{-- Barre fixe : elle ne bouge pas quand on fait défiler la page ; elle défile seule si le menu dépasse l'écran --}}
<nav class="sticky top-0 z-40 max-h-screen overflow-y-auto w-full pb-4 md:pb-0 md:w-64 shrink-0 bg-[#1d3b2a] text-white md:sticky md:top-0 md:h-screen md:overflow-y-auto md:self-start">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 pt-6">
        <img src="{{ asset('logo-reussite.png') }}" alt="Logo" class="w-12 h-12 rounded-full object-cover border-2 border-[#27ae60] bg-white">
        <span class="leading-tight"><span class="block text-2xl font-brand text-[#2ecc71] whitespace-nowrap">La Réussite</span><span class="block text-[10px] tracking-[0.25em] font-black text-[#F9A825] uppercase">Admin</span></span>
    </a>
    <div class="md:hidden absolute top-6 right-3 flex items-center text-xl">
        <a href="{{ url('/') }}" class="p-2" aria-label="Accueil du site" title="Accueil du site"><i class="fas fa-house"></i></a>
        <a href="{{ route('admin.profil') }}" class="p-2" aria-label="Mon profil" title="Mon profil"><i class="fas fa-circle-user"></i></a>
        <button type="button" class="p-2 w-10 text-2xl" aria-label="Menu" aria-expanded="false" onclick="const m=document.getElementById('menu-admin'), ferme=m.classList.toggle('hidden'); this.setAttribute('aria-expanded', !ferme); this.firstElementChild.className='fas '+(ferme?'fa-bars':'fa-xmark')"><i class="fas fa-bars"></i></button>
    </div>
    <p class="md:hidden px-6 pt-3 font-bold text-[#F9A825]">@yield('title')</p>
    <div id="menu-admin" class="hidden md:block p-4 space-y-1">
        @foreach($menu as $item)
            @if(isset($item['enfants']))
                @php $ouvert = request()->routeIs(...$item['match']); @endphp
                <details class="group" {{ $ouvert ? 'open' : '' }}>
                    <summary class="list-none [&::-webkit-details-marker]:hidden flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold cursor-pointer select-none {{ $ouvert ? 'bg-white/10 text-white' : 'text-green-100 hover:bg-white/10' }}">
                        <i class="fas {{ $item['icon'] }} w-4"></i>{{ $item['label'] }}
                        <i class="fas fa-chevron-down ml-auto text-[10px] transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-1 ml-5 pl-3 border-l border-white/10 space-y-1">
                        @foreach($item['enfants'] as $e)
                            <a href="{{ route($e['route']) }}" class="block px-3 py-2 rounded-lg text-[13px] {{ request()->routeIs($e['route']) ? 'bg-[#27ae60] text-white font-bold' : 'text-green-100 hover:bg-white/10' }}">{{ $e['label'] }}</a>
                        @endforeach
                    </div>
                </details>
            @else
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs($item['route']) ? 'bg-[#27ae60] text-white' : 'text-green-100 hover:bg-white/10' }}">
                    <i class="fas {{ $item['icon'] }} w-4"></i>{{ $item['label'] }}
                </a>
            @endif
        @endforeach
    </div>
</nav>
