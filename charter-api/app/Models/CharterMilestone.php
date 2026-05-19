<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharterMilestone extends Model
{
    protected $fillable = [
        'project_charter_id',
        'name',
        'scheduled_date',
        'sort_order',
    ];

    protected function casts(): array
    {
        return ['scheduled_date' => 'date'];
    }

    public function charter(): BelongsTo
    {
        return $this->belongsTo(ProjectCharter::class, 'project_charter_id');
    }
}