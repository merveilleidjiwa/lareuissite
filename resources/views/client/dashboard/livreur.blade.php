<?php
if (!isset($missions)) $missions = [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Livreur - La Réussite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen relative">
    
    <!-- Header -->
    <header class="p-4 flex justify-between items-center mb-4 sticky top-0 bg-gray-900/90 backdrop-blur z-40 border-b border-gray-800">
        <h1 class="flex flex-col justify-center">
            <div class="flex items-baseline">
                <span class="text-3xl font-brand text-[#27ae60] leading-none">La Réussite</span>
                <span class="text-xl font-black uppercase text-[#27ae60] ml-2">Livreur</span>
            </div>
            <span class="text-[0.55rem] text-[#F9A825] uppercase tracking-[0.25em] font-black pl-1 mt-0.5">Agronomique</span>
        </h1>
        <div class="flex items-center gap-4">
            <span class="bg-{{ $isActive ? 'green' : 'orange' }}-500/20 text-{{ $isActive ? 'green' : 'orange' }}-500 px-3 py-1 rounded-full text-[10px] font-bold animate-pulse font-mono uppercase">
                {{ $isActive ? 'Actif' : 'En Attente' }}
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-gray-500 text-xs hover:text-red-400 transition-colors"><i class="fas fa-sign-out-alt"></i> Quitter</button>
            </form>
        </div>
    </header>

    @if(!$isActive)
        <!-- Écran de blocage (Compte non confirmé) -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/95 backdrop-blur-md">
            <div class="bg-gray-800 p-8 md:p-12 rounded-[30px] shadow-2xl text-center max-w-md border-t-4 border-orange-500 relative overflow-hidden">
                <i class="fas fa-user-clock text-6xl text-orange-500 mb-6 animate-pulse"></i>
                <h2 class="text-2xl font-black text-white uppercase mb-4">Candidature en cours d'examen</h2>
                <p class="text-gray-400 text-sm leading-relaxed mb-8">
                    Votre compte a bien été créé et vos photos ont été transmises. Vous devez attendre la confirmation par l'administration avant de pouvoir accéder aux missions de livraison.
                </p>
                <div class="bg-gray-900/50 rounded-xl p-4 border border-gray-700">
                    <p class="text-xs text-orange-400 font-bold uppercase"><i class="fas fa-info-circle mr-1"></i> Que faire maintenant ?</p>
                    <p class="text-gray-500 text-xs mt-2">Revenez consulter cette page plus tard. Dès que votre profil sera validé, vous aurez directement accès aux livraisons.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-8">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white text-xs font-bold uppercase tracking-widest transition-colors">
                        Se déconnecter
                    </button>
                </form>
            </div>
        </div>
    @else
        <!-- Dashboard Normal (Compte confirmé) -->
        <main class="space-y-4 p-4 max-w-3xl mx-auto">
            <h2 class="text-xl font-bold uppercase text-gray-300 mb-6"><i class="fas fa-clipboard-list mr-2"></i> Missions en cours</h2>
            
            <?php if(empty($missions)): ?>
                <div class="text-center py-20 opacity-30">
                    <i class="fas fa-motorcycle text-6xl mb-4"></i>
                    <p class="uppercase font-bold text-xs tracking-widest">Aucune mission en cours</p>
                </div>
            <?php else: foreach($missions as $m): ?>
                <div class="bg-gray-800 p-6 rounded-[30px] border-l-4 border-[#27ae60] shadow-2xl animate-fade-up">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Destination</p>
                            <h2 class="text-lg font-black uppercase text-white"><?php echo htmlspecialchars($m['quartier']); ?></h2>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400 italic"><?php echo (strpos($m['statut'], 'PAYÉ') !== false) ? '✅ Déjà payé' : 'Total à encaisser'; ?></p>
                            <p class="text-xl font-black text-[#27ae60]"><?php echo $m['total']; ?> F</p>
                        </div>
                    </div>

                    <div class="bg-black/20 p-4 rounded-2xl mb-6 text-xs text-gray-300">
                        <p class="font-bold mb-1 uppercase text-[9px] text-[#27ae60]">Détails du colis :</p>
                        <?php 
                            $details = json_decode($m['details'] ?? '[]', true) ?? [];
                            foreach($details as $item) { 
                                $nomProd = $item['product']['nom'] ?? 'Article';
                                $det = $item['details'] ?? '';
                                echo "• " . htmlspecialchars($nomProd) . " (" . htmlspecialchars($det) . ")<br>"; 
                            }
                        ?>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="id_commande" value="<?php echo $m['id']; ?>">
                        <button type="submit" name="finaliser_livraison" class="w-full bg-[#27ae60] py-4 rounded-2xl font-black uppercase tracking-widest text-sm shadow-lg active:scale-95 transition-all">
                            <i class="fas fa-check-circle mr-2"></i> Terminer la livraison
                        </button>
                    </form>
                </div>
            <?php endforeach; endif; ?>
        </main>
    @endif
</body>
</html>