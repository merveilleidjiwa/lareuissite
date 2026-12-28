<div id="profile-drawer" class="fixed inset-y-0 right-0 w-full sm:w-96 bg-white shadow-2xl z-[100] transform translate-x-full transition-transform duration-300 ease-in-out">
        <div class="p-6 border-b flex justify-between items-center bg-white">
            <h2 class="font-black text-sm uppercase tracking-widest text-gray-900">Mon Compte</h2>
            
            <button onclick="closeProfile()" class="group bg-gray-100 p-2 rounded-full hover:bg-red-50 transition-all duration-300">
                <i class="fas fa-times text-gray-400 group-hover:text-red-500 group-hover:rotate-90 transition-all duration-300"></i>
            </button>
        </div>
        <div class="p-6 border-b flex justify-between items-center bg-[#f4fbf7]">
            <button onclick="closeProfile()" class="text-gray-500 hover:text-[#27ae60] transition-colors flex items-center gap-2 font-bold text-xs uppercase">
                <i class="fas fa-arrow-right"></i> Retour
            </button>
            <h2 class="font-black text-sm uppercase tracking-widest text-[#27ae60]">Mon Profil</h2>
        </div>

        <div id="profile-content" class="p-8">
            <div class="flex flex-col items-center text-center space-y-6">
                <div id="prof-initial" class="w-24 h-24 bg-[#27ae60] text-white rounded-full flex items-center justify-center font-black text-4xl shadow-lg">
                    </div>
                <div>
                    <h1 id="prof-nom" class="text-2xl font-extrabold text-gray-900">Chargement...</h1>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Client Privilégié</p>
                </div>
                
                <div class="w-full space-y-4 pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <i class="fas fa-envelope w-5 text-[#27ae60]"></i>
                        <span id="prof-email">...</span>
                    </div>
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <i class="fab fa-whatsapp w-5 text-[#27ae60]"></i>
                        <span id="prof-tel">...</span>
                    </div>
                </div>

                <a href="{{ route('profil') }}" class="block w-full mt-6 text-center bg-[#f4fbf7] text-[#27ae60] py-4 rounded-2xl font-bold uppercase text-[10px] hover:bg-[#27ae60] hover:text-white transition-all"><i class="fas fa-user-circle mr-2"></i> Mon profil</a>
                <a href="{{ route('profil') }}#commandes" class="block w-full text-center bg-[#f4fbf7] text-[#27ae60] py-4 rounded-2xl font-bold uppercase text-[10px] hover:bg-[#27ae60] hover:text-white transition-all"><i class="fas fa-receipt mr-2"></i> Mes commandes</a>
                <form method="POST" action="{{ route('logout') }}" class="w-full mt-10">
                    @csrf
                    <button type="submit" class="w-full bg-red-50 text-red-500 py-4 rounded-2xl font-bold uppercase text-[10px] hover:bg-red-500 hover:text-white transition-all text-center">
                        <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>

<div id="profile-overlay" onclick="closeProfile()" class="fixed inset-0 bg-black/50 z-[90] hidden backdrop-blur-sm"></div>
