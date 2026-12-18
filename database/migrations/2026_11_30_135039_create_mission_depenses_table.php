<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_depenses', function (Blueprint $table) {
            $table->id();

            // Référence unique de la dépense
            $table->string('reference')->unique();

            // Mission concernée
            $table->foreignId('mission_id')
                ->constrained('missions')
                ->restrictOnDelete();

            // Technicien ayant effectué la dépense
            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('employees')
                ->restrictOnDelete();

            // Catégorie
            $table->enum('categorie', [
                'transport',
                'hebergement',
                'restauration',
                'achat_materiel',
                'autres_frais',
            ]);

            // Détails financiers
            $table->string('designation');
            $table->decimal('montant', 15, 2);
            $table->date('date_depense');

            // Informations complémentaires
            $table->string('fournisseur')->nullable();
            $table->string('numero_justificatif')->nullable();
            $table->text('justificatif')->nullable();
            $table->text('notes')->nullable();

            // Utilisateur ayant enregistré la dépense
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('categorie');
            $table->index('date_depense');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_depenses');
    }
};