<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 2);
            $table->string('image')->nullable();
            $table->string('categorie')->nullable();
            $table->string('sous_categorie')->nullable();
            $table->json('tarifs')->nullable();
            $table->string('statut')->default('actif');
            $table->boolean('en_stock')->default(true);
            $table->string('unite_mesure')->default('g');
            $table->integer('quantite_mesure')->default(100);
            $table->boolean('en_promo')->default(false);
            $table->string('nom_promo')->nullable();
            $table->integer('pourcentage_promo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
