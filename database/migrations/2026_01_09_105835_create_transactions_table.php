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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partenaire_id')->constrained('partenaires')->onDelete('cascade');
            $table->dateTime('date_transaction');
            $table->string('numero_recu', 50)->nullable();
            $table->float('kwh', 10, 2)->nullable();
            $table->float('montant_achat', 10, 2);
            $table->string('jeton', 100)->nullable();
            $table->enum('statut', ['reussie', 'echouee', 'en_attente'])->default('en_attente');
            $table->timestamps();
            $table->softDeletes();

            
            $table->index('date_transaction');
            $table->index('statut');
            $table->index(['partenaire_id', 'date_transaction']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
