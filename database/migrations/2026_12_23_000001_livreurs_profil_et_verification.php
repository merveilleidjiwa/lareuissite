<?php

use App\Models\Livreur;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livreurs', function (Blueprint $table) {
            // Le livreur peut se mettre « hors service » : il ne reçoit alors plus de courses.
            $table->boolean('disponible')->default(true)->after('statut');
            // Vérification d'identité : on garde la trace de la décision, pas des documents.
            $table->string('motif_refus')->nullable()->after('photo_selfie');
            $table->timestamp('identite_verifiee_at')->nullable()->after('motif_refus');
            $table->unsignedBigInteger('identite_verifiee_par')->nullable()->after('identite_verifiee_at');
        });

        // Purge unique : les documents des livreurs dont la candidature a déjà été traitée ne sont plus conservés.
        Livreur::where('statut', '!=', 'en_attente')->get()->each(function (Livreur $l) {
            Storage::disk('local')->deleteDirectory("livreurs/{$l->id}");
            $l->forceFill(['photo_id' => null, 'photo_selfie' => null])->save();
        });
    }

    public function down(): void
    {
        Schema::table('livreurs', function (Blueprint $table) {
            $table->dropColumn(['disponible', 'motif_refus', 'identite_verifiee_at', 'identite_verifiee_par']);
        });
    }
};
