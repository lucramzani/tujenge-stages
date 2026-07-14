<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attestations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affectation_id')->unique()->constrained('affectations')->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_emission');
            $table->foreignId('cree_par')->constrained('users')->restrictOnDelete();
            $table->string('chemin_pdf');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attestations');
    }
};
