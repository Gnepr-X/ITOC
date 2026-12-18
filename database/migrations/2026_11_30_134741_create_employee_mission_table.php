<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_mission', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_id')
                ->constrained('missions')
                ->cascadeOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Rôle du technicien dans la mission (optionnel)
            $table->string('role')->nullable();

            $table->timestamps();

            $table->unique(['mission_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_mission');
    }
};