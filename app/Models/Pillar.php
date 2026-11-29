<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pillar extends Model
{
    protected $fillable = ['name', 'slug', 'color', 'icon'];

    public function activityTypes(): HasMany
    {
        return $this->hasMany(ActivityType::class);
    }
}