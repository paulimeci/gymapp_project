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
        Schema::create('act_program_varianti', function (Blueprint $table) {
            $table->id();
            // Lidhja me tabelën tënde reale të programeve:
            $table->foreignId('program_id')
                ->constrained('excs_programet_e_stervitjes')
                ->cascadeOnDelete();

            $table->string('name');
            $table->unsignedTinyInteger('days_per_week')->nullable();
            $table->unsignedTinyInteger('cycle_length');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('act_program_varianti');
    }
};
