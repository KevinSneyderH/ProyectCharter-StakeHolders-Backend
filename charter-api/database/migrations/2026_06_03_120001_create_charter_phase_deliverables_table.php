<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charter_phase_deliverables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('charter_phase_id')
                ->constrained('charter_phases')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('responsible');
            $table->date('due_date');
            $table->string('priority', 20)->default('media');
            $table->string('status', 20)->default('pendiente');
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charter_phase_deliverables');
    }
};
