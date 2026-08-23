<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fruits & Légumes', 'slug' => 'fruits-legumes'],
            ['name' => 'Viandes & Poissons', 'slug' => 'viandes-poissons'],
            ['name' => 'Jus & Bio', 'slug' => 'jus-bio'],
            ['name' => 'Épices', 'slug' => 'epices'],
            ['name' => 'Packs', 'slug' => 'packs'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
