<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom', 'description', 'prix', 'image', 'categorie', 'sous_categorie',
        'tarifs', 'statut', 'en_stock', 'unite_mesure', 'quantite_mesure',
        'en_promo', 'nom_promo', 'pourcentage_promo',
    ];

    protected $casts = [
        'tarifs' => 'array',
        'en_stock' => 'boolean',
        'en_promo' => 'boolean',
    ];
}
