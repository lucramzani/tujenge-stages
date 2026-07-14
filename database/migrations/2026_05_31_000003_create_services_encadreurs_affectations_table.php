<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('nom')->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('encadreurs')) {
            Schema::create('encadreurs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->foreignId('service_id')->constrained()->restrictOnDelete();
                $table->unsignedInteger('capacite_max')->default(1);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('affectations')) {
            Schema::create('affectations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('demande_stage_id')->unique()->constrained('demandes_stage')->cascadeOnDelete();
                $table->foreignId('service_id')->constrained()->restrictOnDelete();
                $table->foreignId('encadreur_id')->constrained()->restrictOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectations');
        Schema::dropIfExists('encadreurs');
        Schema::dropIfExists('services');
    }
};
