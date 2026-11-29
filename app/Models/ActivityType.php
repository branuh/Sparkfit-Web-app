<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityType extends Model
{
    protected $fillable = ['pillar_id', 'name', 'unit', 'icon', 'xp_per_unit'];

    public function pillar(): BelongsTo
    {
        return $this->belongsTo(Pillar::class);
    }
}