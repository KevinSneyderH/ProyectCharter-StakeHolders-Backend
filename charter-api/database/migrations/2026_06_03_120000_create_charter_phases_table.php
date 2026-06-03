<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charter_phases', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_charter_id')
                ->constrained('project_charters')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('responsibles_count')->default(1);
            $table->string('status', 20)->default('pending');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charter_phases');
    }
};
