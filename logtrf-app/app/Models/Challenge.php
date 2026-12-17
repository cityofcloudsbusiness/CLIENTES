<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'safety_track_id',
    'game_module_id',
    'code',
    'version',
    'modality',
    'stage_number',
    'stage_order',
    'discipline_label',
    'title',
    'scenario_context',
    'question_prompt',
    'media_type',
    'media_url',
    'difficulty',
    'xp_reward',
    'estimated_seconds',
    'rtm_hop_reference',
    'technical_explanation',
    'hop_learning_note',
    'target_role_ids',
    'target_unit_ids',
    'is_daily_featured',
    'featured_date',
    'status',
    'validated_by',
    'validated_at',
    'created_by',
])]
class Challenge extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'xp_reward' => 'integer',
            'estimated_seconds' => 'integer',
            'target_role_ids' => 'array',
            'target_unit_ids' => 'array',
            'is_daily_featured' => 'boolean',
            'featured_date' => 'date',
            'validated_at' => 'datetime',
        ];
    }

    public function safetyTrack(): BelongsTo
    {
        return $this->belongsTo(SafetyTrack::class);
    }

    public function gameModule(): BelongsTo
    {
        return $this->belongsTo(GameModule::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(ChallengeOption::class)->orderBy('sort_order');
    }

    public function hotspots(): HasMany
    {
        return $this->hasMany(RiskHotspot::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ChallengeAttempt::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
