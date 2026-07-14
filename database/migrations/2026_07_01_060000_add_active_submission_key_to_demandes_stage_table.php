<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demandes_stage', function (Blueprint $table) {
            if (! Schema::hasColumn('demandes_stage', 'active_submission_key')) {
                $table->unsignedBigInteger('active_submission_key')->nullable()->after('statut');
            }

            if (! $this->indexExists('demandes_stage', 'demandes_stage_user_statut_index')) {
                $table->index(['user_id', 'statut'], 'demandes_stage_user_statut_index');
            }

            if (! $this->indexExists('demandes_stage', 'demandes_stage_statut_index')) {
                $table->index('statut', 'demandes_stage_statut_index');
            }
        });

        DB::statement(
            'UPDATE demandes_stage
             SET active_submission_key = CASE
                WHEN statut IN ("SOUMISE", "EN_ATTENTE_DRH") THEN user_id
                ELSE NULL
             END'
        );

        if (! $this->indexExists('demandes_stage', 'demandes_stage_active_submission_key_unique')) {
            DB::statement(
                'CREATE UNIQUE INDEX demandes_stage_active_submission_key_unique
                 ON demandes_stage (active_submission_key)'
            );
        }
    }

    public function down(): void
    {
        if ($this->indexExists('demandes_stage', 'demandes_stage_active_submission_key_unique')) {
            DB::statement('DROP INDEX demandes_stage_active_submission_key_unique ON demandes_stage');
        }

        Schema::table('demandes_stage', function (Blueprint $table) {
            if (Schema::hasColumn('demandes_stage', 'active_submission_key')) {
                $table->dropColumn('active_submission_key');
            }

            if ($this->indexExists('demandes_stage', 'demandes_stage_user_statut_index')) {
                $table->dropIndex('demandes_stage_user_statut_index');
            }

            if ($this->indexExists('demandes_stage', 'demandes_stage_statut_index')) {
                $table->dropIndex('demandes_stage_statut_index');
            }
        });
    }

    private function indexExists(string $table, string $index): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $index)
            ->exists();
    }
};
