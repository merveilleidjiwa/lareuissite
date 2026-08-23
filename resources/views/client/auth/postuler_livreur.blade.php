<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postuler comme Livreur - La Réussite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f9fafb; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    @include('partials.header')

    <!-- Hero Section -->
    <section class="flex-1 bg-gradient-to-br from-[#27ae60] to-[#1e8449] text-white py-20 px-6 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 opacity-10 pointer-events-none transform translate-x-1/3 -translate-y-1/3">
            <i class="fas fa-motorcycle" style="font-size: 400px;"></i>
        </div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <span class="bg-white/20 text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-6 inline-block backdrop-blur-sm border border-white/30">
                Rejoignez la flotte
            </span>
            <h2 class="text-4xl md:text-6xl font-black mb-6 leading-tight">Devenez Livreur Partenaire</h2>
            <p class="text-lg md:text-xl text-green-100 mb-10 max-w-2xl mx-auto">
                Livrez des produits agricoles frais et bio. Gérez votre temps, aidez les producteurs locaux et gagnez un revenu à votre rythme.
            </p>
            <a href="{{ route('livreur.signup') }}" class="inline-block bg-white text-[#27ae60] font-black uppercase tracking-widest px-10 py-5 rounded-full text-lg shadow-2xl hover:scale-105 transition-transform">
                <i class="fas fa-paper-plane mr-2"></i> Postuler maintenant
            </a>
            <p class="text-xs text-green-200 mt-4"><i class="fas fa-lock mr-1"></i> Processus 100% sécurisé et en ligne</p>
        </div>
    </section>

    <!-- Informations Section -->
    <section class="py-20 px-6 bg-white">
        <div class="max-w-5xl mx-auto">
            
            <div class="text-center mb-16">
                <h3 class="text-3xl font-black text-gray-800 mb-4">Ce à quoi vous attendre</h3>
                <p class="text-gray-500">Un travail flexible, essentiel et valorisant au cœur de la chaîne de distribution agricole.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-10">
                <!-- Card 1 -->
                <div class="bg-gray-50 p-8 rounded-3xl border-t-4 border-[#27ae60] shadow-sm hover:shadow-lg transition-shadow">
                    <div class="w-14 h-14 bg-green-100 text-[#27ae60] rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 text-xl mb-3">Le Travail</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Récupérez les paniers de produits agricoles fraîchement récoltés et livrez-les aux clients dans les meilleures conditions. Vous êtes le maillon essentiel entre le champ et l'assiette.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-gray-50 p-8 rounded-3xl border-t-4 border-[#27ae60] shadow-sm hover:shadow-lg transition-shadow">
                    <div class="w-14 h-14 bg-green-100 text-[#27ae60] rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 text-xl mb-3">Flexibilité</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Via notre plateforme, vous suivez les commandes en temps réel sur votre Espace Livreur. Vous acceptez les livraisons selon vos disponibilités et organisez votre emploi du temps.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-gray-50 p-8 rounded-3xl border-t-4 border-[#27ae60] shadow-sm hover:shadow-lg transition-shadow">
                    <div class="w-14 h-14 bg-green-100 text-[#27ae60] rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 text-xl mb-3">Les Étapes</h4>
                    <ul class="text-gray-500 text-sm space-y-3">
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> <strong>1.</strong> Créez votre compte</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> <strong>2.</strong> Fournissez vos pièces d'identité</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> <strong>3.</strong> Attendez la validation admin</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> <strong>4.</strong> Commencez à livrer !</li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer CTA -->
    <section class="bg-[#f4fbf7] py-16 px-6 text-center border-t border-gray-100">
        <h3 class="text-2xl font-bold mb-6 text-gray-800">Prêt à rejoindre l'aventure ?</h3>
        <a href="{{ route('livreur.signup') }}" class="inline-block bg-[#27ae60] hover:bg-[#1e8449] text-white font-bold uppercase px-8 py-4 rounded-xl shadow-lg transition-colors">
            Postuler en tant que livreur maintenant
        </a>
    </section>

    @include('partials.footer')

</body>
</html>
