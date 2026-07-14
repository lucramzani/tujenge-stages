<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('demandes_stage')) {
            return;
        }

        DB::table('demandes_stage')
            ->where('statut', 'TRANSMISE_PCA')
            ->update(['statut' => 'EN_ATTENTE_DRH']);

        if (! DB::getSchemaBuilder()->hasTable('historiques_demande')) {
            return;
        }

        DB::table('historiques_demande')
            ->where('statut_avant', 'TRANSMISE_PCA')
            ->update(['statut_avant' => 'EN_ATTENTE_DRH']);

        DB::table('historiques_demande')
            ->where('statut_apres', 'TRANSMISE_PCA')
            ->update(['statut_apres' => 'EN_ATTENTE_DRH']);
    }

    public function down(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('demandes_stage')) {
            return;
        }

        DB::table('demandes_stage')
            ->where('statut', 'EN_ATTENTE_DRH')
            ->update(['statut' => 'TRANSMISE_PCA']);

        if (! DB::getSchemaBuilder()->hasTable('historiques_demande')) {
            return;
        }

        DB::table('historiques_demande')
            ->where('statut_avant', 'EN_ATTENTE_DRH')
            ->update(['statut_avant' => 'TRANSMISE_PCA']);

        DB::table('historiques_demande')
            ->where('statut_apres', 'EN_ATTENTE_DRH')
            ->update(['statut_apres' => 'TRANSMISE_PCA']);
    }
};
