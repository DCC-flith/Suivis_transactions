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

            // Relations
            $table->foreignId('partenaire_id')
                ->constrained('partenaires')
                ->onDelete('cascade');

            $table->foreignId('fichier_import_id')
                ->constrained('fichier_imports')
                ->onDelete('cascade');

            // Colonnes issues du fichier
            $table->string('reference')->unique();
            $table->string('numero_compteur', 50);
            $table->dateTime('date_transaction');

            $table->string('unite', 20);
            $table->string('operateur', 20);

            $table->string('numero_recu', 50)->nullable();
            $table->decimal('kwh', 10, 2)->nullable();
            $table->decimal('montant_achat', 10, 2);

            $table->string('jeton', 100)->nullable();
            $table->boolean('echec')->default(false);

            $table->string('client');

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('date_transaction');
            $table->index('numero_compteur');
            $table->index('operateur');
            $table->index('echec');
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
