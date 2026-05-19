<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {

            $table->text('general_feedback')->nullable();

            $table->text('feedback_identification')->nullable();
            $table->text('feedback_versions')->nullable();
            $table->text('feedback_description')->nullable();
            $table->text('feedback_product')->nullable();
            $table->text('feedback_requirements')->nullable();
            $table->text('feedback_objectives')->nullable();
            $table->text('feedback_pm')->nullable();
            $table->text('feedback_milestones')->nullable();
            $table->text('feedback_organizations')->nullable();
            $table->text('feedback_risks')->nullable();
            $table->text('feedback_budget')->nullable();

            $table->timestamp('graded_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {

            $table->dropColumn([
                'general_feedback',
                'feedback_identification',
                'feedback_versions',
                'feedback_description',
                'feedback_product',
                'feedback_requirements',
                'feedback_objectives',
                'feedback_pm',
                'feedback_milestones',
                'feedback_organizations',
                'feedback_risks',
                'feedback_budget',
                'graded_at',
            ]);
        });
    }
};