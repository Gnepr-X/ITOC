<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            // Supprimer les anciennes clés étrangères
            $table->dropForeign(['equipement_id']);
            $table->dropForeign(['site_id']);

            // Empêcher la suppression d'un équipement
            // possédant un historique de stock
            $table->foreign('equipement_id')
                ->references('id')
                ->on('equipements')
                ->restrictOnDelete();

            // Empêcher la suppression d'un site
            // possédant un historique de stock
            $table->foreign('site_id')
                ->references('id')
                ->on('sites')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->dropForeign(['equipement_id']);
            $table->dropForeign(['site_id']);

            // Restaurer le comportement initial en cas de rollback
            $table->foreign('equipement_id')
                ->references('id')
                ->on('equipements')
                ->cascadeOnDelete();

            $table->foreign('site_id')
                ->references('id')
                ->on('sites')
                ->cascadeOnDelete();
        });
    }
};