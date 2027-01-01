<?php

namespace App\Support;

class StatutCommande
{
    public const EN_ATTENTE = 'En attente';
    public const PREPARATION = 'En préparation';
    public const PROPOSEE = 'En recherche de livreur';
    public const ASSIGNEE = 'Assignée'; // anciennes commandes : à renvoyer aux livreurs

    /** Minutes sans réponse avant d'alerter l'admin. */
    public const DELAI_ALERTE = 10;
    public const VERS_BOUTIQUE = 'Livreur en route vers la boutique';
    public const A_LA_BOUTIQUE = 'Livreur à la boutique';
    public const COLIS_REMIS = 'Colis remis au livreur'; // confirmé par la boutique
    public const EN_LIVRAISON = 'En cours de livraison';
    public const LIVREE = 'Livré';
    public const ANNULEE = 'Annulée';
    public const REMBOURSEE = 'Remboursée';

    /** Statuts où la commande est entre les mains d'un livreur. */
    public const MISSION = [self::VERS_BOUTIQUE, self::A_LA_BOUTIQUE, self::COLIS_REMIS, self::EN_LIVRAISON];

    /** Le client ne peut plus annuler dès que la préparation commence. */
    public const ANNULABLE = [self::EN_ATTENTE];

    public static function libelleClient(string $statut): string
    {
        return match ($statut) {
            self::EN_ATTENTE => 'Commande reçue — en attente de prise en charge',
            self::PREPARATION => 'Votre colis est en préparation 🧺',
            self::PROPOSEE => 'Colis prêt — nous cherchons un livreur',
            self::ASSIGNEE => 'Un livreur a été désigné pour votre commande',
            self::VERS_BOUTIQUE => 'Le livreur va récupérer votre commande à la boutique',
            self::A_LA_BOUTIQUE => 'Le livreur est à la boutique',
            self::COLIS_REMIS => 'Le livreur a reçu votre colis',
            self::EN_LIVRAISON => 'Votre commande est en route 🛵',
            self::LIVREE => 'Commande livrée ✅',
            self::ANNULEE => 'Commande annulée',
            self::REMBOURSEE => 'Commande annulée et remboursée',
            default => $statut,
        };
    }

    /** Le code est montré au client dès qu'un livreur est désigné. */
    public static function codeVisible(string $statut): bool
    {
        return in_array($statut, self::MISSION, true);
    }
}
