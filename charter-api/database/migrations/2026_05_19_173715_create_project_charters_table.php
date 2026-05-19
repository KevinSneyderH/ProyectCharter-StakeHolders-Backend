<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_charters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('project_name');
            $table->string('project_acronym');

            $table->text('general_description');
            $table->string('location');
            $table->string('duration');

            $table->text('product_definition');
            $table->text('solution_architecture');
            $table->text('project_phases');

            $table->text('sponsor_requirements');
            $table->text('client_requirements');
            $table->text('functional_requirements');
            $table->text('non_functional_requirements');
            $table->text('quality_requirements');

            $table->string('pm_name');
            $table->string('pm_reports_to');
            $table->text('pm_authority');
            $table->text('pm_supervises');

            $table->string('total_budget');

            $table->string('sponsor_name');
            $table->string('sponsor_company');
            $table->string('sponsor_position');

            $table->date('sponsor_date');

            $table->string('status')->default('submitted');

            $table->decimal('score', 3, 1)->nullable();

            $table->text('general_feedback')->nullable();
            $table->text('feedback_product')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_charters');
    }
};