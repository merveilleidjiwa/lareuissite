@extends('layouts.site')

@section('title', 'Catalogue - La Réussite')

@section('content')
    <main class="flex-grow w-full max-w-[1200px] mx-auto px-4 py-4 sm:py-10">
        <div class="mb-6 sm:mb-12 max-w-4xl mx-auto">
            <div class="relative mb-6 shadow-sm">
                <input type="text" id="search-bar" onkeyup="filtrerProduits()" placeholder="Rechercher un produit …" class="w-full p-4 pl-12 border border-gray-200 rounded-full focus:outline-none focus:border-[#27ae60] text-lg">
                <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            </div>

            <div class="flex flex-nowrap sm:flex-wrap sm:justify-center gap-3 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden -mx-4 px-4 sm:mx-0 sm:px-0 pb-2" id="category-filters">
                <button onclick="changerCategorie('Tout')" class="cat-btn shrink-0 whitespace-nowrap active bg-[#27ae60] text-white px-5 py-2 rounded-full font-bold text-sm shadow-md">Tout</button>
                @if(isset($categories))
                    @foreach($categories as $cat)
                        @if($cat->name === 'Packs')
                            <button onclick="changerCategorie('{{ $cat->name }}')" class="cat-btn shrink-0 whitespace-nowrap bg-white text-[#F9A825] border border-[#F9A825] px-5 py-2 rounded-full font-bold text-sm hover:bg-yellow-50"><i class="fas fa-gift mr-1"></i> Packs</button>
                        @else
                            <button onclick="changerCategorie('{{ $cat->name }}')" class="cat-btn shrink-0 whitespace-nowrap bg-white text-gray-600 border px-5 py-2 rounded-full font-bold text-sm hover:bg-gray-50">{{ $cat->name }}</button>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>

        <div id="all-products-container" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6"></div>
    </main>

    
@endsection
