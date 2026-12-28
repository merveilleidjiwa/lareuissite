<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Categorie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Catégories de référence (noms utilisés par le code du site, à adapter dans cette liste si besoin).
        $categories = [
            'Fruits et Légumes',
            'Viandes et Poissons',
            'Jus Naturels et Bio',
            'Packs',
            'Packs Sur Mesure',
            'Packs Promo',
        ];

        foreach ($categories as $nom) {
            Categorie::firstOrCreate(['slug' => Str::slug($nom)], ['name' => $nom]);
        }

        // Compte admin DE TEST — créé uniquement en environnement local.
        // À supprimer / remplacer avant toute mise en ligne.
        if (app()->environment('local', 'testing')) {
            Admin::firstOrCreate(
                ['email' => 'admin@lareussite.test'],
                ['name' => 'Admin Test', 'password' => Hash::make('password')]
            );
        }
    }
}
