<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Protéger l'historique des attributions
        Schema::table('attributions', function (Blueprint $table) {
            $table->dropForeign('attributions_equipement_id_foreign');

            $table->foreign('equipement_id')
                ->references('id')
                ->on('equipements')
                ->restrictOnDelete();
        });

        // Protéger l'historique des interventions
        Schema::table('interventions', function (Blueprint $table) {
            $table->dropForeign('interventions_equipement_id_foreign');

            $table->foreign('equipement_id')
                ->references('id')
                ->on('equipements')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Restaurer les anciennes règles des interventions
        Schema::table('interventions', function (Blueprint $table) {
            $table->dropForeign('interventions_equipement_id_foreign');

            $table->foreign('equipement_id')
                ->references('id')
                ->on('equipements')
                ->nullOnDelete();
        });

        // Restaurer les anciennes règles des attributions
        Schema::table('attributions', function (Blueprint $table) {
            $table->dropForeign('attributions_equipement_id_foreign');

            $table->foreign('equipement_id')
                ->references('id')
                ->on('equipements')
                ->cascadeOnDelete();
        });
    }
};