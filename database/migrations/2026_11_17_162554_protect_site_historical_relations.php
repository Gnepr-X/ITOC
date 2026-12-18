<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Accès Wi-Fi
        Schema::table('acces_wifis', function (Blueprint $table) {
            $table->dropForeign('acces_wifis_site_id_foreign');
        });

        Schema::table('acces_wifis', function (Blueprint $table) {
            $table->foreign('site_id', 'acces_wifis_site_id_foreign')
                ->references('id')->on('sites')->restrictOnDelete();
        });

        // Alarmes
        Schema::table('alarmes', function (Blueprint $table) {
            $table->dropForeign('alarmes_site_id_foreign');
        });

        Schema::table('alarmes', function (Blueprint $table) {
            $table->foreign('site_id', 'alarmes_site_id_foreign')
                ->references('id')->on('sites')->restrictOnDelete();
        });

        // Attributions
        Schema::table('attributions', function (Blueprint $table) {
            $table->dropForeign('attributions_site_id_foreign');
        });

        Schema::table('attributions', function (Blueprint $table) {
            $table->foreign('site_id', 'attributions_site_id_foreign')
                ->references('id')->on('sites')->restrictOnDelete();
        });

        // Caméras
        Schema::table('cameras', function (Blueprint $table) {
            $table->dropForeign('cameras_site_id_foreign');
        });

        Schema::table('cameras', function (Blueprint $table) {
            $table->foreign('site_id', 'cameras_site_id_foreign')
                ->references('id')->on('sites')->restrictOnDelete();
        });

        // Équipements
        Schema::table('equipements', function (Blueprint $table) {
            $table->dropForeign('equipements_site_id_foreign');
        });

        Schema::table('equipements', function (Blueprint $table) {
            $table->foreign('site_id', 'equipements_site_id_foreign')
                ->references('id')->on('sites')->restrictOnDelete();
        });

        // Interventions
        Schema::table('interventions', function (Blueprint $table) {
            $table->dropForeign('interventions_site_id_foreign');
        });

        Schema::table('interventions', function (Blueprint $table) {
            $table->foreign('site_id', 'interventions_site_id_foreign')
                ->references('id')->on('sites')->restrictOnDelete();
        });

        // Ressources
        Schema::table('ressources', function (Blueprint $table) {
            $table->dropForeign('ressources_site_id_foreign');
        });

        Schema::table('ressources', function (Blueprint $table) {
            $table->foreign('site_id', 'ressources_site_id_foreign')
                ->references('id')->on('sites')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Retour aux règles CASCADE précédentes.

        Schema::table('acces_wifis', function (Blueprint $table) {
            $table->dropForeign('acces_wifis_site_id_foreign');
            $table->foreign('site_id', 'acces_wifis_site_id_foreign')
                ->references('id')->on('sites')->cascadeOnDelete();
        });

        Schema::table('alarmes', function (Blueprint $table) {
            $table->dropForeign('alarmes_site_id_foreign');
            $table->foreign('site_id', 'alarmes_site_id_foreign')
                ->references('id')->on('sites')->cascadeOnDelete();
        });

        Schema::table('attributions', function (Blueprint $table) {
            $table->dropForeign('attributions_site_id_foreign');
            $table->foreign('site_id', 'attributions_site_id_foreign')
                ->references('id')->on('sites')->cascadeOnDelete();
        });

        Schema::table('cameras', function (Blueprint $table) {
            $table->dropForeign('cameras_site_id_foreign');
            $table->foreign('site_id', 'cameras_site_id_foreign')
                ->references('id')->on('sites')->cascadeOnDelete();
        });

        Schema::table('equipements', function (Blueprint $table) {
            $table->dropForeign('equipements_site_id_foreign');
            $table->foreign('site_id', 'equipements_site_id_foreign')
                ->references('id')->on('sites')->cascadeOnDelete();
        });

        Schema::table('interventions', function (Blueprint $table) {
            $table->dropForeign('interventions_site_id_foreign');
            $table->foreign('site_id', 'interventions_site_id_foreign')
                ->references('id')->on('sites')->cascadeOnDelete();
        });

        Schema::table('ressources', function (Blueprint $table) {
            $table->dropForeign('ressources_site_id_foreign');
            $table->foreign('site_id', 'ressources_site_id_foreign')
                ->references('id')->on('sites')->cascadeOnDelete();
        });
    }
};