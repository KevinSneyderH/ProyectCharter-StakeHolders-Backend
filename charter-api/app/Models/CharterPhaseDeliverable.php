<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharterPhaseDeliverable extends Model
{
    protected $fillable = [
        'charter_phase_id',
        'name',
        'responsible',
        'due_date',
        'priority',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'due_date'   => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function phase(): BelongsTo
    {
        return $this->belongsTo(CharterPhase::class, 'charter_phase_id');
    }
}
