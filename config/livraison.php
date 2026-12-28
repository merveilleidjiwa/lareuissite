<?php

return [
    // Si false (défaut) : les articles se paient en ligne, seule la livraison se règle en espèces au livreur.
    // Mettre PAIEMENT_A_LA_LIVRAISON=true dans .env pour autoriser aussi le paiement des articles en espèces.
    'paiement_a_la_livraison' => (bool) env('PAIEMENT_A_LA_LIVRAISON', false),
];
