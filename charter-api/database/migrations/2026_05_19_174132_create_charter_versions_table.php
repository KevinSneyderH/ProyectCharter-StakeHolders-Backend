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
        Schema::create('charter_versions', function (Blueprint $table) {
    $table->id();

    $table->foreignId('project_charter_id')
        ->constrained()
        ->onDelete('cascade');

    $table->decimal('version', 3, 1);
    $table->string('made_by');
    $table->string('reviewed_by');
    $table->string('approved_by');

    $table->date('date');

    $table->text('reason')->nullable();

    $table->integer('sort_order')->default(0);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charter_versions');
    }
};
