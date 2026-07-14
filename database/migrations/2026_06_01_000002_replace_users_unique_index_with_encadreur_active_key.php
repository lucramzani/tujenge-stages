<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_role_name_is_active_unique');
        });

        DB::statement('ALTER TABLE users ADD COLUMN encadreur_active_key VARCHAR(255) GENERATED ALWAYS AS (CASE WHEN role = "encadreur" AND is_active = 1 THEN LOWER(name) ELSE NULL END) STORED');
        DB::statement('CREATE UNIQUE INDEX users_encadreur_active_key_unique ON users (encadreur_active_key)');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX users_encadreur_active_key_unique ON users');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('encadreur_active_key');
            $table->unique(['role', 'name', 'is_active'], 'users_role_name_is_active_unique');
        });
    }
};
