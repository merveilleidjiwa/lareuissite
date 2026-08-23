   <header class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-[1200px] mx-auto px-4 py-3 flex justify-between items-center">
            
            <div class="flex items-center gap-4 cursor-pointer" onclick="window.location.href='{{ url('/') }}'">
                <img src="/logo-reussite.png" class="w-16 h-16 object-cover rounded-full border-2 border-[#27ae60]">
                <div class="hidden sm:flex flex-col justify-center mt-1"><span class="text-4xl font-brand text-[#27ae60] leading-none">La Réussite</span><span class="text-[0.65rem] text-[#F9A825] uppercase tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span></div>
            </div>
            
            <nav class="hidden md:flex items-center gap-8 font-bold text-sm uppercase">
                <a href="{{ url('/') }}" class="text-[#27ae60]">Accueil</a>
                <a href="{{ url('produits') }}" class="hover:text-[#27ae60] transition-colors">Produits</a>
                <a href="{{ url('promos') }}" class="text-red-500 hover:text-red-700 transition-colors animate-pulse"><i class="fas fa-fire"></i> Promos</a>
                <a href="{{ url('apropos') }}" class="hover:text-[#27ae60] transition-colors">À Propos</a>
                
                <?php if(isset($is_connected) && $is_connected): ?>
                    <div class="relative group flex items-center gap-2 cursor-pointer bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                        <div class="w-8 h-8 bg-[#27ae60] text-white rounded-full flex items-center justify-center font-black shadow-sm">
                            <?php echo $initiale ?? ''; ?>
                        </div>
                        <i class="fas fa-chevron-down text-[10px] text-gray-400"></i>
                        
                        <div class="hidden group-hover:block absolute top-10 right-0 bg-white shadow-2xl rounded-2xl p-4 w-48 border border-gray-100 animate-fade-up z-50">
                            <p class="text-[9px] text-gray-400 uppercase tracking-widest mb-1">Session active</p>
                            <p class="text-xs font-black text-gray-800 mb-3 truncate"><?php echo $user_nom ?? ''; ?></p>
                            <hr class="mb-2">
                            <a href="{{ url('profil') }}" class="block py-2 text-xs hover:text-[#27ae60]"><i class="fas fa-user-circle mr-2"></i> Mon Profil</a>
                            
                            <?php if(isset($user_role) && $user_role === 'vendeur'): ?>
                                <a href="{{ url('vendeur') }}" class="block py-2 text-xs hover:text-[#27ae60]"><i class="fas fa-store mr-2"></i> Ma Boutique</a>
                            <?php elseif(isset($user_role) && $user_role === 'admin'): ?>
                                <a href="{{ url('admin') }}" class="block py-2 text-xs hover:text-yellow-600"><i class="fas fa-user-shield mr-2"></i> Admin</a>
                            <?php elseif(isset($user_role) && $user_role === 'livreur'): ?>
                                <a href="{{ url('livreur') }}" class="block py-2 text-xs hover:text-blue-500"><i class="fas fa-motorcycle mr-2"></i> Livraisons</a>
                            <?php endif; ?>

                            <a href="{{ url('logout') }}" class="block py-2 text-xs text-red-500 mt-2 border-t border-gray-50 font-bold"><i class="fas fa-sign-out-alt mr-2"></i> Déconnexion</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="{{ url('inscription') }}" class="hover:text-[#27ae60] transition-colors">S'inscrire</a>
                    <a href="{{ url('connexion') }}" class="bg-[#27ae60] text-white px-6 py-2 rounded-full shadow-lg hover:scale-105 transition-all">Connexion</a>
                <?php endif; ?>
            </nav>
            
            <button onclick="toggleCart()" class="relative p-2 text-[#333333] hover:text-[#27ae60] transition-colors cursor-pointer">
                <i class="fas fa-shopping-cart text-3xl"></i>
                <span id="cart-count" class="absolute top-0 right-0 bg-[#F9A825] text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center shadow-md hidden">0</span>
            </button>
            
        </div>
    </header>
