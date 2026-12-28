<?php

namespace App\Support;

use App\Models\Produit;
use InvalidArgumentException;

/**
 * Recalcule le panier côté serveur : le navigateur n'envoie que le produit et les
 * options choisies, jamais un prix. Même logique que calculateModalPrice() de script.js.
 */
class PrixPanier
{
    /** @return array{lignes: array<int, array>, sous_total: int} */
    public static function calculer(array $lignes): array
    {
        if (count($lignes) === 0) {
            throw new InvalidArgumentException('Le panier est vide.');
        }

        $resultat = [];
        $sousTotal = 0;

        foreach ($lignes as $l) {
            $produit = Produit::find($l['product_id'] ?? 0);

            if (!$produit || $produit->statut !== 'actif') {
                throw new InvalidArgumentException("Un produit de votre panier n'est plus disponible.");
            }
            if (!$produit->en_stock) {
                throw new InvalidArgumentException("« {$produit->nom} » est en rupture de stock.");
            }

            $o = is_array($l['options'] ?? null) ? $l['options'] : [];
            $coef = ($produit->en_promo && $produit->pourcentage_promo) ? 1 - ($produit->pourcentage_promo / 100) : 1;
            $tarifs = is_array($produit->tarifs) ? $produit->tarifs : [];
            $type = $o['type'] ?? '';

            if ($produit->categorie === 'Viandes et Poissons' && $produit->sous_categorie === 'viande') {
                if ($type === 'viande_vivant') {
                    $m = self::entier($o['males'] ?? 0, 0, 100);
                    $f = self::entier($o['femelles'] ?? 0, 0, 100);
                    if ($m + $f < 1) {
                        throw new InvalidArgumentException("Choisissez au moins une bête pour « {$produit->nom} ».");
                    }
                    $prix = $m * self::arrondi(($tarifs['male'] ?? 0) * $coef) + $f * self::arrondi(($tarifs['femelle'] ?? 0) * $coef);
                    $details = "Vivant ({$m} Mâle(s), {$f} Femelle(s))";
                } elseif ($type === 'viande_abattu') {
                    $kg = self::poids($o['kg'] ?? 0);
                    $prix = $kg * self::arrondi(($tarifs['abattu'] ?? $produit->prix) * $coef);
                    $details = "Abattu ({$kg} kg) - Découpe: ".self::texte($o['decoupe'] ?? '');
                } else {
                    throw new InvalidArgumentException("Options invalides pour « {$produit->nom} ».");
                }
            } elseif ($produit->categorie === 'Viandes et Poissons' && $produit->sous_categorie === 'poisson') {
                $kg = self::poids($o['kg'] ?? 0);
                $prix = $kg * self::arrondi((float) $produit->prix * $coef);
                $details = "{$kg} kg - Découpe: ".self::texte($o['decoupe'] ?? '');
            } else {
                $qte = self::entier($o['qty'] ?? 0, 1, 100);
                $prix = $qte * self::arrondi((float) $produit->prix * $coef);
                $details = "Quantité: x{$qte}";
            }

            $prix = (int) round($prix);
            $sousTotal += $prix;
            $resultat[] = [
                'product' => ['id' => $produit->id, 'nom' => $produit->nom],
                'details' => $details,
                'prix' => $prix,
                'options' => $o,
            ];
        }

        return ['lignes' => $resultat, 'sous_total' => $sousTotal];
    }

    private static function arrondi(float $v): float
    {
        return round($v);
    }

    private static function entier(mixed $v, int $min, int $max): int
    {
        if (!is_numeric($v) || (int) $v != $v) {
            throw new InvalidArgumentException('Quantité invalide.');
        }
        $v = (int) $v;
        if ($v < $min || $v > $max) {
            throw new InvalidArgumentException("Quantité hors limites ({$min} à {$max}).");
        }

        return $v;
    }

    private static function poids(mixed $v): float
    {
        if (!is_numeric($v) || $v < 0.5 || $v > 200) {
            throw new InvalidArgumentException('Poids invalide (0,5 à 200 kg).');
        }

        return round((float) $v, 2);
    }

    private static function texte(mixed $v): string
    {
        $t = trim(strip_tags((string) $v));

        return $t === '' ? 'Entier' : mb_substr($t, 0, 80);
    }
}
