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
        Schema::create('appareils', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('societe_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('marque')->nullable();
            $table->string('provenance')->nullable();
            $table->string('entrepot')->nullable();
            $table->string('type')->nullable();
            $table->string('numero_serie')->nullable();
            $table->string('code_equipement')->nullable();
            $table->string('designation')->nullable();
            $table->string('domaine_mesure')->nullable();
            $table->string('plage_mesure')->nullable();
            $table->string('fournisseur')->nullable();

            $table->string('bon_commande')->nullable();
            $table->string('laboratoire')->nullable();
            $table->string('certificat_numero')->nullable();

            $table->date('date_certificat')->nullable();
            $table->integer('periodicite')->nullable();
            $table->date('date_reception')->nullable();
            $table->date('date_mise_service')->nullable();
            $table->json('photos')->nullable();

            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appareils');
    }
};