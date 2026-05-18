<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('benevole_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('assigned');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['mission_id', 'benevole_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};
