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
        Schema::create('demandes_stage', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('objet');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('statut')->default('SOUMISE');
            $table->text('motif')->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_stage_id')->constrained('demandes_stage')->cascadeOnDelete();
            $table->string('type_document');
            $table->string('nom_original');
            $table->string('chemin_fichier');
            $table->string('extension', 20);
            $table->unsignedBigInteger('taille');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('demandes_stage');
    }
};
