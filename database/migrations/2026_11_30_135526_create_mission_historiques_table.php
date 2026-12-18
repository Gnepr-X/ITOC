<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_historiques', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_id')
                ->constrained('missions')
                ->cascadeOnDelete();

            $table->string('ancien_statut')->nullable();
            $table->string('nouveau_statut');

            $table->text('commentaire')->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('nouveau_statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_historiques');
    }
};