<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('act_user_programi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('program_id')
                ->constrained('excs_programet_e_stervitjes')
                ->cascadeOnDelete();
            $table->foreignId('program_variant_id')
                ->nullable()
                ->constrained('act_program_varianti')
                ->nullOnDelete();
            $table->date('started_at')->nullable();
            $table->unsignedInteger('current_day_number')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('act_user_programi');
    }
};
