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
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partenaire_id')->nullable()->constrained('partenaires')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('type', ['quotidien', 'hebdomadaire', 'mensuel', 'personnalise']);
            $table->string('titre');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->integer('nb_transactions')->default(0);
            $table->decimal('montant_total', 12, 2)->default(0);
            $table->integer('nb_reussies')->default(0);
            $table->integer('nb_echouees')->default(0);
            $table->string('fichier_path')->nullable();
            $table->timestamps();

            $table->index(['date_debut', 'date_fin']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapports');
    }
};
