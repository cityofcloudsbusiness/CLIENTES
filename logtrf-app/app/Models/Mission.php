<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'campaign_id',
    'code',
    'title',
    'description',
    'mission_type',
    'target_count',
    'xp_reward',
    'badge_code',
    'target_role_ids',
    'starts_at',
    'ends_at',
    'is_active',
])]
class Mission extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_count' => 'integer',
            'xp_reward' => 'integer',
            'target_role_ids' => 'array',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function userMissions(): HasMany
    {
        return $this->hasMany(UserMission::class);
    }
}
