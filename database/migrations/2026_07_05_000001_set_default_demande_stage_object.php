<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE demandes_stage MODIFY objet VARCHAR(255) NOT NULL DEFAULT 'demande de stage'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE demandes_stage MODIFY objet VARCHAR(255) NOT NULL");
    }
};
