<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consommables', function (Blueprint $table) {
            $table->decimal('seuil_alerte', 12, 2)->default(0)->after('stock_actuel');
        });
    }

    public function down(): void
    {
        Schema::table('consommables', function (Blueprint $table) {
            $table->dropColumn('seuil_alerte');
        });
    }
};

