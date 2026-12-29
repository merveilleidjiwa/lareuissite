<?php

return [
    // Si false (défaut) : les articles se paient en ligne, seule la livraison se règle en espèces au livreur.
    // Mettre PAIEMENT_A_LA_LIVRAISON=true dans .env pour autoriser aussi le paiement des articles en espèces.
    'paiement_a_la_livraison' => (bool) env('PAIEMENT_A_LA_LIVRAISON', false),

    // Distance maximale livrée, à vol d'oiseau depuis la boutique. 0 = aucune limite.
    'distance_max_km' => (float) env('DISTANCE_MAX_KM', 500),
];
