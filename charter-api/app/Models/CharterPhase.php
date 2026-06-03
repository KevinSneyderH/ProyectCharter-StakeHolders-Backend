<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CharterPhase extends Model
{
    protected $fillable = [
        'project_charter_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'responsibles_count',
        'status',
        'progress',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date'         => 'date',
            'end_date'           => 'date',
            'responsibles_count' => 'integer',
            'progress'           => 'integer',
            'sort_order'         => 'integer',
        ];
    }

    public function charter(): BelongsTo
    {
        return $this->belongsTo(ProjectCharter::class, 'project_charter_id');
    }

    public function deliverables(): HasMany
    {
        return $this->hasMany(CharterPhaseDeliverable::class)->orderBy('sort_order');
    }
}
