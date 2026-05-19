<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharterRisk extends Model
{
    protected $fillable = [
        'project_charter_id',
        'type',
        'description',
        'sort_order',
    ];

    public function charter(): BelongsTo
    {
        return $this->belongsTo(ProjectCharter::class, 'project_charter_id');
    }
}