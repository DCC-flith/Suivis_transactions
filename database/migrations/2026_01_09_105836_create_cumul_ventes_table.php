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
        Schema::create('cumul_ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partenaire_id')->constrained('partenaires')->onDelete('cascade');
            $table->date('date_vente');
            $table->integer('nb_transactions')->default(0);
            $table->decimal('montant_total', 12, 2)->default(0);
            $table->decimal('kwh_total', 12, 2)->default(0);
            $table->integer('nb_reussies')->default(0);
            $table->integer('nb_echouees')->default(0);
            $table->decimal('taux_reussite', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['partenaire_id', 'date_vente']);
            $table->index('date_vente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cumul_ventes');
    }
};
