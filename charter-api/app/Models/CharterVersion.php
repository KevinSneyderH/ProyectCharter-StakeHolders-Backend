<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharterVersion extends Model
{
    protected $fillable = [
        'project_charter_id',
        'version',
        'made_by',
        'reviewed_by',
        'approved_by',
        'date',
        'reason',
        'sort_order',
    ];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function charter(): BelongsTo
    {
        return $this->belongsTo(ProjectCharter::class, 'project_charter_id');
    }
}