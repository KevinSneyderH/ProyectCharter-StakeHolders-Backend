<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharterObjective extends Model
{
    protected $fillable = [
        'project_charter_id',
        'concept',
        'objective',
        'success_criteria',
    ];

    public function charter(): BelongsTo
    {
        return $this->belongsTo(ProjectCharter::class, 'project_charter_id');
    }
}