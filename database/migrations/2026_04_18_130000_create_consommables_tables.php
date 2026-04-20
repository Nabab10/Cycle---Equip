<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consommables', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('societe_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('unite')->nullable();
            $table->decimal('stock_initial', 12, 2)->default(0);
            $table->decimal('stock_actuel', 12, 2)->default(0);
            $table->date('date_enregistrement');
            $table->timestamps();
        });

        Schema::create('consommable_mouvements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('consommable_id')->constrained('consommables')->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', ['entree', 'sortie']);
            $table->decimal('quantite', 12, 2);
            $table->date('date_mouvement');
            $table->string('motif')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consommable_mouvements');
        Schema::dropIfExists('consommables');
    }
};

