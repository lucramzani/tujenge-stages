<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('users')
            ->where('role', 'encadreur')
            ->where('is_active', true)
            ->select('name', DB::raw('COUNT(*) as count'))
            ->groupBy('name')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('name');

        foreach ($duplicates as $name) {
            $activeEncadreurs = DB::table('users')
                ->join('encadreurs', 'users.id', '=', 'encadreurs.user_id')
                ->where('users.role', 'encadreur')
                ->where('users.is_active', true)
                ->where('users.name', $name)
                ->orderBy('users.created_at')
                ->select('users.id as user_id', 'encadreurs.id as encadreur_id')
                ->get();

            $activeEncadreurs->shift();

            foreach ($activeEncadreurs as $row) {
                DB::table('users')
                    ->where('id', $row->user_id)
                    ->update([
                        'is_active' => false,
                        'updated_at' => now(),
                    ]);

                DB::table('encadreurs')
                    ->where('id', $row->encadreur_id)
                    ->update([
                        'deleted_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unique(['role', 'name', 'is_active'], 'users_role_name_is_active_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_role_name_is_active_unique');
        });
    }
};
