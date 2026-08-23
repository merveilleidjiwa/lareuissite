<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion Livreur - La Réussite</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    body { font-family: 'Poppins', sans-serif; background-color: #f9fafb; }
</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100 p-4">

<div class="bg-white p-8 md:p-10 rounded-[30px] shadow-2xl w-full max-w-md relative overflow-hidden border-t-8 border-[#27ae60]">
    <div class="absolute top-0 right-0 opacity-5 pointer-events-none transform translate-x-1/4 -translate-y-1/4">
        <i class="fas fa-motorcycle" style="font-size: 150px;"></i>
    </div>

    <div class="text-center mb-8 relative z-10">
        <img src="/logo-reussite.png" alt="Logo" class="h-16 w-16 mx-auto rounded-2xl shadow-sm border border-gray-100 mb-4">
        <h2 class="text-2xl font-black text-gray-800 uppercase tracking-widest">Espace Livreur</h2>
        <p class="text-sm text-gray-500 mt-2">Connectez-vous pour voir vos missions.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-bold text-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session('erreur'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm font-bold text-center">
            {{ session('erreur') }}
        </div>
    @endif

    <form method="POST" action="{{ route('livreur.login.submit') }}" class="space-y-5 relative z-10">
        @csrf
        <div>
            <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fas fa-envelope"></i>
                </div>
                <input type="email" name="email" required class="w-full pl-10 p-3 border-2 border-gray-100 rounded-xl bg-gray-50 outline-none focus:border-[#27ae60] focus:ring-4 focus:ring-[#27ae60]/10 transition-all">
            </div>
        </div>
        
        <div>
            <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Mot de passe</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fas fa-lock"></i>
                </div>
                <input type="password" name="password" required class="w-full pl-10 p-3 border-2 border-gray-100 rounded-xl bg-gray-50 outline-none focus:border-[#27ae60] focus:ring-4 focus:ring-[#27ae60]/10 transition-all">
            </div>
        </div>

        <button type="submit" class="w-full bg-[#27ae60] hover:bg-[#1e8449] text-white font-black py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest mt-2">
            Se Connecter <i class="fas fa-arrow-right ml-2"></i>
        </button>
    </form>

    <div class="mt-8 text-center border-t border-gray-100 pt-6 relative z-10">
        <p class="text-sm text-gray-500 mb-3">Vous n'avez pas encore de compte ?</p>
        <a href="{{ route('postuler_livreur') }}" class="text-[#27ae60] font-bold hover:underline">Postuler pour devenir livreur</a>
    </div>
</div>

</body>
</html>
