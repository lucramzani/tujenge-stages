<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demandes_stage', function (Blueprint $table) {
            if (! Schema::hasColumn('demandes_stage', 'date_debut_stage')) {
                $table->date('date_debut_stage')->nullable()->after('date_fin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('demandes_stage', function (Blueprint $table) {
            if (Schema::hasColumn('demandes_stage', 'date_debut_stage')) {
                $table->dropColumn('date_debut_stage');
            }
        });
    }
};
