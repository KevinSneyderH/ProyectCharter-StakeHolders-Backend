<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharterOrganization extends Model
{
    protected $fillable = [
        'project_charter_id',
        'name_or_group',
        'role',
        'sort_order',
    ];

    public function charter(): BelongsTo
    {
        return $this->belongsTo(ProjectCharter::class, 'project_charter_id');
    }
}