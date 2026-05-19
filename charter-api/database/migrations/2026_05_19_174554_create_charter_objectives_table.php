<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charter_objectives', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_charter_id')->constrained()->onDelete('cascade');
    $table->string('concept');
    $table->text('objective');
    $table->text('success_criteria');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('charter_objectives');
    }
};