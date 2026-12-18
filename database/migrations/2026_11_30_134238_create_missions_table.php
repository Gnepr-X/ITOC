<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();

            // Référence automatique
            $table->string('reference')->unique();

            // Informations générales
            $table->string('objet');
            $table->text('description')->nullable();

            // Site concerné
            $table->foreignId('site_id')
                ->nullable()
                ->constrained('sites')
                ->restrictOnDelete();

            // Employé demandeur
            $table->foreignId('demandeur_id')
                ->nullable()
                ->constrained('employees')
                ->restrictOnDelete();

            // Dates de mission
            $table->date('date_depart');
            $table->date('date_retour_prevue');
            $table->date('date_retour_effective')->nullable();

            // Transport
            $table->string('moyen_transport')->nullable();

            // Statut
            $table->enum('statut', [
                'en_attente',
                'validee',
                'en_cours',
                'terminee',
                'annulee',
            ])->default('en_attente');

            // Compte rendu
            $table->longText('rapport')->nullable();

            // Validation
            $table->foreignId('valide_par')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('date_validation')->nullable();

            // Créateur de la mission
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('statut');
            $table->index('date_depart');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};