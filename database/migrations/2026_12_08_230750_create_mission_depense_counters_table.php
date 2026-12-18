<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_depense_counters', function (Blueprint $table) {
            $table->id();

            $table->unsignedSmallInteger('annee')->unique();

            $table->unsignedInteger('dernier_numero')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_depense_counters');
    }
};