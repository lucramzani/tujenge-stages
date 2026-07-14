<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE affectations MODIFY encadreur_id BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('UPDATE affectations SET encadreur_id = (SELECT id FROM encadreurs LIMIT 1) WHERE encadreur_id IS NULL');
        DB::statement('ALTER TABLE affectations MODIFY encadreur_id BIGINT UNSIGNED NOT NULL');
    }
};
