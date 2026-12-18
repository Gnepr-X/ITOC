<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Empêcher la suppression d'une ressource ayant des attributions.
        Schema::table('attributions', function (Blueprint $table) {
            $table->dropForeign('attributions_ressource_id_foreign');

            $table->foreign('ressource_id')
                ->references('id')
                ->on('ressources')
                ->restrictOnDelete();
        });

        // Empêcher la suppression d'une attribution ayant des restitutions.
        Schema::table('restitutions', function (Blueprint $table) {
            $table->dropForeign('restitutions_attribution_id_foreign');

            $table->foreign('attribution_id')
                ->references('id')
                ->on('attributions')
                ->restrictOnDelete();
        });

        // Conserver le lien entre les ressources et les interventions.
        Schema::table('interventions', function (Blueprint $table) {
            $table->dropForeign('interventions_ressource_id_foreign');

            $table->foreign('ressource_id')
                ->references('id')
                ->on('ressources')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            $table->dropForeign('interventions_ressource_id_foreign');

            $table->foreign('ressource_id')
                ->references('id')
                ->on('ressources')
                ->nullOnDelete();
        });

        Schema::table('restitutions', function (Blueprint $table) {
            $table->dropForeign('restitutions_attribution_id_foreign');

            $table->foreign('attribution_id')
                ->references('id')
                ->on('attributions')
                ->cascadeOnDelete();
        });

        Schema::table('attributions', function (Blueprint $table) {
            $table->dropForeign('attributions_ressource_id_foreign');

            $table->foreign('ressource_id')
                ->references('id')
                ->on('ressources')
                ->cascadeOnDelete();
        });
    }
};