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
        Schema::create('partenaires', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('numero_caisse', 50)->nullable();
            $table->string('nom', 100);
            $table->enum('type', ['telecom', 'banque']);
            $table->string('email')->nullable();
            $table->string('mot_de_passe')->nullable();
            $table->string('telephone', 20)->nullable();
            $table->string('contact_nom', 100)->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partenaires');
    }
};
