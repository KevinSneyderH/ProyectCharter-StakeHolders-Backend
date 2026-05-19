<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charter_organizations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_charter_id')
                ->constrained('project_charters')
                ->onDelete('cascade');

            $table->string('name_or_group');

            $table->text('role');

            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charter_organizations');
    }
};