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
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
            $table->string('numero_compteur', 50);
            $table->string('reference_transaction', 100)->unique();
            $table->string('numero_recu', 50)->nullable();
            $table->dateTime('date_transaction');
            $table->decimal('montant', 10, 2);
            $table->decimal('kwh', 10, 2)->nullable();
            $table->string('jeton', 100)->nullable();
            $table->enum('statut', ['reussie', 'echouee', 'en_attente'])->default('en_attente');
            $table->text('message_erreur')->nullable();
            $table->string('operateur_unite', 50)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('reference_transaction');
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
