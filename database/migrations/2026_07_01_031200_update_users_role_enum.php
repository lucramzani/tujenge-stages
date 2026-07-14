<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE users MODIFY role ENUM('admin', 'drh', 'chef_departement', 'encadreur', 'stagiaire') NOT NULL DEFAULT 'stagiaire'"
        );
    }

    public function down(): void
    {
        DB::statement(
            "ALTER TABLE users MODIFY role ENUM('admin', 'drh', 'chef_departement', 'encadreur', 'stagiaire') NOT NULL DEFAULT 'stagiaire'"
        );
    }
};
