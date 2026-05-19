<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charter_milestones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_charter_id')
                ->constrained('project_charters')
                ->onDelete('cascade');

            $table->string('name');

            $table->dateTime('scheduled_date');

            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charter_milestones');
    }
};