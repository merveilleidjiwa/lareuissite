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

    /** Connecté en admin ET le compte existe toujours : un admin supprimé est coupé tout de suite. */
    public static function adminValide(): bool
    {
        if (!self::connecte('admin')) {
            return false;
        }
        if (\App\Models\Admin::whereKey(self::id('admin'))->exists()) {
            return true;
        }
        self::deconnecter('admin');

        return false;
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
