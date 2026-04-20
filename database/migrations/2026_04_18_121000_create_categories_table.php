<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('societe_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->timestamps();

            $table->unique(['societe_id', 'nom']);
        });

        Schema::table('appareils', function (Blueprint $table) {
            $table->foreignUuid('category_id')->nullable()->after('societe_id')->constrained('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appareils', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });

        Schema::dropIfExists('categories');
    }
};

