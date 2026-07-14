<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('affectations', function (Blueprint $table) {
            if (! Schema::hasColumn('affectations', 'statut')) {
                $table->string('statut')->default('EN_COURS')->after('encadreur_id');
            }

            if (! Schema::hasColumn('affectations', 'termine_at')) {
                $table->timestamp('termine_at')->nullable()->after('statut');
            }
        });
    }

    public function down(): void
    {
        Schema::table('affectations', function (Blueprint $table) {
            if (Schema::hasColumn('affectations', 'termine_at')) {
                $table->dropColumn('termine_at');
            }

            if (Schema::hasColumn('affectations', 'statut')) {
                $table->dropColumn('statut');
            }
        });
    }
};
