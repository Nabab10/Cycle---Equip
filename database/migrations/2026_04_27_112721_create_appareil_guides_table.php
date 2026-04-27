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
        Schema::create('appareil_guides', function (Blueprint $table) {
    $table->id();
    $table->uuid('appareil_id'); //  UUID ici
    $table->string('file_path');
    $table->string('file_name')->nullable();
    $table->timestamps();

    $table->foreign('appareil_id')
          ->references('id')
          ->on('appareils')
          ->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appareil_guides');
    }
};
