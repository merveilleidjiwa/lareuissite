<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable()->index();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('livreur_id')->nullable()->constrained('livreurs')->onDelete('set null');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('frais_livraison', 10, 2)->default(0);
            // Valeurs utilisées : En attente | En cours de livraison | Livré | Annulée
            $table->string('status')->default('En attente');
            $table->boolean('paye')->default(false);
            $table->text('shipping_address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->json('details')->nullable();
            $table->string('code_confirmation', 6)->nullable();
            $table->timestamp('livree_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
