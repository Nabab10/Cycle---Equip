<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('entrepots', 'actif') && !Schema::hasColumn('entrepots', 'status')) {
            Schema::table('entrepots', function (Blueprint $table) {
                $table->renameColumn('actif', 'status');
            });
        } elseif (!Schema::hasColumn('entrepots', 'status')) {
            Schema::table('entrepots', function (Blueprint $table) {
                $table->tinyInteger('status')->default(1)->after('nom');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('entrepots', 'status') && !Schema::hasColumn('entrepots', 'actif')) {
            Schema::table('entrepots', function (Blueprint $table) {
                $table->renameColumn('status', 'actif');
            });
        }
    }
};
