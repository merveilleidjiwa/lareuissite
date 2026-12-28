<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->string('mode_paiement')->default('livraison')->after('paye'); // livraison | mobile_money
            $table->string('transaction_id')->nullable()->unique()->after('mode_paiement');
            $table->timestamp('paiement_verifie_at')->nullable()->after('transaction_id');
            $table->decimal('sous_total', 10, 2)->default(0)->after('total_amount');
            $table->decimal('distance_km', 6, 1)->nullable()->after('frais_livraison');
            $table->timestamp('accepte_at')->nullable();
            $table->timestamp('a_la_boutique_at')->nullable();
            $table->timestamp('recupere_at')->nullable();
        });

        // Remise en ordre des commandes déjà enregistrées avant cette migration.
        DB::table('commandes')->update(['sous_total' => DB::raw('total_amount - frais_livraison')]);
        DB::table('commandes')->where('paye', true)->update(['mode_paiement' => 'mobile_money']);

        // Un jeu de jetons de réinitialisation par type de compte (l'email peut exister dans plusieurs tables).
        foreach (['livreur_password_reset_tokens', 'admin_password_reset_tokens'] as $nom) {
            Schema::create($nom, function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('livreur_password_reset_tokens');
        Schema::dropIfExists('admin_password_reset_tokens');

        Schema::table('commandes', function (Blueprint $table) {
            $table->dropUnique(['transaction_id']);
            $table->dropColumn([
                'mode_paiement', 'transaction_id', 'paiement_verifie_at', 'sous_total',
                'distance_km', 'accepte_at', 'a_la_boutique_at', 'recupere_at',
            ]);
        });
    }
};
