<?php

namespace App\Support;

class StatutCommande
{
    public const EN_ATTENTE = 'En attente';
    public const ASSIGNEE = 'Assignée';
    public const VERS_BOUTIQUE = 'Livreur en route vers la boutique';
    public const A_LA_BOUTIQUE = 'Livreur à la boutique';
    public const EN_LIVRAISON = 'En cours de livraison';
    public const LIVREE = 'Livré';
    public const ANNULEE = 'Annulée';

    /** Statuts où la commande est entre les mains d'un livreur. */
    public const MISSION = [self::ASSIGNEE, self::VERS_BOUTIQUE, self::A_LA_BOUTIQUE, self::EN_LIVRAISON];

    /** Le client peut encore annuler tant que le livreur n'a pas accepté. */
    public const ANNULABLE = [self::EN_ATTENTE, self::ASSIGNEE];

    public static function libelleClient(string $statut): string
    {
        return match ($statut) {
            self::EN_ATTENTE => 'Commande reçue — en attente de prise en charge',
            self::ASSIGNEE => 'Un livreur a été désigné pour votre commande',
            self::VERS_BOUTIQUE => 'Le livreur va récupérer votre commande à la boutique',
            self::A_LA_BOUTIQUE => 'Le livreur est à la boutique',
            self::EN_LIVRAISON => 'Votre commande est en route 🛵',
            self::LIVREE => 'Commande livrée ✅',
            self::ANNULEE => 'Commande annulée',
            default => $statut,
        };
    }

    /** Le code est montré au client dès qu'un livreur est désigné. */
    public static function codeVisible(string $statut): bool
    {
        return in_array($statut, self::MISSION, true);
    }
}
