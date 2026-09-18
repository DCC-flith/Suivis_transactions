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
            $table->string('nom_fichier')->nullable()->after('fichier_source');
            $table->string('chemin_fichier')->nullable()->after('nom_fichier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fichier_imports', function (Blueprint $table) {
            $table->dropColumn(['nom_fichier', 'chemin_fichier']);
        });
    }
};
