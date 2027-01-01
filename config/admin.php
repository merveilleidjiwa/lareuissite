<?php

return [
    // Email de l'administrateur principal (le seul qui peut supprimer les autres).
    // Vide : c'est le compte le plus ancien.
    'principal' => env('ADMIN_PRINCIPAL_EMAIL'),
];
