<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('acces_wifis', function (Blueprint $table) {
            $table->text('mot_de_passe')->change();
        });
    }

    public function down(): void
    {
        $longueurMax = \Illuminate\Support\Facades\DB::table('acces_wifis')
            ->selectRaw('MAX(CHAR_LENGTH(mot_de_passe)) as longueur_max')
            ->value('longueur_max');

        if ($longueurMax > 255) {
            throw new \RuntimeException(
                'Rollback impossible : certains mots de passe dépassent 255 caractères.'
            );
        }

        Schema::table('acces_wifis', function (Blueprint $table) {
            $table->string('mot_de_passe', 255)->change();
        });
    }
};