@extends('layouts.site')

@section('title', 'À Propos - La Réussite')

@section('content')
    <main class="flex-grow w-full max-w-[1000px] mx-auto px-4 py-16 animate-fade-up">
        
        <div class="text-center mb-16">
            <span class="text-[#F9A825] font-bold tracking-widest uppercase text-sm mb-2 block"><i class="fas fa-leaf"></i> Notre Vision</span>
            <h1 class="text-5xl font-display text-[#333333] mb-6 tracking-wider">De la Ferme à l'Assiette</h1>
            <p class="text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto">
                LA RÉUSSITE-AGRONOMIC-SMART est une plateforme béninoise innovante spécialisée dans la distribution de produits agroalimentaires frais et biologiques.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-10 mb-16">
            <div class="bg-white p-8 rounded-[20px] shadow-sm border-t-4 border-[#27ae60]">
                <i class="fas fa-snowflake text-4xl text-blue-400 mb-4"></i>
                <h3 class="text-2xl font-bold mb-3">L'Ultra-Fraîcheur (Zéro Congélation)</h3>
                <p class="text-gray-600">Contrairement aux boucheries classiques, nous misons sur l'ultra-fraîcheur. Les animaux ne sont pas congelés à l'avance ; ils sont préparés après votre commande. Nettoyés avec soin (citron, vinaigre), ils sont livrés "prêts pour la cuisine".</p>
            </div>
            <div class="bg-white p-8 rounded-[20px] shadow-sm border-t-4 border-[#F9A825]">
                <i class="fas fa-shield-alt text-4xl text-[#F9A825] mb-4"></i>
                <h3 class="text-2xl font-bold mb-3">Hygiène & Sécurité</h3>
                <p class="text-gray-600">Nous assurons l'entretien rigoureux de notre abattoir. Nos produits sont préparés avec un soin méticuleux pour vous garantir une sécurité alimentaire totale.</p>
            </div>
        </div>

        <div class="bg-[#27ae60] text-white p-10 rounded-[30px] shadow-lg text-center relative overflow-hidden">
            <i class="fas fa-hands-helping text-[150px] absolute -right-10 -bottom-10 opacity-10"></i>
            <h2 class="text-3xl font-display mb-4 relative z-10">Soutenir les Producteurs Locaux</h2>
            <p class="text-lg relative z-10 max-w-2xl mx-auto opacity-90">
                Notre objectif est de faciliter la mise en relation entre nos agriculteurs béninois et vous. Sans fausses promesses médicales, nous vous offrons simplement ce que la nature a de meilleur : du miel pur, des farines locales, des légumes bio et des viandes tracées.
            </p>
        </div>

    </main>

    
@endsection
