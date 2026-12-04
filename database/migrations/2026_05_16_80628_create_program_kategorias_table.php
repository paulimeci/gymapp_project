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
        Schema::create('excs_program_kategoria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')
                ->constrained('excs_programet_e_stervitjes')
                ->cascadeOnDelete();
            $table->foreignId('kategoria_id')
                ->constrained('excs_kategorite')
                ->cascadeOnDelete();
            $table->unsignedInteger('radha')->default(1);
            $table->timestamps();

            $table->unique(['program_id', 'kategoria_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('excs_program_kategoria');
    }
};
