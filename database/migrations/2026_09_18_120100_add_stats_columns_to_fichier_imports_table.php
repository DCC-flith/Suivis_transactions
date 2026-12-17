<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fichier_imports', function (Blueprint $table) {
            $table->integer('nb_lignes_importees')->default(0)->after('nb_lignes_total');
            $table->integer('nb_lignes_rejetees')->default(0)->after('nb_lignes_importees');
            $table->json('erreurs')->nullable()->after('nb_lignes_rejetees');
            $table->dateTime('date_fin')->nullable()->after('erreurs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fichier_imports', function (Blueprint $table) {
            $table->dropColumn(['nb_lignes_importees', 'nb_lignes_rejetees', 'erreurs', 'date_fin']);
        });
    }
};
