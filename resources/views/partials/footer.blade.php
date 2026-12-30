<footer class="bg-[#2b2b2b] text-gray-400 py-6 mt-10 relative z-[60] border-t-4 border-[#27ae60]">
    <div class="max-w-[1200px] mx-auto px-4 grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-5">
        <div class="col-span-2 md:col-span-1">
            <div class="flex items-center gap-3 md:mb-3">
                <img src="{{ asset('logo-reussite.png') }}" alt="Logo" class="w-12 h-12 rounded-full object-cover border-2 border-[#27ae60] bg-white">
                <div class="flex flex-col justify-center mt-1">
                    <span class="text-3xl font-brand text-[#27ae60] leading-none">La Réussite</span>
                    <span class="text-[0.6rem] text-[#F9A825] uppercase tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span>
                </div>
            </div>
            <p class="hidden md:block text-sm leading-relaxed">
                Votre plateforme innovante de produits agroalimentaires frais et biologiques, directement de la ferme à votre assiette.
            </p>
        </div>

        <div class="col-span-2 md:col-span-1">
            <h4 class="text-[#F9A825] font-bold text-sm mb-2 uppercase tracking-wider">Navigation</h4>
            <ul class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-xs">
                <li><a href="{{ url('/') }}" class="hover:text-white transition-colors">Accueil</a></li>
                <li><a href="{{ url('produits') }}" class="hover:text-white transition-colors">Nos Produits</a></li>
                <li><a href="{{ url('promos') }}" class="text-red-400 hover:text-red-300 transition-colors">Offres Spéciales</a></li>
                <li><a href="{{ url('apropos') }}" class="hover:text-white transition-colors">À Propos de nous</a></li>
                <li><a href="{{ url('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                <li><a href="{{ route('postuler_livreur') }}" class="hover:text-white transition-colors">Devenir livreur</a></li>
                <li><a href="{{ route('livreur.login') }}" class="hover:text-white transition-colors">Espace livreur</a></li>
            </ul>
        </div>

        <div class="col-span-2 md:col-span-1">
            <h4 class="text-[#F9A825] font-bold text-sm mb-2 uppercase tracking-wider">Contact</h4>
            <ul class="flex flex-wrap md:flex-col gap-x-5 gap-y-2 text-xs">
                <li class="flex items-center gap-3">
                    <i class="fas fa-map-marker-alt text-[#27ae60] w-5 text-center"></i>
                    Parakou, Bénin
                </li>
                <li class="flex items-center gap-3">
                    <i class="fab fa-whatsapp text-[#27ae60] w-5 text-center text-lg"></i>
                    <a href="https://wa.me/2290167424373" class="hover:text-white transition-colors">+229 01 67 42 43 73</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-gray-700 mt-5 pt-4 text-center text-[10px] tracking-widest uppercase">
        &copy; {{ date('Y') }} La Réussite Agronomic Smart. Tous droits réservés.
    </div>
</footer>
