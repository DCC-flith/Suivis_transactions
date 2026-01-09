<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fichier_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partenaire_id')->constrained('partenaires')->onDelete('cascade');
            $table->string('nom_fichier');
            $table->string('chemin_fichier');
            $table->date('date_import');
            $table->json('metadata')->nullable();
            $table->integer('nb_lignes_total')->default(0);
            $table->integer('nb_lignes_importees')->default(0);
            $table->integer('nb_lignes_rejetees')->default(0);
            $table->enum('statut', ['en_cours', 'termine', 'erreur'])->default('en_cours');
            $table->text('erreurs')->nullable();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->timestamps();

            $table->index('date_import');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fichier_imports');
    }
};
