<?php

namespace App\Support;

class Recherche
{
    /**
     * Chaque mot tapé doit se trouver dans au moins une des colonnes.
     * Les espaces du téléphone sont ignorés pour la comparaison.
     */
    public static function appliquer($requete, string $texte, array $colonnes, ?string $telephone = null)
    {
        foreach (preg_split('/\s+/', trim($texte), -1, PREG_SPLIT_NO_EMPTY) as $mot) {
            $requete->where(function ($q) use ($mot, $colonnes, $telephone) {
                foreach ($colonnes as $colonne) {
                    $q->orWhere($colonne, 'like', "%{$mot}%");
                }
                if ($telephone) {
                    $q->orWhereRaw("REPLACE({$telephone}, ' ', '') LIKE ?", ["%{$mot}%"]);
                }
            });
        }

        return $requete;
    }
}
