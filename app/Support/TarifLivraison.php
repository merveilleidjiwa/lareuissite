<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class TarifLivraison
{
    private const FICHIER = 'config/tarif_livraison.json';

    public const BOUTIQUE_LAT = 6.386000;     // test : Stade de l'Amitié, Cotonou
    public const BOUTIQUE_LON = 2.379333;
    public const FRAIS_MINIMUM = 100;          // minimum garanti, et forfait sous 1 km
    public const SEUIL_FORFAIT_KM = 1.0;
    public const FRAIS_SANS_POSITION = 0;      // position non partagée : prix fixé par le livreur à l'arrivée

    public static function prixKm(): int
    {
        if (!Storage::disk('local')->exists(self::FICHIER)) {
            return 100;
        }

        $data = json_decode(Storage::disk('local')->get(self::FICHIER), true);

        return (int) ($data['prix_km'] ?? 100);
    }

    public static function definir(int $prixKm): void
    {
        Storage::disk('local')->put(self::FICHIER, json_encode(['prix_km' => $prixKm]));
    }

    /** Distance à vol d'oiseau (formule de Haversine), en km. */
    public static function distanceKm(float $lat, float $lon): float
    {
        $r = 6371;
        $dLat = deg2rad($lat - self::BOUTIQUE_LAT);
        $dLon = deg2rad($lon - self::BOUTIQUE_LON);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad(self::BOUTIQUE_LAT)) * cos(deg2rad($lat)) * sin($dLon / 2) ** 2;

        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /** Arrondi à la cinquantaine la plus proche (la moitié monte). */
    public static function arrondir50(float $montant): int
    {
        return (int) (floor($montant / 50 + 0.5) * 50);
    }

    /**
     * Règles : moins de 1 km = 100 F ; sinon distance × prix/km avec 100 F minimum ;
     * résultat arrondi à la cinquantaine.
     *
     * @return array{distance: ?float, frais: int, position: bool}
     */
    public static function calculer(?float $lat, ?float $lon, ?int $prixKm = null): array
    {
        if ($lat === null || $lon === null) {
            return ['distance' => null, 'frais' => self::FRAIS_SANS_POSITION, 'position' => false];
        }

        $distance = self::distanceKm($lat, $lon);
        $prixKm ??= self::prixKm();

        $brut = $distance < self::SEUIL_FORFAIT_KM
            ? self::FRAIS_MINIMUM
            : max(self::FRAIS_MINIMUM, $distance * $prixKm);

        return [
            'distance' => round($distance, 1),
            'frais' => max(self::FRAIS_MINIMUM, self::arrondir50($brut)),
            'position' => true,
        ];
    }
}
