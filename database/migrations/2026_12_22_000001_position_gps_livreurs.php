<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livreurs', function (Blueprint $table) {
            $table->decimal('derniere_lat', 10, 7)->nullable();
            $table->decimal('derniere_lon', 10, 7)->nullable();
            $table->unsignedInteger('derniere_precision')->nullable();
            $table->timestamp('derniere_position_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('livreurs', function (Blueprint $table) {
            $table->dropColumn(['derniere_lat', 'derniere_lon', 'derniere_precision', 'derniere_position_at']);
        });
    }
};
