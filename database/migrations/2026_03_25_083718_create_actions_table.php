<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('appareil_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('categorie');
            $table->string('intervenant')->nullable();
            $table->string('resultat')->nullable();
            $table->string('decision')->nullable();
            $table->string('piece')->nullable();
            $table->date('date_action')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actions');
    }
};
