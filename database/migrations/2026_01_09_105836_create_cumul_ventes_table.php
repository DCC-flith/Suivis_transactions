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
        Schema::create('cumul_ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partenaire_id')->constrained('partenaires')->onDelete('cascade');
            $table->string('nb_transactions')->default(0);
            $table->datetime('date_vente');
            $table->string('montant_total', 12, 2)->default(0);
            $table->string('nb_reussies')->default(0);
            $table->string('nb_echouees')->default(0);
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
