<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $drhRoleId = DB::table('roles')->where('name', 'drh')->value('id');
        $pcaRoleId = DB::table('roles')->where('name', 'pca')->value('id');

        if ($drhRoleId && $pcaRoleId) {
            DB::table('model_has_roles')
                ->where('role_id', $pcaRoleId)
                ->update(['role_id' => $drhRoleId]);

            DB::table('roles')->where('id', $pcaRoleId)->delete();
        }

        DB::table('users')
            ->where('role', 'pca')
            ->update(['role' => 'drh']);

        DB::statement(
            "ALTER TABLE users MODIFY role ENUM('admin', 'drh', 'chef_departement', 'encadreur', 'stagiaire') NOT NULL DEFAULT 'stagiaire'"
        );
    }

    public function down(): void
    {
        DB::statement(
            "ALTER TABLE users MODIFY role ENUM('admin', 'drh', 'pca', 'chef_departement', 'encadreur', 'stagiaire') NOT NULL DEFAULT 'stagiaire'"
        );
    }
};
