<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProjectCharter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_name',
        'project_acronym',
        'general_description',
        'location',
        'duration',
        'product_definition',
        'solution_architecture',
        'project_phases',
        'sponsor_requirements',
        'client_requirements',
        'functional_requirements',
        'non_functional_requirements',
        'quality_requirements',
        'pm_name',
        'pm_reports_to',
        'pm_authority',
        'pm_supervises',
        'total_budget',
        'sponsor_name',
        'sponsor_company',
        'sponsor_position',
        'sponsor_date',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'sponsor_date'  => 'date',
            'submitted_at'  => 'datetime',
        ];
    }

    // ── Relaciones ────────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(CharterVersion::class)->orderBy('sort_order');
    }

    public function objectives(): HasMany
    {
        return $this->hasMany(CharterObjective::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(CharterMilestone::class)->orderBy('sort_order');
    }

    public function organizations(): HasMany
    {
        return $this->hasMany(CharterOrganization::class)->orderBy('sort_order');
    }

    public function risks(): HasMany
    {
        return $this->hasMany(CharterRisk::class)->orderBy('sort_order');
    }

    public function phases(): HasMany
    {
        return $this->hasMany(CharterPhase::class)->orderBy('sort_order');
    }

    public function grade(): HasOne
    {
        return $this->hasOne(Grade::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeGraded($query)
    {
        return $query->where('status', 'graded');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isOwner(User $user): bool
    {
        return $this->user_id === $user->id;
    }
}
