    <footer class="bg-[#2b2b2b] text-gray-400 py-12 mt-20 relative z-[60] border-t-4 border-[#27ae60]">
        <div class="max-w-[1200px] mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-10">
            <!-- Left Column: Logo & Description -->
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <img src="/logo-reussite.png" alt="Logo" class="w-12 h-12 rounded-full object-cover border-2 border-[#27ae60] bg-white">
                    <div class="flex flex-col justify-center mt-1">
                        <span class="text-3xl font-brand text-[#27ae60] leading-none">La Réussite</span>
                        <span class="text-[0.6rem] text-[#F9A825] uppercase tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed">
                    Votre plateforme innovante de produits agroalimentaires frais et biologiques, directement de la ferme à votre assiette.
                </p>
            </div>
            
            <!-- Middle Column: Navigation -->
            <div>
                <h4 class="text-[#F9A825] font-bold text-lg mb-6 uppercase tracking-wider">Navigation</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-white transition-colors">Accueil</a></li>
                    <li><a href="{{ url('produits') }}" class="hover:text-white transition-colors">Nos Produits</a></li>
                    <li><a href="{{ url('promos') }}" class="text-red-400 hover:text-red-300 transition-colors">Offres Spéciales</a></li>
                    <li><a href="{{ url('apropos') }}" class="hover:text-white transition-colors">À Propos de nous</a></li>
                </ul>
            </div>

            <!-- Right Column: Contact -->
            <div>
                <h4 class="text-[#F9A825] font-bold text-lg mb-6 uppercase tracking-wider">Contact</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-center gap-3">
                        <i class="fas fa-map-marker-alt text-[#27ae60] w-5 text-center"></i>
                        Parakou, Bénin
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fab fa-whatsapp text-[#27ae60] w-5 text-center text-lg"></i>
                        <a href="https://wa.me/2290167424373" class="hover:text-white transition-colors">+229 01 67 42 43 73</a>
                    </li>
                    <!-- Mentions of ABSSA removed as requested -->
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="border-t border-gray-700 mt-12 pt-8 text-center text-xs tracking-widest uppercase">
            &copy; <?php echo date('Y'); ?> La Réussite Agronomic Smart. Tous droits réservés.
        </div>
    </footer>
