<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('acces_wifis', function (Blueprint $table) {
            $table->enum('type_equipement', [
                'BOX',
                'VSAT',
                'POINT_ACCES'
            ])->default('BOX')->after('operateur');
        });

        // Identifier automatiquement les VSAT existants.
        DB::table('acces_wifis')
            ->where('nom_box', 'LIKE', '%VSAT%')
            ->update(['type_equipement' => 'VSAT']);

        // Identifier les points d'accès Wi-Fi internes.
        DB::table('acces_wifis')
            ->where('nom_box', 'LIKE', '%POINT D%ACCES%')
            ->update(['type_equipement' => 'POINT_ACCES']);
    }

    public function down(): void
    {
        Schema::table('acces_wifis', function (Blueprint $table) {
            $table->dropColumn('type_equipement');
        });
    }
};