<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competences', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('benevole_competence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('benevole_id')->constrained()->cascadeOnDelete();
            $table->foreignId('competence_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['benevole_id', 'competence_id']);
        });

        Schema::create('competence_mission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('competence_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['mission_id', 'competence_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competence_mission');
        Schema::dropIfExists('benevole_competence');
        Schema::dropIfExists('competences');
    }
};
