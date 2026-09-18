<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * La table `rapports` a été créée avec un schéma "simple" (type, date_rapport,
     * total_vente, graphique) jamais réellement utilisé : les vues, le contrôleur
     * et la génération automatique mensuelle (routes/console.php) attendent toutes
     * un schéma "riche" par partenaire/période. On aligne la table sur ce schéma.
     */
    public function up(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->string('titre')->after('type');
            $table->foreignId('partenaire_id')->nullable()->after('titre')
                ->constrained('partenaires')->nullOnDelete();
            $table->date('date_debut')->after('partenaire_id');
            $table->date('date_fin')->after('date_debut');
            $table->unsignedInteger('nb_transactions')->default(0)->after('date_fin');
            $table->unsignedInteger('nb_reussies')->default(0)->after('nb_transactions');
            $table->unsignedInteger('nb_echouees')->default(0)->after('nb_reussies');
            $table->decimal('montant_total', 14, 2)->default(0)->after('nb_echouees');

            $table->index(['partenaire_id', 'type']);
            $table->index('date_debut');
        });

        Schema::table('rapports', function (Blueprint $table) {
            $table->dropColumn(['date_rapport', 'total_vente', 'graphique']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->date('date_rapport')->nullable();
            $table->string('total_vente')->nullable();
            $table->string('graphique')->nullable();
        });

        Schema::table('rapports', function (Blueprint $table) {
            $table->dropConstrainedForeignId('partenaire_id');
            $table->dropColumn(['titre', 'date_debut', 'date_fin', 'nb_transactions', 'nb_reussies', 'nb_echouees', 'montant_total']);
        });
    }
};
