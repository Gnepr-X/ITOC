<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ajouter les nouveaux champs.
        // Le code est temporairement nullable car la table contient déjà des données.
        Schema::table('sites', function (Blueprint $table) {
            $table->string('code', 20)->nullable()->after('id');
            $table->string('email')->nullable()->after('telephone');
            $table->boolean('actif')->default(true)->after('email');
            $table->decimal('latitude', 10, 7)->nullable()->after('actif');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->text('notes')->nullable()->after('longitude');
        });

        // 2. Générer automatiquement un code pour chaque site existant.
        $sites = DB::table('sites')
            ->select('id')
            ->orderBy('id')
            ->get();

        foreach ($sites as $site) {
            DB::table('sites')
                ->where('id', $site->id)
                ->update([
                    'code' => 'SITE-' . str_pad(
                        $site->id,
                        3,
                        '0',
                        STR_PAD_LEFT
                    ),
                ]);
        }

        // 3. Rendre le code unique.
        Schema::table('sites', function (Blueprint $table) {
            $table->unique('code', 'sites_code_unique');
        });
    }

    public function down(): void
    {
        // Supprimer d'abord l'index unique.
        Schema::table('sites', function (Blueprint $table) {
            $table->dropUnique('sites_code_unique');
        });

        // Puis supprimer les champs ajoutés.
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn([
                'code',
                'email',
                'actif',
                'latitude',
                'longitude',
                'notes',
            ]);
        });
    }
};