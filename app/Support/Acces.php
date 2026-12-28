<?php

namespace App\Support;

/**
 * Connexions séparées par rôle : un même navigateur peut être connecté
 * en même temps comme client, livreur et admin sans que l'un déconnecte l'autre.
 */
class Acces
{
    public const ROLES = ['client', 'livreur', 'admin'];

    public static function connecter(string $role, int $id, string $nom): void
    {
        session(["auth_{$role}_id" => $id, "auth_{$role}_nom" => $nom]);
    }

    public static function deconnecter(string $role): void
    {
        session()->forget(["auth_{$role}_id", "auth_{$role}_nom"]);
    }

    public static function id(string $role): ?int
    {
        $v = session("auth_{$role}_id");

        return $v ? (int) $v : null;
    }

    public static function nom(string $role): ?string
    {
        return session("auth_{$role}_nom");
    }

    public static function connecte(string $role): bool
    {
        return self::id($role) !== null;
    }

    /** Rôle affiché dans l'en-tête du site public (client en priorité). */
    public static function roleVisible(): string
    {
        foreach (self::ROLES as $role) {
            if (self::connecte($role)) {
                return $role;
            }
        }

        return '';
    }
}
