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
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partenaire_id')->nullable()->constrained('partenaires')->onDelete('cascade');
            $table->enum('type', ['transaction_echouee', 'fichier_import', 'anomalie', 'autre']);
            $table->string('titre');
            $table->text('message');
            $table->enum('priorite', ['basse', 'moyenne', 'haute'])->default('moyenne');
            $table->boolean('lu')->default(false);
            $table->dateTime('date_alerte');
            $table->timestamps();

            $table->index('lu');
            $table->index('date_alerte');
            $table->index(['partenaire_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
