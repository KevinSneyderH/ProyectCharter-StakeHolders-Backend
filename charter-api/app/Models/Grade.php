<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = [
        'project_charter_id',
        'professor_id',
        'score',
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
        'general_feedback',
        'graded_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:1',
            'graded_at' => 'datetime',
        ];
    }

    public function charter(): BelongsTo
    {
        return $this->belongsTo(ProjectCharter::class, 'project_charter_id');
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }
}